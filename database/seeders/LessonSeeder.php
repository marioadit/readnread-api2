<?php

namespace Database\Seeders;

use App\Models\Classes;
use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class LessonSeeder extends Seeder
{
    /**
     * Seeder materi pembelajaran Matematika untuk Kelas 1 SD s/d Kelas 6 SD.
     * Setiap jenjang kelas memiliki 5 materi pembelajaran yang di-seed ke seluruh
     * rombel/kelas pada level yang sesuai (mis. Kelas 1 A, Kelas 1 B, dst.).
     */
    public function run(): void
    {
        $lessonsByLevel = [
            'kelas 1' => [
                [
                    'title' => 'Bilangan 1 sampai 10',
                    'description' => 'Membilang banyak benda, membaca dan menulis lambang bilangan, serta membandingkan dan mengurutkan bilangan satuan.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membilang banyak benda dari 1 sampai 10 secara urut.
- Membaca dan menulis lambang bilangan 1 sampai 10.
- Membandingkan dua bilangan (lebih banyak, lebih sedikit, atau sama banyak).
- Mengurutkan bilangan dari yang terkecil hingga terbesar dan sebaliknya.

1. Mengenal Lambang dan Nama Bilangan 1 - 10
1 = satu      6 = enam
2 = dua       7 = tujuh
3 = tiga      8 = delapan
4 = empat     9 = sembilan
5 = lima     10 = sepuluh

2. Membilang Banyak Benda
Untuk mengetahui jumlah benda, tunjuk dan hitung benda satu per satu secara berurutan.
Contoh:
- Ada 4 buah apel: 🍎 🍎 🍎 🍎 -> ditulis 4 (empat).
- Ada 7 buah pensil: ✏️ ✏️ ✏️ ✏️ ✏️ ✏️ ✏️ -> ditulis 7 (tujuh).

3. Membandingkan dan Mengurutkan Bilangan
- 8 lebih besar dari 5 (8 > 5).
- 3 lebih kecil dari 6 (3 < 6).
- Urutan dari terkecil: 1, 2, 3, 4, 5, 6, 7, 8, 9, 10.
- Urutan dari terbesar: 10, 9, 8, 7, 6, 5, 4, 3, 2, 1.

Contoh Soal:
Urutkan bilangan berikut dari yang paling kecil: 7, 2, 9, 4.
Jawaban: 2, 4, 7, 9.
TEXT,
                ],
                [
                    'title' => 'Penjumlahan dan Pengurangan Bilangan sampai 10',
                    'description' => 'Memahami konsep dasar tambah dan kurang melalui benda konkret serta menyelesaikan soal cerita sederhana.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Memahami penjumlahan sebagai menggabungkan dua kelompok benda.
- Memahami pengurangan sebagai mengambil sebagian benda dari kelompoknya.
- Menyelesaikan soal cerita penjumlahan dan pengurangan sederhana sampai 10.

1. Konsep Penjumlahan (+)
Penjumlahan berarti menggabungkan atau menambah banyak benda.
Contoh:
Di piring ada 3 kue. Ibu menambah 2 kue lagi.
3 + 2 = 5. Jadi, sekarang ada 5 kue.

2. Konsep Pengurangan (-)
Pengurangan berarti mengambil atau mengurangi sebagian benda sehingga sisanya menjadi lebih sedikit.
Contoh:
Budi memiliki 8 kelereng. Sebanyak 3 kelereng diberikan kepada adiknya.
8 - 3 = 5. Jadi, sisa kelereng Budi ada 5 buah.

3. Contoh Soal Cerita
Soal: Siti memetik 4 bunga mawar merah dan 5 bunga mawar putih. Berapa jumlah semua bunga yang dipetik Siti?
Penyelesaian: 4 + 5 = 9.
Jadi, jumlah semua bunga Siti adalah 9 tangkai.
TEXT,
                ],
                [
                    'title' => 'Berbagai Bentuk Benda (Bangun Datar dan Bangun Ruang Sederhana)',
                    'description' => 'Mengenal dan mengelompokkan bentuk segitiga, segi empat, lingkaran, kubus, balok, dan bola.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Mengenal bentuk bangun datar sederhana: segitiga, segi empat, dan lingkaran.
- Mengenal bentuk bangun ruang sederhana: kubus, balok, dan bola.
- Mengelompokkan benda di sekitar berdasarkan bentuknya.

1. Bangun Datar Sederhana
- Segitiga: memiliki 3 sisi dan 3 sudut. Contoh benda: penggaris segitiga, potongan pizza.
- Segi Empat: memiliki 4 sisi dan 4 sudut. Contoh benda: buku tulis, papan tulis, jendela.
- Lingkaran: memiliki 1 sisi lengkung dan tidak memiliki sudut. Contoh benda: jam dinding bulat, roda, uang koin.

2. Bangun Ruang Sederhana
- Kubus: memiliki 6 sisi berbentuk persegi yang sama besar. Contoh benda: dadu, rubik.
- Balok: memiliki 6 sisi berbentuk persegi panjang (sisi berhadapan sama besar). Contoh benda: kotak pensil, penghapus, lemari.
- Bola: berbentuk bulat sempurna dan dapat menggelinding ke segala arah. Contoh benda: bola sepak, kelereng, jeruk.

Rangkuman:
Bangun datar berbentuk pipih (rata), sedangkan bangun ruang memiliki isi atau ruang di dalamnya.
TEXT,
                ],
                [
                    'title' => 'Bilangan 11 sampai 20',
                    'description' => 'Mengenal nilai tempat puluhan dan satuan, mengurutkan bilangan, serta operasi penjumlahan dan pengurangan hingga 20.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membaca dan menulis bilangan 11 sampai 20.
- Menentukan nilai tempat puluhan dan satuan pada bilangan belasan.
- Melakukan penjumlahan dan pengurangan dengan hasil sampai 20.

1. Mengenal Bilangan 11 - 20
11 = sebelas         16 = enam belas
12 = dua belas       17 = tujuh belas
13 = tiga belas      18 = delapan belas
14 = empat belas     19 = sembilan belas
15 = lima belas      20 = dua puluh

2. Nilai Tempat Puluhan dan Satuan
Setiap bilangan dua angka terdiri dari puluhan (di kiri) dan satuan (di kanan).
Contoh:
- 14 = 1 puluhan + 4 satuan (10 + 4)
- 18 = 1 puluhan + 8 satuan (10 + 8)
- 20 = 2 puluhan + 0 satuan (20 + 0)

3. Penjumlahan dan Pengurangan hingga 20
- Penjumlahan: 9 + 5 = 14 (hitung maju 5 langkah dari 9 -> 10, 11, 12, 13, 14).
- Pengurangan: 16 - 4 = 12 (hitung mundur 4 langkah dari 16 -> 15, 14, 13, 12).
TEXT,
                ],
                [
                    'title' => 'Pengukuran Panjang dan Waktu',
                    'description' => 'Membandingkan panjang benda menggunakan satuan tidak baku serta mengenal urutan waktu (pagi, siang, malam, dan nama hari).',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membandingkan panjang benda (lebih panjang, lebih pendek, sama panjang).
- Mengukur panjang benda dengan satuan tidak baku (jengkal, depa, langkah, pensil).
- Mengenal urutan waktu dalam sehari dan nama-nama hari dalam seminggu.

1. Pengukuran Panjang dengan Satuan Tidak Baku
Kita dapat mengukur panjang benda menggunakan anggota tubuh atau benda lain:
- Jengkal: jarak dari ujung ibu jari ke ujung jari kelingking saat direntangkan.
- Langkah: jarak satu kaki melangkah ke depan.
- Depa: jarak kedua tangan direntangkan.
Contoh: Panjang meja belajar adalah 5 jengkal, sedangkan panjang buku adalah 2 jengkal. Maka meja belajar lebih panjang daripada buku.

2. Mengenal Urutan Waktu
- Pagi hari: matahari terbit, berangkat ke sekolah.
- Siang hari: matahari terasa terik, pulang sekolah dan makan siang.
- Sore hari: matahari condong ke barat, bermain dan mandi sore.
- Malam hari: langit gelap, bulan dan bintang tampak, waktunya tidur.

3. Nama-Nama Hari dalam Seminggu
Senin -> Selasa -> Rabu -> Kamis -> Jumat -> Sabtu -> Minggu (total 7 hari).
TEXT,
                ],
            ],

            'kelas 2' => [
                [
                    'title' => 'Bilangan Cacah sampai 100',
                    'description' => 'Membaca, menulis, mengurutkan bilangan hingga 100, serta menentukan nilai tempat ratusan, puluhan, dan satuan.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membaca dan menulis lambang bilangan cacah sampai 100.
- Menentukan nilai tempat ratusan, puluhan, dan satuan.
- Membandingkan dan mengurutkan bilangan dua angka hingga 100.

1. Nilai Tempat Bilangan
- Bilangan 1 sampai 99 memiliki nilai tempat puluhan dan satuan.
  Contoh: 57 = 5 puluhan + 7 satuan = 50 + 7 (dibaca: lima puluh tujuh).
- Bilangan 100 memiliki nilai tempat ratusan, puluhan, dan satuan.
  100 = 1 ratusan + 0 puluhan + 0 satuan (dibaca: seratus).

2. Membandingkan Bilangan
Bandingkan angka puluhannya terlebih dahulu. Jika puluhannya sama, bandingkan angka satuannya.
Contoh:
- 64 dan 48 -> puluhan 6 > 4, maka 64 > 48.
- 73 dan 79 -> puluhan sama (7), satuan 3 < 9, maka 73 < 79.

3. Mengurutkan Bilangan
Contoh: Urutkan 45, 29, 81, 53 dari yang terbesar!
Jawaban: 81, 53, 45, 29.
TEXT,
                ],
                [
                    'title' => 'Penjumlahan dan Pengurangan Bilangan sampai 100',
                    'description' => 'Melakukan operasi hitung penjumlahan dan pengurangan bersusun, termasuk teknik menyimpan dan meminjam.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Melakukan penjumlahan bersusun pendek dengan teknik menyimpan.
- Melakukan pengurangan bersusun pendek dengan teknik meminjam.
- Menyelesaikan masalah sehari-hari menggunakan penjumlahan dan pengurangan.

1. Penjumlahan Bersusun (Teknik Menyimpan)
Contoh: 37 + 25 = ...
Langkah:
- Satuan: 7 + 5 = 12. Tulis 2 di tempat satuan, simpan 1 di tempat puluhan.
- Puluhan: 1 (simpanan) + 3 + 2 = 6.
Jadi, 37 + 25 = 62.

2. Pengurangan Bersusun (Teknik Meminjam)
Contoh: 52 - 18 = ...
Langkah:
- Satuan: 2 tidak cukup dikurangi 8, maka pinjam 1 puluhan (10) dari 5 puluhan, sehingga 5 menjadi 4 dan 2 menjadi 12.
- Satuan: 12 - 8 = 4.
- Puluhan: 4 - 1 = 3.
Jadi, 52 - 18 = 34.

Tips: Selalu sejajarkan angka satuan dengan satuan, dan puluhan dengan puluhan sebelum menghitung!
TEXT,
                ],
                [
                    'title' => 'Pengukuran Panjang, Berat, dan Waktu',
                    'description' => 'Mengukur dan membandingkan panjang serta berat benda dengan satuan baku (cm, m, gram, kg) dan membaca waktu pada jam.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Mengenal satuan baku panjang (cm, m) dan berat (gram, kg).
- Mengukur benda dengan penggaris dan timbangan.
- Membaca jam analog dengan tepat.

1. Pengukuran Panjang (cm dan m)
- Penggaris digunakan untuk mengukur benda pendek dalam sentimeter (cm).
- Meteran digunakan untuk mengukur benda lebih panjang dalam meter (m).
- Hubungan: 1 m = 100 cm.

2. Pengukuran Berat (gram dan kg)
- Gram (g) digunakan untuk benda ringan, kilogram (kg) untuk benda lebih berat.
- Hubungan: 1 kg = 1.000 gram.

3. Membaca Waktu pada Jam Analog
- Jarum pendek menunjukkan jam.
- Jarum panjang menunjukkan menit.
- Jika jarum pendek di angka 7 dan jarum panjang di angka 12, maka dibaca pukul 07.00 (pukul tujuh tepat).
- Jika jarum panjang di angka 6, berarti lewat 30 menit (setengah). Contoh: jarum pendek di antara 8 dan 9, jarum panjang di 6 -> pukul 08.30.
TEXT,
                ],
                [
                    'title' => 'Bangun Datar dan Bangun Ruang',
                    'description' => 'Mengidentifikasi ruas garis, sisi, sudut, titik sudut, serta menyusun pola bangun datar sederhana.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menentukan ruas garis, sisi, sudut, dan titik sudut pada bangun datar.
- Mengenal rusuk, sisi, dan titik sudut pada bangun ruang sederhana.
- Melanjutkan pola barisan bangun datar.

1. Unsur Bangun Datar
- Ruas garis / sisi: garis lurus yang membentuk tepi bangun datar.
- Sudut: daerah yang dibentuk oleh dua sisi yang bertemu.
- Titik sudut: titik pertemuan dua sisi.
Contoh:
- Segitiga: 3 sisi, 3 sudut, 3 titik sudut.
- Persegi & Persegi Panjang: 4 sisi, 4 sudut, 4 titik sudut.

2. Unsur Bangun Ruang (Kubus dan Balok)
- Kubus dan balok masing-masing memiliki 6 sisi, 12 rusuk, dan 8 titik sudut.

3. Pola Bangun Datar
Pola adalah susunan bentuk yang berulang secara teratur.
Contoh:
Lingkaran - Segitiga - Lingkaran - Segitiga - ...
Bentuk selanjutnya adalah Lingkaran.
TEXT,
                ],
                [
                    'title' => 'Pecahan Sederhana dan Penyajian Data',
                    'description' => 'Mengenal pecahan setengah (1/2), sepertiga (1/3), dan seperempat (1/4), serta membaca data dalam bentuk tabel atau turus.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Memahami makna pecahan 1/2, 1/3, dan 1/4 dari benda utuh yang dibagi sama besar.
- Membaca dan menafsirkan data sederhana dalam bentuk tabel dan turus.

1. Mengenal Pecahan Sederhana
Syarat utama pecahan adalah benda dibagi menjadi bagian-bagian yang SAMA BESAR.
- Setengah (1/2): 1 benda utuh dibagi menjadi 2 bagian sama besar.
- Sepertiga (1/3): 1 benda utuh dibagi menjadi 3 bagian sama besar.
- Seperempat (1/4): 1 benda utuh dibagi menjadi 4 bagian sama besar.

2. Penyajian Data dengan Turus dan Tabel
Turus adalah garis tegak untuk menghitung banyak data (setiap 5 ditulis 4 garis tegak dan 1 garis miring/coret).
Contoh data buah kesukaan siswa:
- Apel   : ||||  (4 siswa)
- Jeruk  : ||||| (5 siswa)
- Mangga : |||   (3 siswa)

Dari tabel di atas, buah yang paling disukai adalah Jeruk (5 siswa), dan total siswa adalah 4 + 5 + 3 = 12 siswa.
TEXT,
                ],
            ],

            'kelas 3' => [
                [
                    'title' => 'Bilangan Cacah sampai 1.000',
                    'description' => 'Membaca, menulis, membandingkan, dan menentukan nilai tempat bilangan hingga ribuan.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membaca dan menulis bilangan cacah sampai 1.000.
- Menentukan nilai tempat ribuan, ratusan, puluhan, dan satuan.
- Membandingkan dan mengurutkan bilangan hingga 1.000.

1. Membaca dan Nilai Tempat Bilangan
Contoh bilangan: 748
- 7 menempati nilai ratusan (nilainya 700)
- 4 menempati nilai puluhan (nilainya 40)
- 8 menempati nilai satuan (nilainya 8)
Dibaca: tujuh ratus empat puluh delapan.

Contoh bilangan ribuan: 1.000
- 1 menempati nilai ribuan (nilainya 1.000)
Dibaca: seribu.

2. Membandingkan Bilangan
Bandingkan mulai dari nilai tempat terbesar (ratusan, lalu puluhan, lalu satuan).
Contoh: Bandingkan 652 dan 629!
- Ratusan sama-sama 6.
- Puluhan: 5 lebih besar dari 2.
Jadi, 652 > 629.
TEXT,
                ],
                [
                    'title' => 'Operasi Hitung Bilangan Cacah',
                    'description' => 'Melakukan penjumlahan, pengurangan, perkalian, dan pembagian bilangan cacah serta memahami sifat-sifat operasi hitung.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menyelesaikan penjumlahan dan pengurangan bilangan cacah hingga ratusan.
- Memahami perkalian sebagai penjumlahan berulang dan pembagian sebagai pengurangan berulang.
- Mengenal sifat pertukaran (komutatif) pada penjumlahan dan perkalian.

1. Perkalian dan Pembagian
- Perkalian adalah penjumlahan berulang:
  4 x 6 = 6 + 6 + 6 + 6 = 24.
- Pembagian adalah pengurangan berulang sampai habis (kebalikan perkalian):
  24 : 6 = 4 (karena 24 - 6 - 6 - 6 - 6 = 0, ada 4 kali pengurangan).

2. Sifat Pertukaran (Komutatif)
- Pada penjumlahan: a + b = b + a. Contoh: 12 + 8 = 8 + 12 = 20.
- Pada perkalian: a x b = b x a. Contoh: 3 x 7 = 7 x 3 = 21.

3. Contoh Soal
Ibu membeli 5 kotak kue. Setiap kotak berisi 12 kue. Berapa jumlah seluruh kue?
Penyelesaian: 5 x 12 = 60 kue.
TEXT,
                ],
                [
                    'title' => 'Pengukuran Panjang, Berat, dan Waktu',
                    'description' => 'Melakukan konversi antarsatuan baku (km, m, cm; kg, gram; jam, menit) untuk memecahkan masalah sehari-hari.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Mengonversi satuan panjang (km, m, cm), berat (kg, gram), dan waktu (jam, menit).
- Menyelesaikan soal cerita yang melibatkan konversi satuan baku.

1. Konversi Satuan Panjang
- 1 km = 1.000 m
- 1 m  = 100 cm
Contoh: 3 m + 45 cm = 300 cm + 45 cm = 345 cm.

2. Konversi Satuan Berat
- 1 kg = 1.000 gram (g)
- 1 kg = 10 ons (hg)
Contoh: 2 kg 500 gram = 2.000 g + 500 g = 2.500 gram.

3. Konversi Satuan Waktu
- 1 jam = 60 menit
- 1 menit = 60 detik
Contoh: Lama perjalanan dari rumah ke sekolah adalah 1 jam 15 menit.
1 jam 15 menit = 60 menit + 15 menit = 75 menit.
TEXT,
                ],
                [
                    'title' => 'Unsur-Unsur Bangun Datar',
                    'description' => 'Mengenal dan membedakan jenis sudut (siku-siku, lancip, tumpul) serta hubungan antargaris (sejajar dan berpotongan).',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membedakan jenis-jenis sudut: sudut siku-siku, lancip, dan tumpul.
- Memahami hubungan antargaris: garis sejajar dan garis berpotongan.

1. Jenis-Jenis Sudut
- Sudut Siku-siku: besarnya tepat 90° (membentuk pojok tegak lurus seperti pojok buku).
- Sudut Lancip: besarnya kurang dari 90° (lebih sempit dari sudut siku-siku).
- Sudut Tumpul: besarnya lebih dari 90° dan kurang dari 180° (lebih lebar dari sudut siku-siku).

2. Hubungan Antargaris
- Garis Sejajar: dua garis pada bidang datar yang tidak akan pernah bertemu/berpotongan walaupun diperpanjang terus-menerus (contoh: rel kereta api).
- Garis Berpotongan: dua garis yang bertemu di satu titik potong. Jika berpotongan membentuk sudut 90°, disebut berpotongan tegak lurus (contoh: tanda +).
TEXT,
                ],
                [
                    'title' => 'Penyajian Data dalam Tabel dan Diagram',
                    'description' => 'Mengumpulkan, mengelompokkan, dan menyajikan data hasil pengamatan ke dalam tabel maupun diagram gambar (piktogram).',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Mengumpulkan dan mengelompokkan data sederhana ke dalam tabel.
- Membaca dan membuat diagram gambar (piktogram) dengan skala tertentu.

1. Menyajikan Data dalam Tabel
Data hasil pengamatan dicatat jumlahnya secara rapi per kategori agar mudah dibandingkan.

2. Diagram Gambar (Piktogram)
Piktogram menyajikan data menggunakan gambar atau simbol sebagai wakil jumlah tertentu.
Contoh: Data peminjaman buku perpustakaan (1 simbol 📖 = 5 buku):
- Senin  : 📖 📖 📖       -> 3 x 5 = 15 buku
- Selasa : 📖 📖          -> 2 x 5 = 10 buku
- Rabu   : 📖 📖 📖 📖    -> 4 x 5 = 20 buku

Tips: Selalu perhatikan keterangan skala gambar sebelum menghitung jumlah data pada piktogram!
TEXT,
                ],
            ],

            'kelas 4' => [
                [
                    'title' => 'Bilangan Cacah sampai 10.000',
                    'description' => 'Komposisi dan dekomposisi bilangan, operasi hitung campuran, serta menentukan faktor dan kelipatan suatu bilangan.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menyusun (komposisi) dan menguraikan (dekomposisi) bilangan hingga 10.000.
- Menyelesaikan operasi hitung campuran bilangan cacah.
- Menentukan faktor dan kelipatan suatu bilangan.

1. Komposisi dan Dekomposisi Bilangan
Contoh dekomposisi 4.385:
4.385 = 4.000 + 300 + 80 + 5
(4 ribuan + 3 ratusan + 8 puluhan + 5 satuan).

2. Aturan Operasi Hitung Campuran
- Kerjakan operasi di dalam tanda kurung (...) terlebih dahulu.
- Perkalian (x) dan pembagian (:) dikerjakan lebih dulu daripada penjumlahan (+) dan pengurangan (-).
- Jika setingkat, kerjakan urut dari kiri ke kanan.
Contoh: 24 + 6 x 5 = 24 + 30 = 54.

3. Faktor dan Kelipatan
- Faktor suatu bilangan adalah bilangan yang dapat membagi habis bilangan tersebut.
  Contoh: Faktor dari 12 adalah 1, 2, 3, 4, 6, 12.
- Kelipatan adalah hasil perkalian bilangan tersebut dengan bilangan asli (1, 2, 3, ...).
  Contoh: Kelipatan 4 adalah 4, 8, 12, 16, 20, ...
TEXT,
                ],
                [
                    'title' => 'Pecahan dan Desimal',
                    'description' => 'Mengenal pecahan senilai, membandingkan pecahan, mengubah pecahan ke desimal persepuluhan dan perseratusan, serta konsep persen.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menentukan pecahan senilai dan membandingkan dua pecahan.
- Mengubah pecahan biasa ke bentuk desimal (persepuluhan dan perseratusan) serta persen.

1. Pecahan Senilai
Pecahan senilai diperoleh dengan mengalikan atau membagi pembilang dan penyebut dengan bilangan yang sama.
Contoh: 1/2 = 2/4 = 3/6 = 5/10.

2. Mengubah Pecahan ke Desimal
- Persepuluhan: 3/10 = 0,3  |  7/10 = 0,7
- Perseratusan: 25/100 = 0,25  |  8/100 = 0,08
- Jika penyebut bukan 10 atau 100, ubah dulu penyebutnya:
  1/4 = (1 x 25) / (4 x 25) = 25/100 = 0,25.

3. Konsep Persen (%)
Persen artinya perseratus (/100).
Contoh:
- 50/100 = 50%
- 3/4 = 75/100 = 75%.
TEXT,
                ],
                [
                    'title' => 'Pola Gambar dan Pola Bilangan',
                    'description' => 'Mengidentifikasi aturan pola yang membesar atau mengecil pada susunan gambar maupun barisan bilangan.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menemukan aturan pola membesar dan mengecil pada susunan gambar.
- Menentukan suku berikutnya pada pola bilangan aritmatika sederhana.

1. Pola Bilangan Membesar (Bertambah)
Contoh: 3, 7, 11, 15, ...
Aturan: selalu bertambah 4 (+4).
Bilangan berikutnya: 15 + 4 = 19, lalu 23.

2. Pola Bilangan Mengecil (Berkurang)
Contoh: 50, 44, 38, 32, ...
Aturan: selalu berkurang 6 (-6).
Bilangan berikutnya: 32 - 6 = 26, lalu 20.

3. Pola Gambar
Misalnya susunan noktah (titik):
Pola ke-1 = 2 titik, Pola ke-2 = 4 titik, Pola ke-3 = 6 titik.
Aturan: bertambah 2 titik setiap langkah. Maka pola ke-5 memiliki 10 titik.
TEXT,
                ],
                [
                    'title' => 'Pengukuran Luas dan Volume',
                    'description' => 'Menghitung luas daerah dan volume benda menggunakan satuan tidak baku (persegi/kubus satuan) serta satuan baku (cm², m², liter, ml).',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menentukan luas bidang menggunakan persegi satuan dan satuan baku (cm², m²).
- Menentukan volume menggunakan kubus satuan serta satuan baku liter (l) dan mililiter (ml).

1. Pengukuran Luas
- Dengan satuan tidak baku: hitung jumlah persegi satuan yang menutupi seluruh permukaan bidang.
- Satuan baku luas: sentimeter persegi (cm²) dan meter persegi (m²).

2. Pengukuran Volume
- Dengan satuan tidak baku: hitung jumlah kubus satuan yang menyusun bangun ruang.
- Satuan baku volume cairan: liter (l) dan mililiter (ml).
- Hubungan: 1 liter = 1.000 ml.

Contoh Soal:
Sebuah botol berisi 2 liter air. Berapa mililiter air di dalam botol tersebut?
Jawaban: 2 x 1.000 ml = 2.000 ml.
TEXT,
                ],
                [
                    'title' => 'Bangun Datar dan Diagram Batang',
                    'description' => 'Menganalisis ciri-ciri segi banyak, menghitung keliling dan luas persegi/persegi panjang, serta membaca piktogram dan diagram batang.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membedakan segi banyak beraturan dan tidak beraturan.
- Menghitung keliling dan luas persegi serta persegi panjang.
- Membaca dan menafsirkan diagram batang.

1. Segi Banyak (Poligon)
- Segi banyak beraturan: semua sisi sama panjang dan semua sudut sama besar (contoh: segitiga sama sisi, persegi, segi lima beraturan).
- Segi banyak tidak beraturan: sisi atau sudutnya tidak sama besar (contoh: persegi panjang, trapesium).

2. Keliling dan Luas Persegi & Persegi Panjang
- Persegi (sisi = s):
  Keliling = 4 x s
  Luas = s x s
- Persegi Panjang (panjang = p, lebar = l):
  Keliling = 2 x (p + l)
  Luas = p x l
Contoh: Persegi panjang berukuran p = 8 cm dan l = 5 cm memiliki Keliling = 2 x (8 + 5) = 26 cm, dan Luas = 8 x 5 = 40 cm².

3. Diagram Batang
Diagram batang menampilkan data dengan batang persegi panjang yang tingginya sesuai frekuensi/nilai data pada sumbu tegak.
TEXT,
                ],
            ],

            'kelas 5' => [
                [
                    'title' => 'Bilangan Cacah sampai 100.000 (dan 1.000.000)',
                    'description' => 'Membaca, menulis, menguraikan nilai tempat, serta menyelesaikan operasi hitung bilangan cacah besar.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membaca, menulis, dan menguraikan nilai tempat bilangan sampai ratusan ribu hingga sejuta.
- Membandingkan, mengurutkan, dan menghitung operasi bilangan cacah besar.

1. Nilai Tempat Bilangan Besar
Contoh: 475.820
- 4 = ratus ribuan (400.000)
- 7 = puluh ribuan (70.000)
- 5 = ribuan (5.000)
- 8 = ratusan (800)
- 2 = puluhan (20)
- 0 = satuan (0)
Dibaca: empat ratus tujuh puluh lima ribu delapan ratus dua puluh.

Bilangan 1.000.000 dibaca satu juta (1 jutaan).

2. Operasi Hitung Bilangan Besar
Contoh Soal Cerita:
Harga sebuah tas adalah Rp125.000 dan sepasang sepatu Rp240.000. Jika Rina membayar dengan uang Rp400.000, berapa uang kembaliannya?
Penyelesaian:
Total belanja = 125.000 + 240.000 = 365.000.
Kembalian = 400.000 - 365.000 = Rp35.000.
TEXT,
                ],
                [
                    'title' => 'KPK dan FPB',
                    'description' => 'Menentukan bilangan prima, faktorisasi prima, serta menyelesaikan soal cerita yang berkaitan dengan Kelipatan Persekutuan Terkecil dan Faktor Persekutuan Terbesar.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Mengenal bilangan prima dan menyusun faktorisasi prima dengan pohon faktor.
- Menentukan KPK dan FPB dari dua atau tiga bilangan.
- Menyelesaikan soal cerita yang berkaitan dengan KPK dan FPB.

1. Bilangan Prima dan Faktorisasi Prima
Bilangan prima adalah bilangan yang hanya memiliki dua faktor (1 dan dirinya sendiri): 2, 3, 5, 7, 11, 13, 17, 19, ...
Contoh faktorisasi prima:
- 12 = 2² x 3
- 18 = 2 x 3²

2. Menentukan KPK dan FPB
- KPK (Kelipatan Persekutuan Terkecil): kalikan semua faktor prima, pilih pangkat terbesar jika ada yang sama.
  KPK dari 12 dan 18 = 2² x 3² = 4 x 9 = 36.
- FPB (Faktor Persekutuan Terbesar): kalikan hanya faktor prima yang sama, pilih pangkat terkecil.
  FPB dari 12 dan 18 = 2 x 3 = 6.

3. Tips Soal Cerita
- Soal tentang jadwal bertemu bersama / berulang (setiap X hari, setiap Y menit) -> gunakan KPK.
- Soal tentang membagi benda sama banyak ke dalam beberapa wadah/paket -> gunakan FPB.
TEXT,
                ],
                [
                    'title' => 'Operasi Hitung Pecahan',
                    'description' => 'Mengurutkan berbagai bentuk pecahan serta melakukan penjumlahan dan pengurangan pecahan biasa maupun campuran berpenyebut berbeda.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Membandingkan dan mengurutkan berbagai bentuk pecahan (biasa, campuran, desimal, persen).
- Menjumlahkan dan mengurangkan pecahan biasa dan campuran berpenyebut berbeda.

1. Mengurutkan Berbagai Bentuk Pecahan
Ubah semua pecahan ke satu bentuk yang sama (misalnya desimal atau persen) agar mudah diurutkan.
Contoh: Urutkan 0,6 ; 1/2 ; 75% dari terkecil.
- 0,6 = 0,60
- 1/2 = 0,50
- 75% = 0,75
Urutan dari terkecil: 1/2, 0,6, 75%.

2. Penjumlahan & Pengurangan Penyebut Berbeda
Samakan penyebutnya menggunakan KPK dari kedua penyebut.
Contoh:
2/3 + 1/4 = (KPK 3 dan 4 adalah 12)
= 8/12 + 3/12 = 11/12.

Contoh Pecahan Campuran:
2 1/2 - 1 1/3 = (2 - 1) + (3/6 - 2/6) = 1 1/6.
TEXT,
                ],
                [
                    'title' => 'Keliling dan Luas Daerah Bangun Datar',
                    'description' => 'Menghitung keliling dan luas segitiga, segi empat (jajar genjang, trapesium, belah ketupat, layang-layang), serta bangun gabungan.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menghitung keliling berbagai bangun datar dengan menjumlahkan seluruh sisi luarnya.
- Menghitung luas segitiga, jajar genjang, trapesium, belah ketupat, layang-layang, serta bangun gabungan.

Rumus Luas Bangun Datar:
1. Segitiga: L = 1/2 x alas x tinggi
2. Jajar Genjang: L = alas x tinggi
3. Trapesium: L = 1/2 x (sisi sejajar a + sisi sejajar b) x tinggi
4. Belah Ketupat & Layang-layang: L = 1/2 x diagonal 1 x diagonal 2

Contoh Soal:
Sebuah segitiga memiliki alas 10 cm dan tinggi 6 cm. Berapa luasnya?
L = 1/2 x 10 x 6 = 30 cm².

Bangun Gabungan:
Pisahkan bangun gabungan menjadi beberapa bangun sederhana (misal persegi panjang + segitiga), hitung luas masing-masing, lalu jumlahkan!
TEXT,
                ],
                [
                    'title' => 'Sudut dan Pengolahan Data',
                    'description' => 'Mengukur dan menggambar besar sudut menggunakan busur derajat, membandingkan ciri bangun datar, serta menyajikan data dalam tabel frekuensi dan diagram.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Mengukur dan menggambar besar sudut menggunakan busur derajat.
- Mengetahui jumlah sudut dalam segitiga (180°) dan segi empat (360°).
- Menyajikan data dalam bentuk tabel frekuensi dan diagram.

1. Mengukur Sudut dengan Busur Derajat
- Letakkan titik pusat busur tepat pada titik sudut.
- Sejajarkan garis dasar busur (angka 0°) dengan salah satu kaki sudut.
- Baca angka derajat yang ditunjuk oleh kaki sudut lainnya.

2. Sifat Sudut pada Bangun Datar
- Jumlah ketiga sudut pada segitiga selalu 180°.
- Jumlah keempat sudut pada segi empat selalu 360°.

3. Pengolahan Data
Tabel frekuensi mencatat berapa kali setiap nilai muncul. Dari tabel frekuensi, data dapat disajikan ke dalam diagram batang atau diagram garis untuk melihat tren dan perbandingan dengan jelas.
TEXT,
                ],
            ],

            'kelas 6' => [
                [
                    'title' => 'Pecahan dan Desimal',
                    'description' => 'Melakukan perkalian dan pembagian pecahan dengan bilangan asli maupun sesama pecahan, serta mengubah dan membandingkan bilangan desimal.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menghitung perkalian pecahan dengan bilangan asli dan sesama pecahan.
- Menghitung pembagian pecahan dengan bilangan asli dan sesama pecahan.
- Mengubah pecahan ke desimal dan membandingkan bilangan desimal.

1. Perkalian Pecahan
Kalikan pembilang dengan pembilang, dan penyebut dengan penyebut.
- Dengan bilangan asli: 4 x 2/5 = (4 x 2)/5 = 8/5 = 1 3/5.
- Sesama pecahan: 3/4 x 2/5 = 6/20 = 3/10.

2. Pembagian Pecahan
Ubah pembagian menjadi perkalian dengan membalik pecahan pembaginya (kebalikan).
- 3/4 : 1/2 = 3/4 x 2/1 = 6/4 = 1 1/2.
- 3/5 : 2 = 3/5 x 1/2 = 3/10.

3. Membandingkan Bilangan Desimal
Bandingkan mulai dari angka di depan koma, lalu angka persepuluhan, perseratusan, dan seterusnya.
Contoh: 0,45 > 0,408 (karena pada tempat perseratusan, 5 > 0).
TEXT,
                ],
                [
                    'title' => 'Rasio',
                    'description' => 'Memahami konsep perbandingan, menentukan rasio bagian terhadap bagian maupun keseluruhan, serta menghitung laju perubahan satuan.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Memahami rasio sebagai perbandingan dua besaran yang sejenis.
- Menyatakan rasio bagian terhadap bagian dan bagian terhadap keseluruhan.
- Menghitung rasio satuan (laju perubahan satuan).

1. Konsep Rasio
Rasio antara A dan B ditulis A : B dan disederhanakan dengan membagi FPB-nya.
Contoh: Di kelas ada 12 siswa laki-laki dan 18 siswa perempuan (total 30 siswa).
- Rasio laki-laki terhadap perempuan = 12 : 18 = 2 : 3.
- Rasio laki-laki terhadap seluruh siswa = 12 : 30 = 2 : 5.

2. Rasio Satuan (Laju Perubahan)
Rasio satuan membandingkan suatu besaran per 1 satuan besaran lainnya.
Contoh:
Jika 4 kg apel harganya Rp60.000, maka harga satuan (per 1 kg) adalah:
Rp60.000 : 4 = Rp15.000/kg.
Jika membeli 7 kg apel, harganya = 7 x Rp15.000 = Rp105.000.
TEXT,
                ],
                [
                    'title' => 'Kubus, Balok, dan Sistem Berpetak',
                    'description' => 'Mengonstruksi gabungan kubus dan balok, memvisualisasikan tampilan benda dari berbagai arah, serta menentukan titik lokasi pada bidang berpetak.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menghitung volume dan menyusun gabungan bangun ruang kubus dan balok.
- Memvisualisasikan tampilan susunan kubus dari depan, samping, dan atas.
- Menentukan serta membaca posisi titik pada bidang berpetak (koordinat sederhana).

1. Volume Kubus dan Balok
- Kubus (rusuk = r): Volume = r x r x r.
- Balok (p, l, t): Volume = p x l x t.
Untuk gabungan kubus dan balok, hitung volume tiap bagian lalu jumlahkan.

2. Visualisasi Tampak Depan, Samping, dan Atas
Susunan beberapa kubus satuan akan terlihat berbeda jika diamati dari arah depan, samping kanan/kiri, maupun dari atas. Latih bayangan ruang dengan menghitung tinggi tumpukan di tiap kolom.

3. Sistem Berpetak (Koordinat)
Posisi titik ditulis dalam pasangan (kolom/sumbu X, baris/sumbu Y).
- Sumbu mendatar (X) dibaca lebih dulu, lalu sumbu tegak (Y).
Contoh: Titik A(4, 2) berada pada langkah ke-4 mendatar dan langkah ke-2 ke atas.
TEXT,
                ],
                [
                    'title' => 'Peluang',
                    'description' => 'Memahami skala peluang suatu kejadian (tidak mungkin, kurang mungkin, mungkin, sangat mungkin, hingga pasti terjadi) dalam percobaan sederhana.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Memahami pengertian peluang pada percobaan sederhana (dadu, koin, pengambilan bola).
- Menentukan posisi suatu kejadian pada skala peluang.

1. Skala Peluang Kejadian
Peluang menunjukkan seberapa besar kemungkinan suatu peristiwa terjadi:
1. Tidak Mungkin (Mustahil): tidak akan pernah terjadi (contoh: muncul angka 8 saat melempar dadu bersisi 1-6).
2. Kurang Mungkin: kemungkinannya kecil (contoh: mengambil 1 bola merah dari kantong berisi 1 bola merah dan 9 bola biru).
3. Mungkin / Sama Besar: peluang terjadi dan tidak terjadi seimbang (contoh: muncul gambar atau angka pada pelemparan koin).
4. Sangat Mungkin: kemungkinannya besar (contoh: mengambil bola biru dari kantong berisi 9 bola biru dan 1 bola merah).
5. Pasti Terjadi: selalu terjadi (contoh: matahari terbit dari timur).
TEXT,
                ],
                [
                    'title' => 'Operasi Hitung Campuran dan Analisis Data',
                    'description' => 'Penguatan operasi hitung campuran berbagai bentuk bilangan dan interpretasi data statistik sederhana sebagai evaluasi akhir jenjang SD.',
                    'content' => <<<'TEXT'
Tujuan Pembelajaran:
- Menyelesaikan operasi hitung campuran yang melibatkan bilangan bulat, pecahan, dan desimal.
- Menghitung dan menafsirkan ukuran pemusatan data sederhana (rata-rata/mean, median, dan modus).

1. Operasi Hitung Campuran Berbagai Bentuk Bilangan
Samakan bentuk bilangan (misalnya semua ke desimal atau semua ke pecahan biasa) dan ikuti urutan operasi: kurung -> kali/bagi -> tambah/kurang.
Contoh:
0,5 + 1/4 x 2 = 0,5 + 0,25 x 2 = 0,5 + 0,5 = 1.

2. Analisis Data Statistik Sederhana
- Modus: data yang paling sering muncul (frekuensi terbanyak).
- Median: nilai tengah setelah data diurutkan dari yang terkecil hingga terbesar.
- Mean (Rata-rata): jumlah seluruh nilai data dibagi banyaknya data.

Contoh Soal:
Nilai ulangan Matematika Budi adalah 70, 80, 90, 80, 80.
- Modus = 80 (muncul 3 kali).
- Data urut: 70, 80, 80, 80, 90 -> Median = 80.
- Mean = (70 + 80 + 90 + 80 + 80) : 5 = 400 : 5 = 80.
TEXT,
                ],
            ],
        ];

        $seededCount = 0;

        foreach ($lessonsByLevel as $level => $lessons) {
            $classes = Classes::where('level', $level)->get();

            if ($classes->isEmpty()) {
                $this->command?->warn("Tidak ada kelas untuk level '{$level}'. Lewati.");
                continue;
            }

            foreach ($lessons as $index => $lessonData) {
                $thumbnailPath = $this->ensureThumbnail($level, $index + 1, $lessonData['title']);

                foreach ($classes as $class) {
                    Lesson::updateOrCreate(
                        [
                            'class_id' => $class->id,
                            'title' => $lessonData['title'],
                        ],
                        [
                            'description' => $lessonData['description'],
                            'content' => $lessonData['content'],
                            'thumbnail' => $thumbnailPath,
                        ]
                    );
                    $seededCount++;
                }
            }
        }

        $this->command?->info("Berhasil melakukan seeding {$seededCount} materi pembelajaran.");
    }

    /**
     * Generate thumbnail JPG untuk materi jika belum tersedia dan kembalikan path relatif storage.
     */
    private function ensureThumbnail(string $level, int $number, string $title): string
    {
        $slugLevel = str_replace(' ', '', $level);
        $filename = "lesson_{$slugLevel}_{$number}.jpg";
        $relativeDiskPath = "thumbnails/{$filename}";
        $fullPath = Storage::disk('public')->path($relativeDiskPath);

        if (file_exists($fullPath) || !extension_loaded('gd')) {
            return "storage/{$relativeDiskPath}";
        }

        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $width = 800;
        $height = 450;
        $img = imagecreatetruecolor($width, $height);

        $palettes = [
            'kelas 1' => [[37, 99, 235], [59, 130, 246], [219, 234, 254]],
            'kelas 2' => [[5, 150, 105], [16, 185, 129], [209, 250, 229]],
            'kelas 3' => [[217, 119, 6], [245, 158, 11], [254, 243, 199]],
            'kelas 4' => [[124, 58, 237], [139, 92, 246], [237, 233, 254]],
            'kelas 5' => [[219, 39, 119], [236, 72, 153], [252, 231, 243]],
            'kelas 6' => [[13, 148, 136], [20, 184, 166], [204, 251, 241]],
        ];

        [$bgRgb, $accentRgb, $softRgb] = $palettes[$level] ?? [[37, 99, 235], [59, 130, 246], [219, 234, 254]];

        $bgColor = imagecolorallocate($img, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        $accentColor = imagecolorallocate($img, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $softColor = imagecolorallocate($img, $softRgb[0], $softRgb[1], $softRgb[2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $darkText = imagecolorallocate($img, 15, 23, 42);

        imagefilledrectangle($img, 0, 0, $width, $height, $bgColor);

        // Dekorasi geometris
        imagefilledellipse($img, 720, 90, 280, 280, $accentColor);
        imagefilledellipse($img, 690, 390, 200, 200, $accentColor);
        imagefilledellipse($img, 80, 420, 160, 160, $accentColor);

        $fontBold = $this->findFont([
            'C:\\Windows\\Fonts\\segoeuib.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
        ]);
        $fontRegular = $this->findFont([
            'C:\\Windows\\Fonts\\segoeui.ttf',
            'C:\\Windows\\Fonts\\arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        ]);

        $badgeText = 'MATEMATIKA  |  ' . strtoupper($level) . "  |  MATERI {$number}";
        imagefilledrectangle($img, 56, 56, 460, 98, $softColor);

        if ($fontBold) {
            imagettftext($img, 13, 0, 74, 83, $darkText, $fontBold, $badgeText);

            $wrapped = wordwrap($title, 26, "\n", true);
            $lines = explode("\n", $wrapped);
            $y = 175;
            foreach (array_slice($lines, 0, 4) as $line) {
                imagettftext($img, 28, 0, 56, $y, $white, $fontBold, $line);
                $y += 48;
            }

            if ($fontRegular) {
                imagettftext($img, 14, 0, 56, 395, $softColor, $fontRegular, 'Sinaumatika LMS - Bahan Ajar Matematika SD');
            }
        } else {
            imagestring($img, 4, 70, 70, $badgeText, $darkText);
            $wrapped = wordwrap($title, 42, "\n", true);
            $y = 160;
            foreach (array_slice(explode("\n", $wrapped), 0, 5) as $line) {
                imagestring($img, 5, 56, $y, $line, $white);
                $y += 28;
            }
        }

        imagejpeg($img, $fullPath, 90);
        imagedestroy($img);

        return "storage/{$relativeDiskPath}";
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

