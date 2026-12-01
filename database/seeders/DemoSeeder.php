<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/** Fictional data for a disposable local SQLite database only. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing']) || DB::getDriverName() !== 'sqlite') {
            throw new \RuntimeException('DemoSeeder requires a local or testing SQLite database.');
        }

        DB::transaction(function () {
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            foreach (['admin', 'guru', 'siswa', 'orangtua'] as $role) {
                Role::findOrCreate($role, 'web');
            }
            $record = function (string $table, array $key, array $values = []): int {
                DB::table($table)->updateOrInsert($key, array_merge($values, ['updated_at' => now(), 'created_at' => now()]));
                return DB::table($table)->where($key)->value('id');
            };
            $user = function (string $name, string $email, string $role): User {
                $user = User::firstOrCreate(['email' => $email], [
                    'name' => $name, 'password' => Hash::make('local-demo-only'),
                ]);
                DB::table('users')->where('id', $user->id)->update(['email_verified_at' => now()]);
                $user->assignRole($role);
                return $user;
            };
            $user('Admin EduTrack', 'admin@edutrack.example.test', 'admin');
            $teacherUser = $user('Nadia Puspa', 'nadia@edutrack.example.test', 'guru');
            $teacher = $record('teachers', ['user_id' => $teacherUser->id], ['no_wa' => '08000000001']);
            $year = (int) now()->year;
            $start = now()->month < 7 ? $year - 1 : $year;
            $academic = $record('tahun_ajarans', ['name' => "$start/".($start + 1)], ['mulai' => "$start-07-01", 'selesai' => ($start + 1).'-06-30', 'aktif' => true]);
            $statuses = [];
            foreach (['Hadir', 'Belum Hadir', 'Izin', 'Terlambat'] as $status) {
                $statuses[$status] = $record('pertemuan_statuses', ['name' => $status]);
            }
            $names = ['Alya Putri', 'Bima Pratama', 'Citra Lestari', 'Damar Saputra', 'Elina Rahma', 'Fajar Aditya', 'Gita Maharani', 'Hana Safira', 'Indra Kurnia', 'Jihan Maulida', 'Kirana Dewi', 'Lutfi Ramadhan', 'Mira Aulia', 'Nanda Prasetyo', 'Olivia Sari', 'Putra Wicaksono', 'Qila Ananda', 'Rafi Hidayat', 'Salsa Nabila', 'Tegar Pramudya', 'Umar Akbar', 'Vina Larasati', 'Wulan Anggraini', 'Zidan Arif'];
            $studentUsers = [];
            foreach (['Cakrawala', 'Mentari'] as $group => $branchName) {
                $branch = $record('cabangs', ['nama' => $branchName]);
                $grade = $record('grades', ['name' => $group ? 'XI' : 'X']);
                $room = $record('class_rooms', ['name' => 'Kelas '.$branchName, 'tahun_ajaran_id' => $academic], ['full_name' => 'Kelas '.$branchName.' '.($group ? 'XI' : 'X'), 'jumlah_siswa' => 12, 'limit_siswa' => 20, 'cabang_id' => $branch, 'grade_id' => $grade]);
                $students = [];
                for ($i = 0; $i < 12; $i++) {
                    $number = $group * 12 + $i;
                    $studentUser = $user($names[$number], sprintf('siswa%02d@edutrack.example.test', $number + 1), 'siswa');
                    $studentUsers[] = $studentUser;
                    $student = $record('students', ['user_id' => $studentUser->id], ['cabang_id' => $branch, 'asal_sekolah' => 'SMA Cendekia Nusantara']);
                    $record('class_room_students', ['class_room_id' => $room, 'student_id' => $student], ['grade_id' => $grade, 'tahun_ajaran_id' => $academic]);
                    $students[] = $student;
                }
                foreach (['Matematika', 'Bahasa Inggris', 'Fisika'] as $subjectIndex => $subjectName) {
                    $subject = $record('subjects', ['class_room_id' => $room, 'name' => $subjectName], ['teacher_id' => $teacher]);
                    foreach ($students as $student) $record('student_subjects', ['student_id' => $student, 'subject_id' => $subject]);
                    foreach (['Konsep Dasar', 'Penerapan dan Latihan'] as $lessonIndex => $lessonName) {
                        $lesson = $record('materis', ['subject_id' => $subject, 'name' => $lessonName], ['code' => "D-$group-$subjectIndex-$lessonIndex"]);
                        foreach ($students as $student) $record('student_materi', ['student_id' => $student, 'materi_id' => $lesson]);
                        foreach (['Memahami konsep', 'Menyelesaikan latihan', 'Menerapkan pengetahuan'] as $indicatorIndex => $indicatorName) {
                            $indicator = $record('indikators', ['materi_id' => $lesson, 'name' => $indicatorName], ['code' => "I-$group-$subjectIndex-$lessonIndex-$indicatorIndex"]);
                            foreach ($students as $i => $student) $record('student_indikator', ['student_id' => $student, 'indikator_id' => $indicator], ['nilai' => 72 + (($i * 3 + $indicatorIndex * 5) % 26)]);
                        }
                        foreach ([1, 2] as $meetingIndex) {
                            $meeting = $record('pertemuans', ['code' => "DEMO-$group-$subjectIndex-$lessonIndex-$meetingIndex"], ['materi_id' => $lesson, 'tanggal' => now()->subDays(7 * $meetingIndex + $lessonIndex)->toDateString(), 'waktu_mulai' => '08:00:00', 'waktu_selesai' => '09:30:00']);
                            foreach ($students as $i => $student) {
                                $status = $i === 2 ? 'Izin' : ($i === 7 ? 'Terlambat' : 'Hadir');
                                $record('pertemuan_students', ['pertemuan_id' => $meeting, 'student_id' => $student], ['pertemuan_status_id' => $statuses[$status], 'jam_masuk' => $status === 'Izin' ? null : ($status === 'Terlambat' ? '08:12:00' : '07:55:00')]);
                            }
                        }
                    }
                }
            }
            $parent = $user('Rina Putri', 'wali@edutrack.example.test', 'orangtua');
            $record('student_parents', ['user_id' => $parent->id], ['student_id' => $studentUsers[0]->id, 'hubungan' => 'Ibu']);
        });
    }
}
