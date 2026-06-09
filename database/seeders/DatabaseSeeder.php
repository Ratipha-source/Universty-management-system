<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Program;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\Course;
use App\Models\AcademicYear;
use App\Models\Notification;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== ACADEMIC YEAR =====
        AcademicYear::create([
            'year_name' => '2024-2025',
            'start_date' => '2024-09-01',
            'end_date' => '2025-08-31',
            'is_current' => true,
        ]);

        AcademicYear::create([
            'year_name' => '2025-2026',
            'start_date' => '2025-09-01',
            'end_date' => '2026-08-31',
            'is_current' => false,
        ]);

        // ===== DEPARTMENTS =====
        $depts = [
            ['name' => 'Computer Science and IT', 'code' => 'CSIT', 'description' => 'Department of Computer Science and Information Technology'],
            ['name' => 'Business Administration', 'code' => 'BUS', 'description' => 'Department of Business Administration and Management'],
            ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Department of Engineering and Technology'],
            ['name' => 'Education', 'code' => 'EDU', 'description' => 'Department of Education and Humanities'],
        ];
        foreach ($depts as $dept) {
            Department::create($dept);
        }

        // ===== PROGRAMS =====
        $programs = [
            ['program_name' => 'Bachelor of Science in Computer Science', 'program_code' => 'BSC-CS', 'department_id' => 1, 'duration' => 4],
            ['program_name' => 'Bachelor of Information Technology', 'program_code' => 'BIT', 'department_id' => 1, 'duration' => 4],
            ['program_name' => 'Bachelor of Business Administration', 'program_code' => 'BBA', 'department_id' => 2, 'duration' => 4],
            ['program_name' => 'Bachelor of Accounting', 'program_code' => 'BAC', 'department_id' => 2, 'duration' => 4],
            ['program_name' => 'Bachelor of Civil Engineering', 'program_code' => 'BCE', 'department_id' => 3, 'duration' => 5],
            ['program_name' => 'Bachelor of Education', 'program_code' => 'BED', 'department_id' => 4, 'duration' => 3],
        ];
        foreach ($programs as $prog) {
            Program::create($prog);
        }

        // ===== USERS =====
        // Super Admin
        $admin = User::create([
            'name' => 'Dr. Jean Pierre Habimana',
            'username' => 'admin',
            'email' => 'admin@university.ac.rw',
            'phone' => '+250788100001',
            'password' => 'password',
            'role' => 'super_admin',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        // Registrar
        $registrar = User::create([
            'name' => 'Alice Mukamana',
            'username' => 'registrar',
            'email' => 'registrar@university.ac.rw',
            'phone' => '+250788100002',
            'password' => 'password',
            'role' => 'registrar',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        // Lecturers (Users)
        $lecturerUsers = [];
        $lecturerNames = [
            ['name' => 'Prof. Jean Baptiste Mugabo', 'email' => 'j.mugabo@university.ac.rw', 'specialization' => 'Software Engineering'],
            ['name' => 'Dr. Marie Claire Uwimana', 'email' => 'mc.uwimana@university.ac.rw', 'specialization' => 'Database Systems'],
            ['name' => 'Dr. Patrick Niyonzima', 'email' => 'p.niyonzima@university.ac.rw', 'specialization' => 'Network Security'],
            ['name' => 'Prof. Beatrice Ishimwe', 'email' => 'b.ishimwe@university.ac.rw', 'specialization' => 'Business Management'],
            ['name' => 'Dr. Eric Habiyaremye', 'email' => 'e.habiyaremye@university.ac.rw', 'specialization' => 'Structural Engineering'],
        ];

        foreach ($lecturerNames as $i => $lec) {
            $user = User::create([
                'name' => $lec['name'],
                'username' => 'lecturer' . ($i + 1),
                'email' => $lec['email'],
                'phone' => '+25078810001' . ($i + 3),
                'password' => 'password',
                'role' => 'lecturer',
                'status' => true,
                'email_verified_at' => now(),
            ]);
            $lecturerUsers[] = $user;
        }

        // Student Users
        $studentUsers = [];
        $studentNames = [
            ['name' => 'Emmanuel Kwizera', 'email' => 'e.kwizera@university.ac.rw'],
            ['name' => 'Grace Uwase', 'email' => 'g.uwase@university.ac.rw'],
            ['name' => 'David Nshimiyimana', 'email' => 'd.nshimiye@university.ac.rw'],
            ['name' => 'Sarah Uwimana', 'email' => 's.uwimana@university.ac.rw'],
            ['name' => 'James Mugisha', 'email' => 'j.mugisha@university.ac.rw'],
            ['name' => 'Ruth Uwineza', 'email' => 'r.uwineza@university.ac.rw'],
            ['name' => 'Samuel Hakizimana', 'email' => 's.hakizimana@university.ac.rw'],
            ['name' => 'Diane Mukantabana', 'email' => 'd.mukantabana@university.ac.rw'],
        ];

        foreach ($studentNames as $i => $stud) {
            $user = User::create([
                'name' => $stud['name'],
                'username' => 'student' . ($i + 1),
                'email' => $stud['email'],
                'phone' => '+25078810002' . ($i + 1),
                'password' => 'password',
                'role' => 'student',
                'status' => true,
                'email_verified_at' => now(),
            ]);
            $studentUsers[] = $user;
        }

        // ===== LECTURERS =====
        $lecturerRecords = [];
        foreach ($lecturerUsers as $i => $user) {
            $lec = Lecturer::create([
                'user_id' => $user->id,
                'full_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'specialization' => $lecturerNames[$i]['specialization'],
                'department_id' => ($i % 4) + 1,
            ]);
            $lecturerRecords[] = $lec;
        }

        // ===== COURSES =====
        $coursesData = [
            ['code' => 'CS101', 'name' => 'Introduction to Programming', 'credits' => 4, 'semester' => 'Semester 1', 'dept' => 1, 'program' => 1],
            ['code' => 'CS102', 'name' => 'Data Structures and Algorithms', 'credits' => 4, 'semester' => 'Semester 2', 'dept' => 1, 'program' => 1],
            ['code' => 'CS201', 'name' => 'Database Management Systems', 'credits' => 3, 'semester' => 'Semester 1', 'dept' => 1, 'program' => 1],
            ['code' => 'CS202', 'name' => 'Web Development', 'credits' => 3, 'semester' => 'Semester 2', 'dept' => 1, 'program' => 1],
            ['code' => 'CS301', 'name' => 'Software Engineering', 'credits' => 3, 'semester' => 'Semester 1', 'dept' => 1, 'program' => 1],
            ['code' => 'CS302', 'name' => 'Artificial Intelligence', 'credits' => 3, 'semester' => 'Semester 2', 'dept' => 1, 'program' => 1],
            ['code' => 'IT101', 'name' => 'Network Fundamentals', 'credits' => 3, 'semester' => 'Semester 1', 'dept' => 1, 'program' => 2],
            ['code' => 'IT201', 'name' => 'Cybersecurity', 'credits' => 3, 'semester' => 'Semester 2', 'dept' => 1, 'program' => 2],
            ['code' => 'BUS101', 'name' => 'Principles of Management', 'credits' => 3, 'semester' => 'Semester 1', 'dept' => 2, 'program' => 3],
            ['code' => 'BUS201', 'name' => 'Marketing Management', 'credits' => 3, 'semester' => 'Semester 2', 'dept' => 2, 'program' => 3],
            ['code' => 'ACC101', 'name' => 'Financial Accounting', 'credits' => 3, 'semester' => 'Semester 1', 'dept' => 2, 'program' => 4],
            ['code' => 'ENG101', 'name' => 'Engineering Mathematics', 'credits' => 4, 'semester' => 'Semester 1', 'dept' => 3, 'program' => 5],
        ];

        $createdCourses = [];
        foreach ($coursesData as $i => $c) {
            $course = Course::create([
                'course_code' => $c['code'],
                'course_name' => $c['name'],
                'credits' => $c['credits'],
                'semester' => $c['semester'],
                'lecturer_id' => $lecturerRecords[$i % count($lecturerRecords)]->id,
                'department_id' => $c['dept'],
                'program_id' => $c['program'],
            ]);
            $createdCourses[] = $course;
        }

        // ===== STUDENTS =====
        $studentRecords = [];
        $genders = ['male', 'female'];
        foreach ($studentUsers as $i => $user) {
            $student = Student::create([
                'user_id' => $user->id,
                'student_number' => '2024' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'full_name' => $user->name,
                'gender' => $genders[$i % 2],
                'email' => $user->email,
                'phone' => $user->phone,
                'program_id' => ($i % 6) + 1,
                'academic_year' => 'Year 1',
                'enrollment_date' => '2024-09-01',
            ]);
            $studentRecords[] = $student;
        }

        // ===== NOTIFICATIONS =====
        $notifications = [
            ['user_id' => $admin->id, 'title' => 'System Ready', 'message' => 'The Huye University System is now operational.', 'type' => 'success'],
            ['user_id' => $registrar->id, 'title' => 'New Semester', 'message' => 'Semester 1 registration is now open for all students.', 'type' => 'info'],
        ];
        foreach ($notifications as $notif) {
            Notification::create($notif);
        }

        // Welcome notifications for students
        foreach ($studentRecords as $student) {
            Notification::create([
                'user_id' => $student->user_id,
                'title' => 'Welcome to Huye University',
                'message' => 'Welcome! Your account has been created. Use your email to login. Default password: password',
                'type' => 'success',
            ]);
        }

        echo "Database seeded successfully!\n";
        echo "Super Admin: admin@university.ac.rw / password\n";
        echo "Registrar: registrar@university.ac.rw / password\n";
        echo "Lecturers: j.mugabo@university.ac.rw / password (and others)\n";
        echo "Students: e.kwizera@university.ac.rw / password (and others)\n";
    }
}
