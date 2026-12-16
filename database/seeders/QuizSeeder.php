<?php

namespace Database\Seeders;

use App\Models\EssayAnswer;
use App\Models\Lesson;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class QuizSeeder extends Seeder
{
    /**
     * Seeder kuis dan soal pilihan ganda (5 soal per kuis, 4 opsi, skor default 10).
     * Setiap lesson pada kelas A & B di jenjang yang sama mendapat kuis dan soal
     * yang mandiri (baris DB terpisah) dengan isi yang sama.
     */
    public function run(): void
    {
        $startTime = '2026-12-14 10:00:00';
        $endTime = '2026-12-18 23:59:59';

        $quizTemplates = $this->getQuizTemplates();

        $lessons = Lesson::with('class')->get();

        $quizCount = 0;
        $questionCount = 0;
        $optionCount = 0;

        foreach ($lessons as $lesson) {
            $level = $lesson->class?->level;
            $key = "{$level}::{$lesson->title}";

            if (!isset($quizTemplates[$key])) {
                $this->command?->warn("Template kuis tidak ditemukan untuk '{$key}'. Lewati.");
                continue;
            }

            $templates = isset($quizTemplates[$key]['title'])
                ? [$quizTemplates[$key]]
                : $quizTemplates[$key];

            foreach ($templates as $template) {
                $quiz = Quiz::updateOrCreate(
                    [
                        'lesson_id' => $lesson->id,
                        'title' => $template['title'],
                    ],
                    [
                        'description' => $template['description'],
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'is_active' => true,
                    ]
                );
                $quizCount++;

                foreach ($template['questions'] as $qIndex => $qData) {
                    $questionOrder = $qIndex + 1;
                    $type = $qData['type'] ?? 'choice_image';
                    $questionImage = isset($qData['image_key'])
                        ? $this->ensureQuestionImage($qData['image_key'])
                        : null;

                    $question = Question::updateOrCreate(
                        [
                            'quiz_id' => $quiz->id,
                            'order' => $questionOrder,
                        ],
                        [
                            'type' => $type,
                            'question_text' => $qData['question_text'],
                            'question_image' => $questionImage,
                            'score' => 10,
                        ]
                    );
                    $questionCount++;

                    if ($type === 'choice_image' && !empty($qData['options'])) {
                        foreach ($qData['options'] as $oIndex => $optData) {
                            $optionOrder = $oIndex + 1;

                            Option::updateOrCreate(
                                [
                                    'question_id' => $question->id,
                                    'order' => $optionOrder,
                                ],
                                [
                                    'option_text' => $optData[0],
                                    'option_image' => null,
                                    'is_correct' => $optData[1],
                                ]
                            );
                            $optionCount++;
                        }
                    }

                    if (in_array($type, ['essay', 'guess_image'], true) && !empty($qData['essay_answers'])) {
                        $question->essayAnswers()->delete();
                        foreach ($qData['essay_answers'] as $ansText) {
                            EssayAnswer::create([
                                'question_id' => $question->id,
                                'option_text' => strtolower($ansText),
                            ]);
                        }
                    }
                }
            }
        }

        $this->command?->info("Berhasil melakukan seeding {$quizCount} kuis, {$questionCount} soal, dan {$optionCount} opsi jawaban.");
    }

    /**
     * Daftar template kuis per (level::judul lesson), masing-masing 5 soal pilihan ganda dengan 4 opsi.
     */
    private function getQuizTemplates(): array
    {
        return [
            // ======================== KELAS 1 ========================
            'kelas 1::Bilangan 1 sampai 10' => [
                'title' => 'Kuis Bilangan 1 sampai 10',
                'description' => 'Evaluasi pemahaman membilang, membaca, menulis, dan mengurutkan bilangan 1 sampai 10.',
                'questions' => [
                    [
                        'question_text' => 'Lambang bilangan dari "tujuh" adalah ...',
                        'options' => [['5', false], ['6', false], ['7', true], ['8', false]],
                    ],
                    [
                        'question_text' => 'Nama bilangan untuk angka 9 adalah ...',
                        'options' => [['delapan', false], ['sembilan', true], ['sepuluh', false], ['enam', false]],
                    ],
                    [
                        'question_text' => 'Bilangan yang paling besar di bawah ini adalah ...',
                        'options' => [['4', false], ['8', false], ['3', false], ['10', true]],
                    ],
                    [
                        'question_text' => 'Urutan bilangan 6, 2, 9, 4 dari yang paling kecil adalah ...',
                        'options' => [['2, 4, 6, 9', true], ['2, 6, 4, 9', false], ['9, 6, 4, 2', false], ['4, 2, 6, 9', false]],
                    ],
                    [
                        'question_text' => 'Bilangan yang berada tepat di antara 5 dan 7 adalah ...',
                        'options' => [['4', false], ['6', true], ['8', false], ['3', false]],
                    ],
                ],
            ],
            'kelas 1::Penjumlahan dan Pengurangan Bilangan sampai 10' => [
                'title' => 'Kuis Penjumlahan dan Pengurangan sampai 10',
                'description' => 'Evaluasi operasi penjumlahan dan pengurangan bilangan sampai 10.',
                'questions' => [
                    [
                        'question_text' => 'Hasil dari 3 + 4 adalah ...',
                        'options' => [['6', false], ['7', true], ['8', false], ['5', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 9 - 4 adalah ...',
                        'options' => [['4', false], ['5', true], ['6', false], ['3', false]],
                    ],
                    [
                        'question_text' => 'Di piring ada 5 kue. Ibu menambah 3 kue lagi. Jumlah kue sekarang adalah ...',
                        'options' => [['7', false], ['8', true], ['9', false], ['6', false]],
                    ],
                    [
                        'question_text' => 'Budi punya 10 kelereng, lalu diberikan kepada adiknya 3 buah. Sisa kelereng Budi adalah ...',
                        'options' => [['6', false], ['7', true], ['8', false], ['5', false]],
                    ],
                    [
                        'question_text' => 'Bilangan yang tepat untuk mengisi 6 + ... = 10 adalah ...',
                        'options' => [['3', false], ['4', true], ['5', false], ['2', false]],
                    ],
                ],
            ],
            'kelas 1::Berbagai Bentuk Benda (Bangun Datar dan Bangun Ruang Sederhana)' => [
                'title' => 'Kuis Berbagai Bentuk Benda',
                'description' => 'Evaluasi pengenalan bangun datar dan bangun ruang sederhana.',
                'questions' => [
                    [
                        'question_text' => 'Bangun datar yang memiliki 3 sisi dan 3 sudut disebut ...',
                        'options' => [['Lingkaran', false], ['Segi empat', false], ['Segitiga', true], ['Balok', false]],
                    ],
                    [
                        'question_text' => 'Benda berikut yang berbentuk lingkaran adalah ...',
                        'options' => [['Buku tulis', false], ['Uang koin', true], ['Penggaris segitiga', false], ['Kotak pensil', false]],
                    ],
                    [
                        'question_text' => 'Dadu dan rubik merupakan contoh benda berbentuk bangun ruang ...',
                        'options' => [['Bola', false], ['Kubus', true], ['Segitiga', false], ['Lingkaran', false]],
                    ],
                    [
                        'question_text' => 'Benda yang dapat menggelinding ke segala arah berbentuk ...',
                        'options' => [['Balok', false], ['Kubus', false], ['Bola', true], ['Segi empat', false]],
                    ],
                    [
                        'question_text' => 'Jumlah sisi pada bangun datar segi empat adalah ...',
                        'options' => [['2', false], ['3', false], ['4', true], ['6', false]],
                    ],
                ],
            ],
            'kelas 1::Bilangan 11 sampai 20' => [
                'title' => 'Kuis Bilangan 11 sampai 20',
                'description' => 'Evaluasi nilai tempat puluhan dan satuan serta operasi hitung sampai 20.',
                'questions' => [
                    [
                        'question_text' => 'Nama bilangan untuk 16 adalah ...',
                        'options' => [['enam', false], ['enam belas', true], ['enam puluh', false], ['tujuh belas', false]],
                    ],
                    [
                        'question_text' => 'Nilai tempat puluhan dan satuan dari bilangan 14 adalah ...',
                        'options' => [['1 puluhan + 4 satuan', true], ['4 puluhan + 1 satuan', false], ['1 puluhan + 14 satuan', false], ['10 puluhan + 4 satuan', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 9 + 6 adalah ...',
                        'options' => [['14', false], ['15', true], ['16', false], ['13', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 18 - 5 adalah ...',
                        'options' => [['12', false], ['13', true], ['14', false], ['15', false]],
                    ],
                    [
                        'question_text' => 'Bilangan yang terdiri dari 2 puluhan dan 0 satuan adalah ...',
                        'options' => [['12', false], ['20', true], ['10', false], ['2', false]],
                    ],
                ],
            ],
            'kelas 1::Pengukuran Panjang dan Waktu' => [
                'title' => 'Kuis Pengukuran Panjang dan Waktu',
                'description' => 'Evaluasi pengukuran panjang dengan satuan tidak baku dan urutan waktu.',
                'questions' => [
                    [
                        'question_text' => 'Jarak dari ujung ibu jari ke ujung jari kelingking saat direntangkan disebut ...',
                        'options' => [['Langkah', false], ['Jengkal', true], ['Depa', false], ['Meter', false]],
                    ],
                    [
                        'question_text' => 'Panjang meja 6 jengkal dan panjang papan tulis 10 jengkal. Benda yang lebih pendek adalah ...',
                        'options' => [['Papan tulis', false], ['Meja', true], ['Sama panjang', false], ['Tidak dapat diukur', false]],
                    ],
                    [
                        'question_text' => 'Matahari terbit dan kita berangkat ke sekolah terjadi pada waktu ...',
                        'options' => [['Pagi hari', true], ['Siang hari', false], ['Sore hari', false], ['Malam hari', false]],
                    ],
                    [
                        'question_text' => 'Setelah hari Rabu adalah hari ...',
                        'options' => [['Selasa', false], ['Kamis', true], ['Jumat', false], ['Senin', false]],
                    ],
                    [
                        'question_text' => 'Jumlah hari dalam satu minggu adalah ...',
                        'options' => [['5 hari', false], ['6 hari', false], ['7 hari', true], ['8 hari', false]],
                    ],
                ],
            ],

            // ======================== KELAS 2 ========================
            'kelas 2::Bilangan Cacah sampai 100' => [
                'title' => 'Kuis Bilangan Cacah sampai 100',
                'description' => 'Evaluasi membaca, menulis, nilai tempat, dan membandingkan bilangan sampai 100.',
                'questions' => [
                    [
                        'question_text' => 'Lambang bilangan dari "tujuh puluh empat" adalah ...',
                        'options' => [['47', false], ['74', true], ['704', false], ['64', false]],
                    ],
                    [
                        'question_text' => 'Pada bilangan 58, angka 5 menempati nilai tempat ...',
                        'options' => [['Satuan', false], ['Puluhan', true], ['Ratusan', false], ['Ribuan', false]],
                    ],
                    [
                        'question_text' => 'Tanda perbandingan yang tepat untuk 63 ... 69 adalah ...',
                        'options' => [['>', false], ['<', true], ['=', false], ['+', false]],
                    ],
                    [
                        'question_text' => 'Urutan bilangan 82, 45, 91, 67 dari yang terbesar adalah ...',
                        'options' => [['45, 67, 82, 91', false], ['91, 82, 67, 45', true], ['91, 67, 82, 45', false], ['82, 91, 67, 45', false]],
                    ],
                    [
                        'question_text' => 'Bilangan yang nilai tempatnya 9 puluhan dan 3 satuan adalah ...',
                        'options' => [['39', false], ['93', true], ['90', false], ['96', false]],
                    ],
                ],
            ],
            'kelas 2::Penjumlahan dan Pengurangan Bilangan sampai 100' => [
                'title' => 'Kuis Penjumlahan dan Pengurangan sampai 100',
                'description' => 'Evaluasi penjumlahan dan pengurangan bersusun hingga 100.',
                'questions' => [
                    [
                        'question_text' => 'Hasil dari 34 + 25 adalah ...',
                        'options' => [['58', false], ['59', true], ['60', false], ['57', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 47 + 26 adalah ...',
                        'options' => [['63', false], ['72', false], ['73', true], ['74', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 78 - 35 adalah ...',
                        'options' => [['43', true], ['42', false], ['44', false], ['33', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 62 - 27 adalah ...',
                        'options' => [['35', true], ['45', false], ['34', false], ['36', false]],
                    ],
                    [
                        'question_text' => 'Di perpustakaan ada 54 buku cerita, lalu dipinjam 18 buku. Sisa buku di perpustakaan adalah ...',
                        'options' => [['34', false], ['36', true], ['38', false], ['46', false]],
                    ],
                ],
            ],
            'kelas 2::Pengukuran Panjang, Berat, dan Waktu' => [
                'title' => 'Kuis Pengukuran Panjang, Berat, dan Waktu',
                'description' => 'Evaluasi satuan baku cm, m, gram, kg, serta membaca jam.',
                'questions' => [
                    [
                        'question_text' => '1 meter (m) sama dengan ... sentimeter (cm).',
                        'options' => [['10 cm', false], ['100 cm', true], ['1.000 cm', false], ['50 cm', false]],
                    ],
                    [
                        'question_text' => 'Panjang pita 3 meter sama dengan ... cm.',
                        'options' => [['30 cm', false], ['300 cm', true], ['3.000 cm', false], ['130 cm', false]],
                    ],
                    [
                        'question_text' => '2 kilogram (kg) sama dengan ... gram (g).',
                        'options' => [['200 g', false], ['2.000 g', true], ['20 g', false], ['20.000 g', false]],
                    ],
                    [
                        'question_text' => 'Jarum pendek menunjuk angka 8 dan jarum panjang menunjuk angka 12. Jam tersebut menunjukkan pukul ...',
                        'options' => [['08.00', true], ['12.08', false], ['08.30', false], ['12.00', false]],
                    ],
                    [
                        'question_text' => 'Alat yang digunakan untuk mengukur berat badan adalah ...',
                        'options' => [['Penggaris', false], ['Meteran', false], ['Timbangan', true], ['Jam dinding', false]],
                    ],
                ],
            ],
            'kelas 2::Bangun Datar dan Bangun Ruang' => [
                'title' => 'Kuis Bangun Datar dan Bangun Ruang',
                'description' => 'Evaluasi sisi, sudut, titik sudut bangun datar serta ruas garis bangun ruang.',
                'questions' => [
                    [
                        'question_text' => 'Banyak sisi dan sudut pada bangun persegi panjang adalah ...',
                        'options' => [['3 sisi dan 3 sudut', false], ['4 sisi dan 4 sudut', true], ['5 sisi dan 5 sudut', false], ['6 sisi dan 6 sudut', false]],
                    ],
                    [
                        'question_text' => 'Bangun datar yang tidak memiliki titik sudut adalah ...',
                        'options' => [['Persegi', false], ['Segitiga', false], ['Lingkaran', true], ['Trapesium', false]],
                    ],
                    [
                        'question_text' => 'Banyak ruas garis (rusuk) pada bangun ruang kubus adalah ...',
                        'options' => [['6', false], ['8', false], ['12', true], ['4', false]],
                    ],
                    [
                        'question_text' => 'Banyak sisi pada bangun ruang balok adalah ...',
                        'options' => [['4', false], ['6', true], ['8', false], ['12', false]],
                    ],
                    [
                        'question_text' => 'Banyak titik sudut pada bangun segitiga adalah ...',
                        'options' => [['2', false], ['3', true], ['4', false], ['5', false]],
                    ],
                ],
            ],
            'kelas 2::Pecahan Sederhana dan Penyajian Data' => [
                'title' => 'Kuis Pecahan Sederhana dan Penyajian Data',
                'description' => 'Evaluasi konsep pecahan 1/2, 1/3, 1/4 dan membaca tabel/turus.',
                'questions' => [
                    [
                        'question_text' => 'Satu buah semangka dipotong menjadi 2 bagian sama besar. Setiap bagian bernilai pecahan ...',
                        'options' => [['1/2', true], ['1/3', false], ['1/4', false], ['2/1', false]],
                    ],
                    [
                        'question_text' => 'Pecahan 1/4 dibaca ...',
                        'options' => [['Satu per dua', false], ['Satu per tiga', false], ['Satu per empat', true], ['Empat per satu', false]],
                    ],
                    [
                        'question_text' => 'Satu kue dibagi menjadi 3 bagian sama besar. Besar tiap bagian adalah ...',
                        'options' => [['1/2', false], ['1/3', true], ['1/4', false], ['3/4', false]],
                    ],
                    [
                        'question_text' => 'Dalam tabel data siswa: Merah = 7, Biru = 10, Hijau = 5. Warna yang paling banyak disukai adalah ...',
                        'options' => [['Merah', false], ['Biru', true], ['Hijau', false], ['Merah dan Hijau', false]],
                    ],
                    [
                        'question_text' => 'Dari data Merah = 7, Biru = 10, Hijau = 5, jumlah seluruh siswa adalah ...',
                        'options' => [['20 siswa', false], ['22 siswa', true], ['17 siswa', false], ['25 siswa', false]],
                    ],
                ],
            ],

            // ======================== KELAS 3 ========================
            'kelas 3::Bilangan Cacah sampai 1.000' => [
                'title' => 'Kuis Bilangan Cacah sampai 1.000',
                'description' => 'Evaluasi membaca, menulis, nilai tempat ratusan-puluhan-satuan sampai 1.000.',
                'questions' => [
                    [
                        'question_text' => 'Lambang bilangan dari "empat ratus lima puluh dua" adalah ...',
                        'options' => [['425', false], ['452', true], ['542', false], ['4052', false]],
                    ],
                    [
                        'question_text' => 'Pada bilangan 739, angka 7 menempati nilai tempat ...',
                        'options' => [['Satuan', false], ['Puluhan', false], ['Ratusan', true], ['Ribuan', false]],
                    ],
                    [
                        'question_text' => 'Bilangan 608 dibaca ...',
                        'options' => [['Enam ratus delapan puluh', false], ['Enam ratus delapan', true], ['Enam puluh delapan', false], ['Delapan ratus enam', false]],
                    ],
                    [
                        'question_text' => 'Tanda yang tepat untuk membandingkan 547 ... 574 adalah ...',
                        'options' => [['>', false], ['<', true], ['=', false], ['>=', false]],
                    ],
                    [
                        'question_text' => 'Urutan bilangan 810, 795, 845, 760 dari yang terkecil adalah ...',
                        'options' => [['760, 795, 810, 845', true], ['795, 760, 810, 845', false], ['845, 810, 795, 760', false], ['760, 810, 795, 845', false]],
                    ],
                ],
            ],
            'kelas 3::Operasi Hitung Bilangan Cacah' => [
                'title' => 'Kuis Operasi Hitung Bilangan Cacah',
                'description' => 'Evaluasi penjumlahan, pengurangan, perkalian, dan pembagian bilangan cacah.',
                'questions' => [
                    [
                        'question_text' => 'Hasil dari 245 + 138 adalah ...',
                        'options' => [['373', false], ['383', true], ['393', false], ['382', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 534 - 218 adalah ...',
                        'options' => [['316', true], ['326', false], ['314', false], ['324', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 14 x 6 adalah ...',
                        'options' => [['74', false], ['84', true], ['94', false], ['64', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 72 : 8 adalah ...',
                        'options' => [['7', false], ['8', false], ['9', true], ['6', false]],
                    ],
                    [
                        'question_text' => 'Ada 5 kotak pensil, masing-masing berisi 12 pensil. Jumlah seluruh pensil adalah ...',
                        'options' => [['50', false], ['60', true], ['70', false], ['55', false]],
                    ],
                ],
            ],
            'kelas 3::Pengukuran Panjang, Berat, dan Waktu' => [
                'title' => 'Kuis Pengukuran Panjang, Berat, dan Waktu',
                'description' => 'Evaluasi konversi satuan panjang (km, m, cm), berat (kg, g), dan durasi waktu.',
                'questions' => [
                    [
                        'question_text' => '3 km sama dengan ... meter.',
                        'options' => [['30 m', false], ['300 m', false], ['3.000 m', true], ['30.000 m', false]],
                    ],
                    [
                        'question_text' => '2 m + 45 cm = ... cm.',
                        'options' => [['65 cm', false], ['245 cm', true], ['2045 cm', false], ['47 cm', false]],
                    ],
                    [
                        'question_text' => '4 kg 250 g sama dengan ... gram.',
                        'options' => [['425 g', false], ['4.250 g', true], ['4.025 g', false], ['42.500 g', false]],
                    ],
                    [
                        'question_text' => '2 jam sama dengan ... menit.',
                        'options' => [['60 menit', false], ['90 menit', false], ['120 menit', true], ['180 menit', false]],
                    ],
                    [
                        'question_text' => 'Lani belajar mulai pukul 15.00 dan selesai pukul 16.30. Lama Lani belajar adalah ...',
                        'options' => [['1 jam', false], ['1 jam 30 menit', true], ['2 jam', false], ['30 menit', false]],
                    ],
                ],
            ],
            'kelas 3::Unsur-Unsur Bangun Datar' => [
                'title' => 'Kuis Unsur-Unsur Bangun Datar',
                'description' => 'Evaluasi mengenal sudut siku-siku, lancip, tumpul, serta sifat persegi dan persegi panjang.',
                'questions' => [
                    [
                        'question_text' => 'Sudut yang besarnya tepat 90 derajat disebut sudut ...',
                        'options' => [['Lancip', false], ['Siku-siku', true], ['Tumpul', false], ['Lurus', false]],
                    ],
                    [
                        'question_text' => 'Sudut yang besarnya kurang dari 90 derajat disebut sudut ...',
                        'options' => [['Lancip', true], ['Siku-siku', false], ['Tumpul', false], ['Refleks', false]],
                    ],
                    [
                        'question_text' => 'Bangun datar yang keempat sisinya sama panjang dan keempat sudutnya siku-siku adalah ...',
                        'options' => [['Persegi panjang', false], ['Persegi', true], ['Segitiga sembarang', false], ['Trapesium', false]],
                    ],
                    [
                        'question_text' => 'Sudut yang besarnya lebih dari 90 derajat tetapi kurang dari 180 derajat disebut sudut ...',
                        'options' => [['Lancip', false], ['Siku-siku', false], ['Tumpul', true], ['Nol', false]],
                    ],
                    [
                        'question_text' => 'Pada persegi panjang, sisi yang sama panjang adalah ...',
                        'options' => [['Semua sisi', false], ['Sisi yang berhadapan', true], ['Hanya dua sisi berdekatan', false], ['Tidak ada yang sama', false]],
                    ],
                ],
            ],
            'kelas 3::Penyajian Data dalam Tabel dan Diagram' => [
                'title' => 'Kuis Penyajian Data Tabel dan Diagram',
                'description' => 'Evaluasi membaca data dari tabel dan piktogram (diagram gambar).',
                'questions' => [
                    [
                        'question_text' => 'Data nilai ulangan siswa: 70 (4 siswa), 80 (9 siswa), 90 (5 siswa). Nilai yang paling banyak diperoleh siswa adalah ...',
                        'options' => [['70', false], ['80', true], ['90', false], ['70 dan 90', false]],
                    ],
                    [
                        'question_text' => 'Dari data di atas (70: 4 siswa, 80: 9 siswa, 90: 5 siswa), jumlah seluruh siswa adalah ...',
                        'options' => [['16 siswa', false], ['18 siswa', true], ['20 siswa', false], ['19 siswa', false]],
                    ],
                    [
                        'question_text' => 'Pada piktogram, 1 gambar buku mewakili 5 buku. Jika hari Senin ada 4 gambar buku, maka jumlah buku yang terjual adalah ...',
                        'options' => [['9 buku', false], ['15 buku', false], ['20 buku', true], ['25 buku', false]],
                    ],
                    [
                        'question_text' => 'Selisih siswa yang mendapat nilai 80 (9 siswa) dan nilai 70 (4 siswa) adalah ...',
                        'options' => [['4 siswa', false], ['5 siswa', true], ['6 siswa', false], ['13 siswa', false]],
                    ],
                    [
                        'question_text' => 'Diagram yang menyajikan data menggunakan gambar atau simbol disebut ...',
                        'options' => [['Piktogram', true], ['Diagram garis', false], ['Histogram', false], ['Tabel frekuensi', false]],
                    ],
                ],
            ],

            // ======================== KELAS 4 ========================
            'kelas 4::Bilangan Cacah sampai 10.000' => [
                'title' => 'Kuis Bilangan Cacah sampai 10.000',
                'description' => 'Evaluasi membaca, menulis, nilai tempat ribuan, dan operasi bilangan sampai 10.000.',
                'questions' => [
                    [
                        'question_text' => 'Pada bilangan 6.482, angka 6 menempati nilai tempat ...',
                        'options' => [['Ratusan', false], ['Ribuan', true], ['Puluhan', false], ['Satuan', false]],
                    ],
                    [
                        'question_text' => 'Lambang bilangan dari "lima ribu dua ratus tujuh" adalah ...',
                        'options' => [['5.270', false], ['5.207', true], ['5.027', false], ['5.720', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 3.450 + 2.380 adalah ...',
                        'options' => [['5.730', false], ['5.830', true], ['5.930', false], ['5.820', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 6.200 - 2.750 adalah ...',
                        'options' => [['3.450', true], ['3.550', false], ['4.450', false], ['3.350', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 125 x 4 adalah ...',
                        'options' => [['400', false], ['450', false], ['500', true], ['525', false]],
                    ],
                ],
            ],
            'kelas 4::Pecahan dan Desimal' => [
                'title' => 'Kuis Pecahan dan Desimal (Kelas 4)',
                'description' => 'Evaluasi pecahan senilai, menyederhanakan pecahan, serta bentuk desimal dan persen.',
                'questions' => [
                    [
                        'question_text' => 'Pecahan yang senilai dengan 1/2 adalah ...',
                        'options' => [['2/3', false], ['3/6', true], ['2/5', false], ['3/4', false]],
                    ],
                    [
                        'question_text' => 'Bentuk paling sederhana dari pecahan 8/12 adalah ...',
                        'options' => [['4/6', false], ['2/3', true], ['1/3', false], ['3/4', false]],
                    ],
                    [
                        'question_text' => 'Bentuk desimal dari pecahan 3/10 adalah ...',
                        'options' => [['0,03', false], ['0,3', true], ['3,0', false], ['0,33', false]],
                    ],
                    [
                        'question_text' => 'Bentuk persen dari pecahan 1/4 adalah ...',
                        'options' => [['14%', false], ['20%', false], ['25%', true], ['40%', false]],
                    ],
                    [
                        'question_text' => 'Tanda perbandingan yang tepat untuk 2/5 ... 4/5 adalah ...',
                        'options' => [['>', false], ['<', true], ['=', false], ['>=', false]],
                    ],
                ],
            ],
            'kelas 4::Pola Gambar dan Pola Bilangan' => [
                'title' => 'Kuis Pola Gambar dan Pola Bilangan',
                'description' => 'Evaluasi menentukan suku berikutnya pada pola bilangan dan pola gambar.',
                'questions' => [
                    [
                        'question_text' => 'Bilangan berikutnya pada pola 4, 8, 12, 16, ... adalah ...',
                        'options' => [['18', false], ['20', true], ['22', false], ['24', false]],
                    ],
                    [
                        'question_text' => 'Bilangan berikutnya pada pola 45, 40, 35, 30, ... adalah ...',
                        'options' => [['20', false], ['25', true], ['26', false], ['28', false]],
                    ],
                    [
                        'question_text' => 'Pola gambar: lingkaran, segitiga, persegi, lingkaran, segitiga, ... Gambar selanjutnya adalah ...',
                        'options' => [['Lingkaran', false], ['Segitiga', false], ['Persegi', true], ['Bintang', false]],
                    ],
                    [
                        'question_text' => 'Bilangan yang tepat untuk mengisi pola 3, 6, 12, 24, ... adalah ...',
                        'options' => [['36', false], ['48', true], ['30', false], ['42', false]],
                    ],
                    [
                        'question_text' => 'Aturan pada pola bilangan 5, 11, 17, 23, 29 adalah ...',
                        'options' => [['Ditambah 5', false], ['Ditambah 6', true], ['Dikali 2', false], ['Ditambah 7', false]],
                    ],
                ],
            ],
            'kelas 4::Pengukuran Luas dan Volume' => [
                'title' => 'Kuis Pengukuran Luas dan Volume',
                'description' => 'Evaluasi luas persegi, persegi panjang, serta satuan volume liter dan mililiter.',
                'questions' => [
                    [
                        'question_text' => 'Luas persegi yang memiliki panjang sisi 7 cm adalah ...',
                        'options' => [['28 cm2', false], ['49 cm2', true], ['14 cm2', false], ['42 cm2', false]],
                    ],
                    [
                        'question_text' => 'Sebuah persegi panjang memiliki panjang 12 cm dan lebar 5 cm. Luasnya adalah ...',
                        'options' => [['17 cm2', false], ['34 cm2', false], ['60 cm2', true], ['50 cm2', false]],
                    ],
                    [
                        'question_text' => '2 liter sama dengan ... mililiter (ml).',
                        'options' => [['200 ml', false], ['2.000 ml', true], ['20 ml', false], ['20.000 ml', false]],
                    ],
                    [
                        'question_text' => 'Keliling persegi dengan panjang sisi 9 cm adalah ...',
                        'options' => [['18 cm', false], ['36 cm', true], ['81 cm', false], ['27 cm', false]],
                    ],
                    [
                        'question_text' => 'Sebuah bangun tersusun dari 15 kubus satuan. Volume bangun tersebut adalah ...',
                        'options' => [['10 kubus satuan', false], ['15 kubus satuan', true], ['20 kubus satuan', false], ['5 kubus satuan', false]],
                    ],
                ],
            ],
            'kelas 4::Bangun Datar dan Diagram Batang' => [
                'title' => 'Kuis Bangun Datar dan Diagram Batang',
                'description' => 'Evaluasi ciri-ciri bangun datar dan membaca data pada diagram batang.',
                'questions' => [
                    [
                        'question_text' => 'Segitiga yang ketiga sisinya sama panjang disebut segitiga ...',
                        'options' => [['Sama kaki', false], ['Sama sisi', true], ['Siku-siku', false], ['Sembarang', false]],
                    ],
                    [
                        'question_text' => 'Bangun segi empat yang memiliki sepasang sisi sejajar disebut ...',
                        'options' => [['Persegi', false], ['Belah ketupat', false], ['Trapesium', true], ['Layang-layang', false]],
                    ],
                    [
                        'question_text' => 'Pada diagram batang hobi siswa: Sepak Bola = 14, Basket = 8, Renang = 11. Hobi yang paling sedikit peminatnya adalah ...',
                        'options' => [['Sepak Bola', false], ['Basket', true], ['Renang', false], ['Semua sama', false]],
                    ],
                    [
                        'question_text' => 'Selisih peminat Sepak Bola (14) dan Basket (8) pada data di atas adalah ...',
                        'options' => [['4 siswa', false], ['6 siswa', true], ['8 siswa', false], ['22 siswa', false]],
                    ],
                    [
                        'question_text' => 'Pada diagram batang, nilai suatu data ditunjukkan oleh ...',
                        'options' => [['Tinggi atau panjang batang', true], ['Warna latar belakang', false], ['Ketebalan garis tepi', false], ['Bentuk judul diagram', false]],
                    ],
                ],
            ],

            // ======================== KELAS 5 ========================
            'kelas 5::Bilangan Cacah sampai 100.000 (dan 1.000.000)' => [
                'title' => 'Kuis Bilangan Cacah sampai 1.000.000',
                'description' => 'Evaluasi nilai tempat puluh ribuan hingga jutaan serta operasi hitung bilangan besar.',
                'questions' => [
                    [
                        'question_text' => 'Pada bilangan 458.290, angka 4 menempati nilai tempat ...',
                        'options' => [['Puluh ribuan', false], ['Ratus ribuan', true], ['Jutaan', false], ['Ribuan', false]],
                    ],
                    [
                        'question_text' => 'Lambang bilangan dari "tiga ratus dua puluh lima ribu empat ratus" adalah ...',
                        'options' => [['325.040', false], ['325.400', true], ['320.540', false], ['352.400', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 42.500 + 17.800 adalah ...',
                        'options' => [['59.300', false], ['60.300', true], ['61.300', false], ['60.200', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 85.000 - 27.500 adalah ...',
                        'options' => [['57.500', true], ['58.500', false], ['67.500', false], ['56.500', false]],
                    ],
                    [
                        'question_text' => 'Urutan bilangan 125.000, 98.500, 210.000, 150.000 dari yang terbesar adalah ...',
                        'options' => [['210.000, 150.000, 125.000, 98.500', true], ['98.500, 125.000, 150.000, 210.000', false], ['210.000, 125.000, 150.000, 98.500', false], ['150.000, 210.000, 125.000, 98.500', false]],
                    ],
                ],
            ],
            'kelas 5::KPK dan FPB' => [
                'title' => 'Kuis KPK dan FPB',
                'description' => 'Evaluasi menentukan bilangan prima, KPK, FPB, dan soal cerita penerapannya.',
                'questions' => [
                    [
                        'question_text' => 'Bilangan prima yang terletak antara 10 dan 20 adalah ...',
                        'options' => [['11, 13, 15, 17', false], ['11, 13, 17, 19', true], ['11, 13, 17, 18', false], ['12, 13, 17, 19', false]],
                    ],
                    [
                        'question_text' => 'KPK dari 6 dan 8 adalah ...',
                        'options' => [['12', false], ['18', false], ['24', true], ['48', false]],
                    ],
                    [
                        'question_text' => 'FPB dari 18 dan 24 adalah ...',
                        'options' => [['3', false], ['6', true], ['9', false], ['12', false]],
                    ],
                    [
                        'question_text' => 'Lampu A menyala setiap 4 detik dan lampu B setiap 6 detik. Jika menyala bersama sekarang, keduanya akan menyala bersama lagi setelah ...',
                        'options' => [['10 detik', false], ['12 detik', true], ['18 detik', false], ['24 detik', false]],
                    ],
                    [
                        'question_text' => 'Ibu punya 12 kue dan 18 permen yang akan dibagikan sama banyak ke beberapa anak. Jumlah anak terbanyak yang dapat menerima adalah ...',
                        'options' => [['3 anak', false], ['4 anak', false], ['6 anak', true], ['9 anak', false]],
                    ],
                ],
            ],
            'kelas 5::Operasi Hitung Pecahan' => [
                'title' => 'Kuis Operasi Hitung Pecahan',
                'description' => 'Evaluasi penjumlahan, pengurangan, perkalian, dan pembagian pecahan.',
                'questions' => [
                    [
                        'question_text' => 'Hasil dari 1/2 + 1/3 adalah ...',
                        'options' => [['2/5', false], ['5/6', true], ['2/6', false], ['4/6', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 3/4 - 1/2 adalah ...',
                        'options' => [['1/4', true], ['2/4', false], ['1/2', false], ['2/2', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 2/3 x 3/4 adalah ...',
                        'options' => [['1/2', true], ['5/7', false], ['6/7', false], ['2/4', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 3/5 : 1/2 adalah ...',
                        'options' => [['3/10', false], ['6/5', true], ['4/5', false], ['2/5', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 1 1/2 + 2 1/4 adalah ...',
                        'options' => [['3 1/4', false], ['3 3/4', true], ['3 2/6', false], ['4 1/4', false]],
                    ],
                ],
            ],
            'kelas 5::Keliling dan Luas Daerah Bangun Datar' => [
                'title' => 'Kuis Keliling dan Luas Bangun Datar',
                'description' => 'Evaluasi keliling dan luas persegi, persegi panjang, segitiga, jajargenjang, dan trapesium.',
                'questions' => [
                    [
                        'question_text' => 'Luas segitiga dengan alas 10 cm dan tinggi 8 cm adalah ...',
                        'options' => [['80 cm2', false], ['40 cm2', true], ['18 cm2', false], ['36 cm2', false]],
                    ],
                    [
                        'question_text' => 'Keliling persegi panjang dengan panjang 14 cm dan lebar 6 cm adalah ...',
                        'options' => [['20 cm', false], ['40 cm', true], ['84 cm', false], ['28 cm', false]],
                    ],
                    [
                        'question_text' => 'Luas jajargenjang dengan alas 12 cm dan tinggi 7 cm adalah ...',
                        'options' => [['42 cm2', false], ['84 cm2', true], ['38 cm2', false], ['19 cm2', false]],
                    ],
                    [
                        'question_text' => 'Luas trapesium dengan sisi sejajar 8 cm dan 12 cm serta tinggi 5 cm adalah ...',
                        'options' => [['50 cm2', true], ['100 cm2', false], ['40 cm2', false], ['60 cm2', false]],
                    ],
                    [
                        'question_text' => 'Sebuah persegi memiliki keliling 36 cm. Panjang sisi persegi tersebut adalah ...',
                        'options' => [['6 cm', false], ['9 cm', true], ['12 cm', false], ['18 cm', false]],
                    ],
                ],
            ],
            'kelas 5::Sudut dan Pengolahan Data' => [
                [
                    'title' => 'Kuis Sudut dan Pengolahan Data',
                    'description' => 'Evaluasi pengukuran sudut dengan busur derajat dan penyajian data diagram garis/tabel.',
                    'questions' => [
                        [
                            'question_text' => 'Alat yang digunakan untuk mengukur besar sudut secara tepat adalah ...',
                            'options' => [['Penggaris', false], ['Jangka', false], ['Busur derajat', true], ['Meteran', false]],
                        ],
                        [
                            'question_text' => 'Besar sudut lurus adalah ...',
                            'options' => [['90 derajat', false], ['180 derajat', true], ['270 derajat', false], ['360 derajat', false]],
                        ],
                        [
                            'question_text' => 'Satu putaran penuh memiliki besar sudut ...',
                            'options' => [['90 derajat', false], ['180 derajat', false], ['270 derajat', false], ['360 derajat', true]],
                        ],
                        [
                            'question_text' => 'Diagram yang paling cocok untuk melihat perkembangan suhu atau berat badan dari waktu ke waktu adalah ...',
                            'options' => [['Diagram garis', true], ['Piktogram', false], ['Diagram lingkaran', false], ['Turus', false]],
                        ],
                        [
                            'question_text' => 'Pada data nilai: 60, 70, 80, 80, 90, nilai yang paling sering muncul adalah ...',
                            'options' => [['60', false], ['70', false], ['80', true], ['90', false]],
                        ],
                    ],
                ],
                [
                    'title' => 'Kuis Campuran Sudut dan Pengolahan Data',
                    'description' => 'Evaluasi lanjutan materi Sudut dan Pengolahan Data dengan tipe soal pilihan ganda, tebak gambar, dan esai.',
                    'questions' => [
                        [
                            'type' => 'choice_image',
                            'question_text' => 'Sudut yang besarnya lebih dari 90 derajat dan kurang dari 180 derajat disebut ...',
                            'options' => [['Sudut lancip', false], ['Sudut siku-siku', false], ['Sudut tumpul', true], ['Sudut lurus', false]],
                        ],
                        [
                            'type' => 'choice_image',
                            'question_text' => 'Diketahui data tinggi badan 5 siswa (cm): 140, 145, 140, 150, 145. Modus dari data tersebut adalah ...',
                            'options' => [['140 dan 145', true], ['140 saja', false], ['145 saja', false], ['150', false]],
                        ],
                        [
                            'type' => 'guess_image',
                            'image_key' => 'kelas5_sudut_siku',
                            'question_text' => 'Perhatikan gambar sudut berikut! Disebut apakah jenis sudut pada gambar di atas?',
                            'essay_answers' => ['sudut siku-siku', 'siku-siku', 'siku siku', 'sudut siku siku'],
                        ],
                        [
                            'type' => 'guess_image',
                            'image_key' => 'kelas5_diagram_batang',
                            'question_text' => 'Perhatikan diagram batang pada gambar! Pada hari apakah nilai ulangan tertinggi diperoleh?',
                            'essay_answers' => ['rabu', 'hari rabu'],
                        ],
                        [
                            'type' => 'essay',
                            'image_key' => 'kelas5_essay_sudut_berpelurus',
                            'question_text' => 'Perhatikan gambar sudut berpelurus di atas! Jika diketahui salah satu sudut besarnya 65 derajat, tentukan besar sudut x beserta langkah perhitungannya!',
                            'essay_answers' => ['115 derajat', '115', '180 - 65 = 115 derajat'],
                        ],
                        [
                            'type' => 'essay',
                            'question_text' => 'Sebuah segitiga memiliki dua sudut yang besarnya 50 derajat dan 60 derajat. Hitunglah besar sudut ketiga pada segitiga tersebut dan jelaskan caranya!',
                            'essay_answers' => ['70 derajat', '70', '180 - (50 + 60) = 70 derajat'],
                        ],
                        [
                            'type' => 'essay',
                            'question_text' => 'Nilai ulangan Matematika Dina adalah 80, 90, 75, 85, dan 70. Berapakah rata-rata (mean) nilai ulangan Dina? Tuliskan langkah perhitungannya!',
                            'essay_answers' => ['80', 'rata-rata 80', '(80 + 90 + 75 + 85 + 70) / 5 = 80'],
                        ],
                    ],
                ],
            ],

            // ======================== KELAS 6 ========================
            'kelas 6::Pecahan dan Desimal' => [
                'title' => 'Kuis Pecahan dan Desimal (Kelas 6)',
                'description' => 'Evaluasi perkalian dan pembagian pecahan dengan bilangan asli serta operasi desimal.',
                'questions' => [
                    [
                        'question_text' => 'Hasil dari 3/4 x 12 adalah ...',
                        'options' => [['6', false], ['8', false], ['9', true], ['10', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 4 : 1/2 adalah ...',
                        'options' => [['2', false], ['6', false], ['8', true], ['4', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 2,5 + 1,75 adalah ...',
                        'options' => [['3,25', false], ['4,25', true], ['4,15', false], ['3,80', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari 0,6 x 0,5 adalah ...',
                        'options' => [['0,03', false], ['0,3', true], ['3,0', false], ['0,11', false]],
                    ],
                    [
                        'question_text' => 'Bentuk desimal dari 3/4 adalah ...',
                        'options' => [['0,25', false], ['0,5', false], ['0,75', true], ['0,8', false]],
                    ],
                ],
            ],
            'kelas 6::Rasio' => [
                'title' => 'Kuis Rasio dan Perbandingan',
                'description' => 'Evaluasi menyederhanakan rasio dan menyelesaikan soal perbandingan senilai.',
                'questions' => [
                    [
                        'question_text' => 'Bentuk paling sederhana dari rasio 12 : 18 adalah ...',
                        'options' => [['2 : 3', true], ['3 : 2', false], ['4 : 6', false], ['6 : 9', false]],
                    ],
                    [
                        'question_text' => 'Di kelas terdapat 15 siswa laki-laki dan 20 siswa perempuan. Rasio siswa laki-laki terhadap perempuan adalah ...',
                        'options' => [['3 : 4', true], ['4 : 3', false], ['3 : 5', false], ['5 : 4', false]],
                    ],
                    [
                        'question_text' => 'Perbandingan kelereng Ali dan Budi adalah 2 : 5. Jika kelereng Ali 10 butir, banyak kelereng Budi adalah ...',
                        'options' => [['20 butir', false], ['25 butir', true], ['30 butir', false], ['15 butir', false]],
                    ],
                    [
                        'question_text' => 'Harga 3 buku adalah Rp15.000. Harga 5 buku yang sama adalah ...',
                        'options' => [['Rp20.000', false], ['Rp25.000', true], ['Rp30.000', false], ['Rp22.500', false]],
                    ],
                    [
                        'question_text' => 'Rasio antara 500 gram dan 2 kg adalah ...',
                        'options' => [['1 : 2', false], ['1 : 4', true], ['2 : 5', false], ['250 : 1', false]],
                    ],
                ],
            ],
            'kelas 6::Kubus, Balok, dan Sistem Berpetak' => [
                'title' => 'Kuis Kubus, Balok, dan Sistem Berpetak',
                'description' => 'Evaluasi volume dan luas permukaan kubus/balok serta titik koordinat berpetak.',
                'questions' => [
                    [
                        'question_text' => 'Volume kubus dengan panjang rusuk 5 cm adalah ...',
                        'options' => [['25 cm3', false], ['100 cm3', false], ['125 cm3', true], ['150 cm3', false]],
                    ],
                    [
                        'question_text' => 'Volume balok dengan panjang 8 cm, lebar 5 cm, dan tinggi 4 cm adalah ...',
                        'options' => [['120 cm3', false], ['160 cm3', true], ['80 cm3', false], ['140 cm3', false]],
                    ],
                    [
                        'question_text' => 'Luas permukaan kubus dengan panjang rusuk 4 cm adalah ...',
                        'options' => [['64 cm2', false], ['96 cm2', true], ['48 cm2', false], ['24 cm2', false]],
                    ],
                    [
                        'question_text' => 'Pada bidang koordinat (x, y), titik A(3, 5) berada pada posisi ...',
                        'options' => [['3 satuan ke kanan, 5 satuan ke atas', true], ['5 satuan ke kanan, 3 satuan ke atas', false], ['3 satuan ke kiri, 5 satuan ke bawah', false], ['3 satuan ke atas, 5 satuan ke kanan', false]],
                    ],
                    [
                        'question_text' => 'Luas permukaan balok dengan p = 6 cm, l = 4 cm, dan t = 3 cm adalah ...',
                        'options' => [['72 cm2', false], ['108 cm2', true], ['54 cm2', false], ['96 cm2', false]],
                    ],
                ],
            ],
            'kelas 6::Peluang' => [
                'title' => 'Kuis Peluang',
                'description' => 'Evaluasi skala peluang (pasti, mungkin, mustahil) dan peluang sederhana.',
                'questions' => [
                    [
                        'question_text' => 'Matahari terbit dari sebelah barat termasuk kejadian yang ...',
                        'options' => [['Pasti terjadi', false], ['Mungkin terjadi', false], ['Mustahil terjadi', true], ['Sangat mungkin', false]],
                    ],
                    [
                        'question_text' => 'Pada pelemparan sebuah uang koin (angka dan gambar), peluang muncul sisi gambar adalah ...',
                        'options' => [['1/2', true], ['1/3', false], ['1/4', false], ['1', false]],
                    ],
                    [
                        'question_text' => 'Pada pelemparan sebuah dadu bermata 1 sampai 6, peluang muncul angka 4 adalah ...',
                        'options' => [['1/2', false], ['1/3', false], ['1/6', true], ['4/6', false]],
                    ],
                    [
                        'question_text' => 'Di dalam kotak ada 3 bola merah, 2 bola biru, dan 5 bola hijau. Peluang terambil bola merah adalah ...',
                        'options' => [['3/10', true], ['2/10', false], ['5/10', false], ['3/7', false]],
                    ],
                    [
                        'question_text' => 'Dari kotak berisi 3 bola merah, 2 bola biru, dan 5 bola hijau, warna yang paling besar peluangnya terambil adalah ...',
                        'options' => [['Merah', false], ['Biru', false], ['Hijau', true], ['Semua sama', false]],
                    ],
                ],
            ],
            'kelas 6::Operasi Hitung Campuran dan Analisis Data' => [
                'title' => 'Kuis Operasi Campuran dan Analisis Data',
                'description' => 'Evaluasi urutan operasi hitung campuran serta menghitung mean, median, dan modus.',
                'questions' => [
                    [
                        'question_text' => 'Hasil dari 12 + 8 x 3 adalah ...',
                        'options' => [['60', false], ['36', true], ['23', false], ['44', false]],
                    ],
                    [
                        'question_text' => 'Hasil dari (24 - 6) : 3 + 5 adalah ...',
                        'options' => [['11', true], ['9', false], ['13', false], ['27', false]],
                    ],
                    [
                        'question_text' => 'Diketahui data nilai: 70, 80, 90, 80, 80. Modus dari data tersebut adalah ...',
                        'options' => [['70', false], ['80', true], ['90', false], ['85', false]],
                    ],
                    [
                        'question_text' => 'Median dari data 60, 70, 75, 85, 90 adalah ...',
                        'options' => [['70', false], ['75', true], ['80', false], ['85', false]],
                    ],
                    [
                        'question_text' => 'Rata-rata (mean) dari data 70, 80, 90, 80 adalah ...',
                        'options' => [['75', false], ['80', true], ['85', false], ['78', false]],
                    ],
                ],
            ],
        ];
    }

    /**
     * Generate gambar JPG untuk soal tebak gambar / esai jika belum tersedia.
     */
    private function ensureQuestionImage(string $imageKey): string
    {
        $filename = "{$imageKey}.jpg";
        $relativeDiskPath = "questionsImage/{$filename}";
        $fullPath = Storage::disk('public')->path($relativeDiskPath);

        if (file_exists($fullPath) || !extension_loaded('gd')) {
            return "storage/{$relativeDiskPath}";
        }

        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $width = 800;
        $height = 480;
        $img = imagecreatetruecolor($width, $height);

        $bg = imagecolorallocate($img, 248, 250, 252);
        $border = imagecolorallocate($img, 203, 213, 225);
        $dark = imagecolorallocate($img, 15, 23, 42);
        $muted = imagecolorallocate($img, 71, 85, 105);
        $blue = imagecolorallocate($img, 37, 99, 235);
        $red = imagecolorallocate($img, 220, 38, 38);
        $emerald = imagecolorallocate($img, 5, 150, 105);
        $amber = imagecolorallocate($img, 217, 119, 6);
        $softBlue = imagecolorallocate($img, 219, 234, 254);

        imagefilledrectangle($img, 0, 0, $width, $height, $bg);
        imagerectangle($img, 12, 12, $width - 13, $height - 13, $border);

        $fontBold = $this->findFont([
            'C:\\Windows\\Fonts\\segoeuib.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
        ]);

        if ($imageKey === 'kelas5_sudut_siku') {
            $this->drawText($img, $fontBold, 20, 48, 56, $dark, 'Perhatikan Gambar Sudut ABC');
            imagesetthickness($img, 6);
            // Garis vertikal AB dan horizontal BC membentuk sudut 90 derajat
            imageline($img, 260, 115, 260, 360, $blue);
            imageline($img, 260, 360, 560, 360, $blue);
            // Kotak tanda siku-siku
            imagesetthickness($img, 3);
            imagerectangle($img, 260, 315, 305, 360, $red);
            // Titik sudut
            imagefilledellipse($img, 260, 115, 14, 14, $dark);
            imagefilledellipse($img, 260, 360, 14, 14, $dark);
            imagefilledellipse($img, 560, 360, 14, 14, $dark);

            $this->drawText($img, $fontBold, 18, 225, 125, $dark, 'A');
            $this->drawText($img, $fontBold, 18, 225, 375, $dark, 'B');
            $this->drawText($img, $fontBold, 18, 575, 375, $dark, 'C');
            $this->drawText($img, $fontBold, 14, 325, 345, $red, '90 derajat');
        } elseif ($imageKey === 'kelas5_diagram_batang') {
            $this->drawText($img, $fontBold, 18, 48, 54, $dark, 'Diagram Batang Nilai Ulangan Matematika');
            imagesetthickness($img, 2);
            // Sumbu Y dan X
            imageline($img, 120, 95, 120, 390, $dark);
            imageline($img, 120, 390, 720, 390, $dark);

            $bars = [
                ['Senin', 60, $blue],
                ['Selasa', 80, $emerald],
                ['Rabu', 90, $amber],
                ['Kamis', 70, $red],
            ];

            // Garis bantu horizontal
            foreach ([20, 40, 60, 80, 100] as $val) {
                $y = (int) (390 - ($val * 2.6));
                imageline($img, 115, $y, 710, $y, $border);
                $this->drawText($img, $fontBold, 12, 65, $y + 5, $muted, (string) $val);
            }

            $xStart = 175;
            foreach ($bars as [$label, $value, $color]) {
                $barHeight = (int) ($value * 2.6);
                $yTop = 390 - $barHeight;
                imagefilledrectangle($img, $xStart, $yTop, $xStart + 80, 390, $color);
                $this->drawText($img, $fontBold, 14, $xStart + 26, $yTop - 10, $dark, (string) $value);
                $this->drawText($img, $fontBold, 14, $xStart + 12, 422, $dark, $label);
                $xStart += 135;
            }
        } elseif ($imageKey === 'kelas5_essay_sudut_berpelurus') {
            $this->drawText($img, $fontBold, 18, 48, 54, $dark, 'Gambar Sudut Berpelurus (Garis Lurus = 180 derajat)');
            imagesetthickness($img, 5);
            // Garis lurus PQ
            imageline($img, 120, 340, 680, 340, $dark);
            // Garis miring OR membentuk 65 derajat di kanan dan x derajat di kiri
            imageline($img, 400, 340, 560, 130, $blue);
            // Busur setengah lingkaran
            imagesetthickness($img, 3);
            imagefilledellipse($img, 400, 340, 14, 14, $red);
            imagearc($img, 400, 340, 160, 160, 180, 360, $red);

            $this->drawText($img, $fontBold, 16, 100, 370, $dark, 'P');
            $this->drawText($img, $fontBold, 16, 392, 375, $dark, 'O');
            $this->drawText($img, $fontBold, 16, 685, 370, $dark, 'Q');
            $this->drawText($img, $fontBold, 16, 570, 130, $dark, 'R');

            imagefilledrectangle($img, 240, 220, 345, 260, $softBlue);
            $this->drawText($img, $fontBold, 16, 260, 248, $blue, 'x = ?');
            $this->drawText($img, $fontBold, 16, 480, 295, $red, '65 derajat');
        }

        imagejpeg($img, $fullPath, 90);
        imagedestroy($img);

        return "storage/{$relativeDiskPath}";
    }

    private function drawText($img, ?string $fontPath, int $size, int $x, int $y, int $color, string $text): void
    {
        if ($fontPath) {
            imagettftext($img, $size, 0, $x, $y, $color, $fontPath, $text);
        } else {
            imagestring($img, 5, $x, max(0, $y - 14), $text, $color);
        }
    }

    private function findFont(array $candidates): ?string
    {
        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }
        return null;
    }
}

