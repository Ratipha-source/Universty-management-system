<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Registration;
use App\Models\AcademicRecord;
use App\Models\Lecturer;
use App\Models\Program;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ReportController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:super_admin,registrar'),
        ];
    }

    public function index()
    {
        return view('reports.index');
    }

    public function studentCourseReport()
    {
        $registrations = Registration::with(['student', 'course', 'academicYear'])
            ->latest()
            ->paginate(20);

        return view('reports.student-course', compact('registrations'));
    }

    public function enrollmentReport()
    {
        $totalByCourse = Course::withCount(['registrations' => function ($q) {
            $q->where('status', 'approved');
        }])->get();

        $totalByProgram = Program::withCount(['students'])->get();

        $totalByDepartment = Department::withCount(['courses'])->get();

        return view('reports.enrollment', compact('totalByCourse', 'totalByProgram', 'totalByDepartment'));
    }

    public function academicPerformanceReport()
    {
        $students = Student::with('program', 'academicRecords')->paginate(15);
        return view('reports.academic-performance', compact('students'));
    }

    public function gpaReport()
    {
        $students = Student::with('program', 'academicRecords.course')->get()->map(function ($student) {
            $records = $student->academicRecords->whereNotNull('grade_point');
            $totalPoints = $records->sum(fn($r) => $r->grade_point * ($r->course->credits ?? 0));
            $totalCredits = $records->sum(fn($r) => $r->course->credits ?? 0);
            $student->gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
            $student->total_credits = $totalCredits;
            return $student;
        })->sortByDesc('gpa');

        return view('reports.gpa', compact('students'));
    }

    public function lecturerWorkloadReport()
    {
        $lecturers = Lecturer::with('department', 'courses')->get()->map(function ($lecturer) {
            $lecturer->course_count = $lecturer->courses->count();
            $lecturer->student_count = Registration::whereIn('course_id', $lecturer->courses->pluck('id'))
                ->where('status', 'approved')
                ->count();
            return $lecturer;
        });

        return view('reports.lecturer-workload', compact('lecturers'));
    }

    // ===== PDF EXPORTS =====
    public function exportStudentCoursePdf()
    {
        $registrations = Registration::with(['student', 'course', 'academicYear'])->latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdfs.student-course', compact('registrations'));
        return $pdf->download('student-course-report.pdf');
    }

    public function exportEnrollmentPdf()
    {
        $totalByCourse = Course::withCount(['registrations' => function ($q) {
            $q->where('status', 'approved');
        }])->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdfs.enrollment', compact('totalByCourse'));
        return $pdf->download('enrollment-report.pdf');
    }

    // ===== CSV EXPORTS =====
    public function exportCsv($type)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$type}-report.csv",
        ];

        $callback = function () use ($type) {
            $handle = fopen('php://output', 'w');

            if ($type === 'students') {
                fputcsv($handle, ['Student Number', 'Full Name', 'Email', 'Program', 'Academic Year']);
                Student::with('program')->chunk(100, function ($students) use ($handle) {
                    foreach ($students as $s) {
                        fputcsv($handle, [$s->student_number, $s->full_name, $s->email, $s->program?->program_name, $s->academic_year]);
                    }
                });
            } elseif ($type === 'enrollments') {
                fputcsv($handle, ['Student', 'Course', 'Status', 'Date']);
                Registration::with('student', 'course')->chunk(100, function ($regs) use ($handle) {
                    foreach ($regs as $r) {
                        fputcsv($handle, [$r->student->full_name, $r->course->course_name, $r->status, $r->registration_date]);
                    }
                });
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
