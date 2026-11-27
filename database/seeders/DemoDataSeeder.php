<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\QuizSubmission;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // ── 1. Kelas (9 Rombongan Belajar) ───────────────────────────────────
        $classList = ['7A', '7B', '7C', '8A', '8B', '8C', '9A', '9B', '9C'];
        $classes = [];
        foreach ($classList as $name) {
            $classes[$name] = SchoolClass::firstOrCreate(
                ['class_name' => $name, 'academic_year' => '2026/2027'],
            );
        }

        // ── 2. Mata Pelajaran (10 Mapel Kurikulum Merdeka SMP) ───────────────
        $subjectList = [
            ['MTK',  'Matematika'],
            ['BIND', 'Bahasa Indonesia'],
            ['BING', 'Bahasa Inggris'],
            ['IPA',  'Ilmu Pengetahuan Alam'],
            ['IPS',  'Ilmu Pengetahuan Sosial'],
            ['PAI',  'Pendidikan Agama Islam'],
            ['PJOK', 'Pendidikan Jasmani & Kesehatan'],
            ['INFO', 'Informatika'],
            ['PPKN', 'Pendidikan Pancasila & Kewarganegaraan'],
            ['SBD',  'Seni Budaya & Keterampilan'],
        ];
        $subjects = [];
        foreach ($subjectList as [$code, $subjectName]) {
            $subjects[$code] = Subject::firstOrCreate(
                ['subject_code' => $code],
                ['subject_name' => $subjectName],
            );
        }

        // ── 3. Guru Pengajar (10 Guru) ───────────────────────────────────────
        $teacherList = [
            ['guru@school.test',       'Budi Santoso, S.Pd',       'MTK'],
            ['guru.ipa@school.test',   'Dra. Siti Rahayu, M.Pd',    'IPA'],
            ['guru.bing@school.test',  'Ahmad Fauzi, S.Pd',         'BING'],
            ['guru.ips@school.test',   'Dewi Lestari, S.Pd',        'IPS'],
            ['guru.bind@school.test',  'Drs. Rudi Hartono, M.Pd',   'BIND'],
            ['guru.info@school.test',  'Hendra Wijaya, S.Kom',      'INFO'],
            ['guru.pai@school.test',   'Ust. Nurul Hidayah, S.Pd.I', 'PAI'],
            ['guru.pjok@school.test',  'Bambang Pamungkas, S.Pd',   'PJOK'],
            ['guru.ppkn@school.test',  'Eko Prasetyo, M.Pd',        'PPKN'],
            ['guru.sbd@school.test',   'Ratna Sari, S.Sn',          'SBD'],
        ];
        $teachers = [];
        foreach ($teacherList as [$email, $name, $code]) {
            $teachers[$email] = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => $password, 'role' => 'guru'],
            );
        }

        // ── 4. Siswa (12 Siswa per Kelas = 108+ Siswa Total) ─────────────────
        $studentPool = [
            'Andi Pratama', 'Bella Safitri', 'Cahyo Wibowo', 'Dina Marlina', 'Eko Susanto',
            'Fira Aulia', 'Gilang Ramadhan', 'Hana Pertiwi', 'Irfan Maulana', 'Juwita Sari',
            'Kurnia Sandi', 'Lestari Putri', 'Muhammad Rizky', 'Nadia Syahrini', 'Oki Setiawan',
            'Putri Anggraini', 'Qori Fadilah', 'Rian Hidayat', 'Salsabila Putri', 'Taufik Ismail',
        ];

        $students = [];
        foreach ($classes as $className => $class) {
            $students[$className] = [];
            // Ambil 10 siswa per kelas
            for ($i = 0; $i < 10; $i++) {
                $baseName = $studentPool[($i + strlen($className)) % count($studentPool)];
                $name = $baseName.' '.$className;
                $email = strtolower(str_replace(' ', '.', $baseName)).'.'.strtolower($className).'@school.test';
                $students[$className][] = User::firstOrCreate(
                    ['email' => $email],
                    ['name' => $name, 'password' => $password, 'role' => 'siswa', 'class_id' => $class->id],
                );
            }
        }

        // Siswa Khusus: Jonathan di Kelas 7B
        $jonathan = User::firstOrCreate(
            ['email' => 'JonatanHitam@gmail.com'],
            ['name' => 'Jonathan', 'password' => $password, 'role' => 'siswa', 'class_id' => $classes['7B']->id],
        );
        $jonathan->update(['class_id' => $classes['7B']->id]);
        $students['7B'][] = $jonathan;

        // Siswa Khusus: Siswa Demo di Kelas 7A
        $demoStudent = User::firstOrCreate(
            ['email' => 'siswa@school.test'],
            ['name' => 'Siswa Demo', 'password' => $password, 'role' => 'siswa', 'class_id' => $classes['7A']->id],
        );
        $demoStudent->update(['class_id' => $classes['7A']->id]);
        $students['7A'][] = $demoStudent;

        // ── 5. Jadwal Pelajaran Komprehensif (Senin - Jumat) ─────────────────
        $matrix = [
            // Kelas 7B (Kelas Jonathan - Lengkap Senin s.d. Jumat!)
            ['7B', 'MTK',  'guru@school.test',      'Senin',  '07:00', '08:30'],
            ['7B', 'BIND', 'guru.bind@school.test', 'Senin',  '08:30', '10:00'],
            ['7B', 'IPA',  'guru.ipa@school.test',  'Selasa', '07:00', '08:30'],
            ['7B', 'BING', 'guru.bing@school.test', 'Selasa', '08:30', '10:00'],
            ['7B', 'IPS',  'guru.ips@school.test',  'Rabu',   '07:00', '08:30'],
            ['7B', 'INFO', 'guru.info@school.test', 'Rabu',   '08:30', '10:00'],
            ['7B', 'PAI',  'guru.pai@school.test',  'Kamis',  '07:00', '08:30'],
            ['7B', 'PJOK', 'guru.pjok@school.test', 'Kamis',  '08:30', '10:00'],
            ['7B', 'SBD',  'guru.sbd@school.test',  'Jumat',  '07:00', '08:30'],
            ['7B', 'PPKN', 'guru.ppkn@school.test', 'Jumat',  '08:30', '10:00'],

            // Kelas 7A (Kelas Siswa Demo - Lengkap Senin s.d. Jumat!)
            ['7A', 'BIND', 'guru.bind@school.test', 'Senin',  '07:00', '08:30'],
            ['7A', 'MTK',  'guru@school.test',      'Senin',  '08:30', '10:00'],
            ['7A', 'BING', 'guru.bing@school.test', 'Selasa', '07:00', '08:30'],
            ['7A', 'IPA',  'guru.ipa@school.test',  'Selasa', '08:30', '10:00'],
            ['7A', 'INFO', 'guru.info@school.test', 'Rabu',   '07:00', '08:30'],
            ['7A', 'IPS',  'guru.ips@school.test',  'Rabu',   '08:30', '10:00'],
            ['7A', 'PJOK', 'guru.pjok@school.test', 'Kamis',  '07:00', '08:30'],
            ['7A', 'PAI',  'guru.pai@school.test',  'Kamis',  '08:30', '10:00'],
            ['7A', 'PPKN', 'guru.ppkn@school.test', 'Jumat',  '07:00', '08:30'],
            ['7A', 'SBD',  'guru.sbd@school.test',  'Jumat',  '08:30', '10:00'],

            // Kelas 8A (Diampu juga oleh guru@school.test dan guru lainnya)
            ['8A', 'MTK',  'guru@school.test',      'Selasa', '07:00', '08:30'],
            ['8A', 'IPA',  'guru.ipa@school.test',  'Rabu',   '07:00', '08:30'],
            ['8A', 'IPS',  'guru.ips@school.test',  'Kamis',  '07:00', '08:30'],
            ['8A', 'BIND', 'guru.bind@school.test', 'Jumat',  '07:00', '08:30'],

            // Kelas 8B & 9A
            ['8B', 'MTK',  'guru@school.test',      'Jumat',  '08:30', '10:00'],
            ['9A', 'MTK',  'guru@school.test',      'Rabu',   '07:00', '08:30'],
            ['9A', 'IPA',  'guru.ipa@school.test',  'Kamis',  '08:30', '10:00'],
            ['9A', 'BING', 'guru.bing@school.test', 'Jumat',  '08:30', '10:00'],
        ];

        foreach ($matrix as [$className, $subjectCode, $teacherEmail, $day, $start, $end]) {
            $schedule = Schedule::firstOrCreate([
                'class_id' => $classes[$className]->id,
                'subject_id' => $subjects[$subjectCode]->id,
                'teacher_id' => $teachers[$teacherEmail]->id,
                'day' => $day,
            ], ['start_time' => $start, 'end_time' => $end]);

            $this->seedScheduleContent(
                $schedule,
                $students[$className],
                $subjects[$subjectCode]->subject_name,
                $className,
            );
        }
    }

    /** @param User[] $classStudents */
    private function seedScheduleContent(Schedule $schedule, array $classStudents, string $subjectName, string $className): void
    {
        // ── Materi Pembelajaran (2 Berkas) ──
        Material::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "Modul Ajar {$subjectName} Bab 1"],
            [
                'description' => "Ringkasan konsep dasar dan pedoman belajar {$subjectName} untuk kelas {$className}.",
                'file_path' => 'materials/demo-placeholder.pdf',
            ],
        );

        Material::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "Materi Video & Latihan {$subjectName}"],
            [
                'description' => "Video penjelasan materi interaktif dan panduan pengerjaan studi kasus {$subjectName}.",
                'file_path' => 'materials/demo-video.mp4',
            ],
        );

        // ── Tugas Lampau (Sudah Dinilai) ──
        $pastAssignment = Assignment::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "Tugas Mandiri {$subjectName} Bab 1"],
            [
                'instruction' => 'Pelajari modul bab 1 dan jawab pertanyaan pemantik pada lembar kerja secara teliti.',
                'deadline_date' => now()->subDays(6)->setHour(17)->setMinute(0),
            ],
        );

        // ── Tugas Aktif Mendatang ──
        Assignment::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "Proyek Analisis {$subjectName} Terapan"],
            [
                'instruction' => "Susun laporan observasi mandiri mengenai penerapan {$subjectName} dalam kehidupan nyata. Unggah dalam format PDF.",
                'deadline_date' => now()->addDays(5)->setHour(23)->setMinute(59),
            ],
        );

        // ── Kuis Lampau (Sudah Dikerjakan) ──
        $pastQuiz = Quiz::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "Kuis Harian {$subjectName} Bab 1"],
            [
                'type' => 'kuis',
                'description' => "Kuis pemahaman konsep bab pertama {$subjectName}.",
                'deadline_date' => now()->subDays(4)->setHour(18)->setMinute(0),
                'duration_minutes' => 30,
            ],
        );
        $this->seedQuestionsIfEmpty($pastQuiz, $subjectName);

        // ── Kuis Aktif Mendatang ──
        $activeQuiz = Quiz::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "Kuis Harian {$subjectName} Bab 2"],
            [
                'type' => 'kuis',
                'description' => "Evaluasi bab kedua mata pelajaran {$subjectName}.",
                'deadline_date' => now()->addDays(4)->setHour(20)->setMinute(0),
                'duration_minutes' => 30,
            ],
        );
        $this->seedQuestionsIfEmpty($activeQuiz, $subjectName);

        // ── UTS Aktif Terjadwal (Batas Waktu oleh Guru) ──
        $uts = Quiz::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "UTS {$subjectName} Semester Ganjil"],
            [
                'type' => 'uts',
                'description' => "Ujian Tengah Semester (UTS) resmi mata pelajaran {$subjectName}. Durasi 90 menit dengan sistem timer otomatis.",
                'deadline_date' => now()->addDays(3)->setHour(14)->setMinute(0),
                'duration_minutes' => 90,
            ],
        );
        $this->seedQuestionsIfEmpty($uts, $subjectName);

        // ── UAS Terjadwal ──
        $uas = Quiz::firstOrCreate(
            ['schedule_id' => $schedule->id, 'title' => "UAS {$subjectName} Akhir Semester"],
            [
                'type' => 'uas',
                'description' => "Ujian Akhir Semester (UAS) mata pelajaran {$subjectName}. Nilai akhir penentu pencapaian kompetensi raport.",
                'deadline_date' => now()->addDays(14)->setHour(12)->setMinute(0),
                'duration_minutes' => 90,
            ],
        );
        $this->seedQuestionsIfEmpty($uas, $subjectName);

        // ── Presensi & Submissions untuk Siswa di Kelas Ini ──
        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'izin', 'sakit'];

        foreach ($classStudents as $index => $student) {
            // Presensi 5 pertemuan masa lalu
            foreach ([2, 5, 9, 12, 16] as $pIndex => $daysAgo) {
                $status = ($index % 8 === 7) ? 'izin' : (($index % 9 === 8) ? 'sakit' : 'hadir');
                Attendance::firstOrCreate(
                    [
                        'schedule_id' => $schedule->id,
                        'student_id' => $student->id,
                        'date' => now()->subDays($daysAgo)->toDateString(),
                    ],
                    ['status' => $status],
                );
            }

            // Pengumpulan Tugas Lampau (sebagian besar sudah dinilai 75 - 95)
            $grade = 75 + (($index * 7) % 25);
            Submission::firstOrCreate(
                ['assignment_id' => $pastAssignment->id, 'student_id' => $student->id],
                [
                    'file_path' => 'submissions/demo-placeholder.pdf',
                    'submitted_at' => now()->subDays(7),
                    'grade' => $grade,
                ],
            );

            // Pengumpulan Kuis Lampau (skor 80 - 100)
            $score = 80 + (($index * 5) % 20);
            QuizSubmission::firstOrCreate(
                ['quiz_id' => $pastQuiz->id, 'student_id' => $student->id],
                [
                    'submitted_at' => now()->subDays(4),
                    'score' => $score,
                    'answers' => [],
                ],
            );
        }
    }

    private function seedQuestionsIfEmpty(Quiz $quiz, string $subjectName): void
    {
        if ($quiz->questions()->exists()) {
            return;
        }

        $questionsData = [
            [
                "Apa tujuan utama mempelajari konsep dasar dalam {$subjectName}?",
                ['Memahami prinsip dan cara berpikir logis sistematis', 'Sekadar menghafal rumus demi nilai ujian', 'Hanya memenuhi syarat presensi kehadiran', 'Tidak memiliki tujuan terapan'],
                0,
            ],
            [
                "Bagaimana penerapan materi {$subjectName} dalam kehidupan bermasyarakat?",
                ['Tidak memiliki hubungan dengan kegiatan harian', 'Menjadi solusi dalam pemecahan masalah nyata dan teknologi', 'Hanya berlaku saat berada di dalam laboratorium', 'Bersifat teoretis tanpa implementasi'],
                1,
            ],
            [
                "Sikap ilmiah apa yang paling dibutuhkan dalam mengeksplorasi ilmu {$subjectName}?",
                ['Meniru jawaban teman secara instan', 'Bersikap pasif dan menunggu instruksi tanpa inisiatif', 'Berpikir kritis, jujur, teliti, dan terbuka terhadap fakta baru', 'Menghindari diskusi kelompok'],
                2,
            ],
            [
                "Manakah langkah yang paling tepat sebelum memulai pengerjaan evaluasi {$subjectName}?",
                ['Membaca petunjuk soal dan alokasi waktu dengan cermat', 'Langsung memilih jawaban secara acak', 'Membuka tab lain di luar pengawasan sistem', 'Mengabaikan instruksi yang diberikan guru'],
                0,
            ],
        ];

        foreach ($questionsData as $order => [$text, $options, $correct]) {
            $question = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => $text,
                'order' => $order + 1,
            ]);

            foreach ($options as $i => $optText) {
                QuizOption::create([
                    'quiz_question_id' => $question->id,
                    'option_text' => $optText,
                    'is_correct' => $i === $correct,
                    'order' => $i + 1,
                ]);
            }
        }
    }
}
