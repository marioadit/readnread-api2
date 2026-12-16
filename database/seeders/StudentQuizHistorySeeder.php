<?php

namespace Database\Seeders;

use App\Models\AnswersHistory;
use App\Models\Classes;
use App\Models\StudentAnswer;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentQuizHistorySeeder extends Seeder
{
    /**
     * Seeder riwayat pengerjaan kuis siswa tanpa mengubah anggota kelas.
     *
     * - Untuk setiap siswa di Kelas N (1..6):
     *   - Level 1 .. N-1: semua 5 materi dianggap sudah dikerjakan
     *     (2 materi pertama = semester gasal, 3 materi berikutnya = semester genap).
     *   - Level N (kelas saat ini): hanya 1 materi pertama di semester gasal
     *     yang sudah dikerjakan, sisanya belum agar kelas N masih berjalan.
     */
    public function run(): void
    {
        $classes = Classes::with([
            'students',
            'lessons' => fn ($q) => $q->orderBy('id'),
            'lessons.quizzes' => fn ($q) => $q->orderBy('id'),
            'lessons.quizzes.questions' => fn ($q) => $q->orderBy('order'),
            'lessons.quizzes.questions.options',
            'lessons.quizzes.questions.essayAnswers',
        ])->get();

        if ($classes->isEmpty()) {
            $this->command?->warn('Tidak ada data kelas. Jalankan ClassSeeder terlebih dahulu.');
            return;
        }

        // Index kelas berdasarkan "level|section" (mis. "kelas 1|A") dan fallback per level
        $classesByLevelSection = [];
        $classesByLevel = [];

        foreach ($classes as $class) {
            $level = strtolower(trim($class->level));
            $section = $this->extractSection($class->name);
            $classesByLevelSection["{$level}|{$section}"] = $class;
            $classesByLevel[$level] ??= $class;
        }

        $createdHistories = 0;
        $createdAnswers = 0;

        DB::transaction(function () use (
            $classes,
            $classesByLevelSection,
            $classesByLevel,
            &$createdHistories,
            &$createdAnswers
        ) {
            foreach ($classes as $currentClass) {
                $currentLevelNum = $this->extractLevelNumber($currentClass->level);
                if ($currentLevelNum < 1) {
                    continue;
                }

                $section = $this->extractSection($currentClass->name);
                $baseStartYear = $this->extractStartYear($currentClass->academic_year);

                foreach ($currentClass->students as $student) {
                    // 1. Kelas yang sudah dilewati (level 1 .. N-1)
                    for ($lvl = 1; $lvl < $currentLevelNum; $lvl++) {
                        $levelKey = "kelas {$lvl}";
                        $targetClass = $classesByLevelSection["{$levelKey}|{$section}"]
                            ?? $classesByLevel[$levelKey]
                            ?? null;

                        if (!$targetClass) {
                            continue;
                        }

                        $yearDiff = $currentLevelNum - $lvl;
                        $startYear = $baseStartYear - $yearDiff;
                        $academicYear = "{$startYear}/" . ($startYear + 1);

                        $lessons = $targetClass->lessons;
                        foreach ($lessons as $lessonIndex => $lesson) {
                            // 2 materi pertama = gasal, 3 materi berikutnya = genap
                            $semester = $lessonIndex < 2 ? 'gasal' : 'genap';
                            $submittedAt = $this->makeSubmittedAt($startYear, $semester, $lessonIndex);

                            foreach ($lesson->quizzes as $quiz) {
                                $result = $this->seedQuizAttempt(
                                    student: $student,
                                    quiz: $quiz,
                                    lesson: $lesson,
                                    classSnapshot: $targetClass,
                                    semester: $semester,
                                    academicYear: $academicYear,
                                    submittedAt: $submittedAt
                                );

                                if ($result['created']) {
                                    $createdHistories++;
                                    $createdAnswers += $result['answers_count'];
                                }
                            }
                        }
                    }

                    // 2. Kelas saat ini (level N) - masih berjalan: kerjakan 1 materi pertama saja di semester berjalan
                    $currentLessons = $currentClass->lessons;
                    $firstLesson = $currentLessons->first();

                    if ($firstLesson) {
                        $currentSemester = strtolower(trim($currentClass->semester ?: 'gasal'));
                        $submittedAt = Carbon::now()->subDays(2);

                        foreach ($firstLesson->quizzes as $quiz) {
                            $result = $this->seedQuizAttempt(
                                student: $student,
                                quiz: $quiz,
                                lesson: $firstLesson,
                                classSnapshot: $currentClass,
                                semester: $currentSemester,
                                academicYear: $currentClass->academic_year,
                                submittedAt: $submittedAt
                            );

                            if ($result['created']) {
                                $createdHistories++;
                                $createdAnswers += $result['answers_count'];
                            }
                        }
                    }
                }
            }
        });

        $this->command?->info(
            "Berhasil melakukan seeding {$createdHistories} riwayat kuis dan {$createdAnswers} jawaban siswa."
        );
    }

    /**
     * Buat StudentAnswer dan AnswersHistory untuk satu pasangan siswa + kuis.
     *
     * @return array{created: bool, answers_count: int}
     */
    private function seedQuizAttempt(
        $student,
        $quiz,
        $lesson,
        $classSnapshot,
        string $semester,
        string $academicYear,
        Carbon $submittedAt
    ): array {
        $alreadyExists = AnswersHistory::where('student_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->exists();

        if ($alreadyExists) {
            return ['created' => false, 'answers_count' => 0];
        }

        $questions = $quiz->questions;
        if ($questions->isEmpty()) {
            return ['created' => false, 'answers_count' => 0];
        }

        $savedAnswers = [];
        $totalScore = 0;
        $maxPossibleScore = 0;

        // Variasi deterministik jumlah jawaban salah (0, 1, atau 2 soal salah per kuis)
        $seedHash = abs(crc32("{$student->id}-{$quiz->id}"));
        $wrongQuota = $seedHash % 3; // 0, 1, atau 2 soal salah -> skor kisaran 60-100%
        $wrongUsed = 0;
        $essayIndex = 0;
        $isErlangga = strtolower((string) $student->email) === 'erlangga@example.com';

        foreach ($questions as $qIndex => $question) {
            $questionScore = (int) ($question->score ?? 10);
            $maxPossibleScore += $questionScore;

            // Tentukan deterministik apakah soal ini dijawab benar atau salah
            $qHash = abs(crc32("{$student->id}-{$quiz->id}-{$question->id}"));
            $shouldBeWrong = ($wrongUsed < $wrongQuota) && (($qHash % 2 === 0) || ($qIndex >= $questions->count() - $wrongQuota));
            $isCorrect = !$shouldBeWrong;

            if ($shouldBeWrong) {
                $wrongUsed++;
            }

            $answerOptionId = null;
            $answerText = null;
            $earnedScore = null;

            if ($question->type === 'choice_image') {
                $correctOption = $question->options->firstWhere('is_correct', true);
                $wrongOption = $question->options->firstWhere('is_correct', false);
                $chosenOption = $isCorrect ? ($correctOption ?? $wrongOption) : ($wrongOption ?? $correctOption);

                if ($chosenOption) {
                    $answerOptionId = $chosenOption->id;
                    $isCorrect = (bool) $chosenOption->is_correct;
                } else {
                    $isCorrect = false;
                }
            } elseif ($question->type === 'essay' && $isErlangga) {
                // Simulasi khusus Erlangga untuk 3 parameter penilaian AI:
                // 0: sesuai konteks (sinonim/typo, tidak sama persis kunci) -> skor penuh
                // 1: mendekati / relevan sebagian -> nilai sebagian (50%)
                // 2: sama sekali salah -> skor 0
                $erlanggaAttempt = $this->buildErlanggaEssayAttempt($question, $essayIndex, $questionScore);
                $answerText = $erlanggaAttempt['answer_text'];
                $isCorrect = $erlanggaAttempt['is_correct'];
                $earnedScore = $erlanggaAttempt['score'];
                $essayIndex++;
            } else {
                $answerText = $this->buildRealisticTextAnswer($student, $question, $isCorrect);
            }

            $earnedScore ??= $isCorrect ? $questionScore : 0;
            $totalScore += $earnedScore;

            $savedAnswers[] = StudentAnswer::create([
                'student_id' => $student->id,
                'question_id' => $question->id,
                'answer_text' => $answerText,
                'answer_option_id' => $answerOptionId,
                'answer_image' => null,
                'submitted_at' => $submittedAt,
                'is_correct' => $isCorrect,
                'score' => $earnedScore,
                'feedback' => null,
            ]);
        }

        $totalQuestions = count($savedAnswers);
        $correctAnswers = collect($savedAnswers)->where('is_correct', true)->count();
        $percentageScore = $maxPossibleScore > 0
            ? round(($totalScore / $maxPossibleScore) * 100, 2)
            : 0;

        AnswersHistory::create([
            'student_id' => $student->id,
            'class_id' => $classSnapshot->id,
            'quiz_id' => $quiz->id,
            'lesson_id' => $lesson->id,

            'quiz_title' => $quiz->title,
            'lesson_title' => $lesson->title,
            'student_name' => $student->name,
            'class_name' => $classSnapshot->name,
            'class_level' => strtolower(trim($classSnapshot->level)),
            'class_semester' => $semester,
            'class_academic_year' => $academicYear,

            'question_ids' => collect($savedAnswers)->pluck('question_id')->values()->all(),
            'student_answers_ids' => collect($savedAnswers)->pluck('id')->values()->all(),
            'total_questions' => $totalQuestions,
            'answered_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'total_score' => $totalScore,
            'max_possible_score' => $maxPossibleScore,
            'percentage_score' => $percentageScore,
            'completion_rate' => 100.00,

            'start_time' => $quiz->start_time ?? $submittedAt->copy()->subMinutes(15),
            'end_time' => $quiz->end_time,
            'submitted_at' => $submittedAt,
        ]);

        return ['created' => true, 'answers_count' => $totalQuestions];
    }

    private function extractLevelNumber(string $level): int
    {
        return (int) preg_replace('/\D/', '', $level);
    }

    private function extractSection(string $className): string
    {
        if (preg_match('/([A-Za-z]+)\s*$/', trim($className), $matches)) {
            return strtoupper($matches[1]);
        }

        return 'A';
    }

    private function extractStartYear(?string $academicYear): int
    {
        if ($academicYear && preg_match('/^(\d{4})/', trim($academicYear), $matches)) {
            return (int) $matches[1];
        }

        return (int) date('Y');
    }

    private function buildErlanggaEssayAttempt($question, int $essayIndex, int $questionScore): array
    {
        $text = strtolower((string) $question->question_text);
        $case = $essayIndex % 3;

        if ($case === 0) {
            // Parameter AI 1: sesuai konteks namun memakai sinonim/typo (tidak sama persis dengan kunci) -> skor penuh
            $answerText = match (true) {
                str_contains($text, 'sudut berpelurus') => 'seratus limabelas drajat karena sudut lurus jumlahnya 180',
                str_contains($text, 'segitiga') => 'tujuhpuluh drajat dari 180 dikurangi 110',
                str_contains($text, 'rata-rata') => 'nilainya delapan puluh setelah total 400 dibagi lima',
                default => ($question->essayAnswers->first()?->option_text ?? 'jawabanya sudah sesuai') . ' (versi siswa)',
            };

            return [
                'answer_text' => $answerText,
                'is_correct' => true,
                'score' => $questionScore,
            ];
        }

        if ($case === 1) {
            // Parameter AI 2: mendekati / relevan sebagian -> nilai sebagian (50%)
            $answerText = match (true) {
                str_contains($text, 'segitiga') => 'jumlah sudut segitiga 180 derajat jadi 180 dikurangi 110 hasilnya sekitar 80 derajat',
                str_contains($text, 'sudut berpelurus') => 'sudut lurus totalnya 180 derajat jadi dikurangi 65 sekitar 120 derajat',
                str_contains($text, 'rata-rata') => 'total semua nilai 400 lalu dibagi banyak data sekitar 75',
                default => 'konsepnya menggunakan pengurangan dari jumlah total tapi hasil akhirnya kurang tepat',
            };

            return [
                'answer_text' => $answerText,
                'is_correct' => false,
                'score' => (int) round($questionScore * 0.5),
            ];
        }

        // Parameter AI 3: jawaban sama sekali salah -> skor 0
        $answerText = match (true) {
            str_contains($text, 'rata-rata') => 'nilai tertingginya adalah 90 karena itu yang paling besar',
            str_contains($text, 'sudut berpelurus') => 'besar sudut x sama dengan 65 derajat karena saling berhadapan',
            str_contains($text, 'segitiga') => 'besar sudut ketiga adalah 110 derajat karena tinggal dijumlahkan saja',
            default => 'hasilnya 50 karena kedua angka dikalikan langsung',
        };

        return [
            'answer_text' => $answerText,
            'is_correct' => false,
            'score' => 0,
        ];
    }

    private function buildRealisticTextAnswer($student, $question, bool $isCorrect): string
    {
        $hash = abs(crc32("{$student->id}-{$question->id}"));
        $text = strtolower((string) $question->question_text);

        if ($isCorrect) {
            $correctPool = $question->essayAnswers->pluck('option_text')->filter()->values()->all();
            if (!empty($correctPool)) {
                return $correctPool[$hash % count($correctPool)];
            }
        }

        $wrongPool = match (true) {
            str_contains($text, 'jenis sudut') => ['sudut lancip', 'sudut tumpul', 'sudut lurus'],
            str_contains($text, 'diagram batang') => ['selasa', 'kamis', 'senin', 'jumat'],
            str_contains($text, 'sudut berpelurus') => ['125 derajat', '95 derajat', '180 - 65 = 125 derajat'],
            str_contains($text, 'segitiga') => ['80 derajat', '65 derajat', '90 derajat'],
            str_contains($text, 'rata-rata') => ['85', '75', '400 / 4 = 100'],
            default => ['45 derajat', 'selasa', '85'],
        };

        return $wrongPool[$hash % count($wrongPool)];
    }

    private function makeSubmittedAt(int $startYear, string $semester, int $lessonIndex): Carbon
    {
        // Gasal: Okt-Nov di tahun awal ajaran; Genap: Mar-Mei di tahun berikutnya
        if ($semester === 'gasal') {
            return Carbon::create($startYear, 10 + ($lessonIndex % 2), 10 + $lessonIndex, 10, 0, 0);
        }

        return Carbon::create($startYear + 1, 3 + ($lessonIndex - 2), 10 + $lessonIndex, 10, 0, 0);
    }
}

