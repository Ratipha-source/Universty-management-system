<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Course;
use App\Models\Registration;
use App\Models\AcademicRecord;
use App\Models\AcademicYear;
use App\Models\Notification;
use App\Models\Prerequisite;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:student'),
        ];
    }

    private function getStudent()
    {
        return Student::where('user_id', Auth::id())->firstOrFail();
    }

    // ===== PROFILE =====
    public function profile()
    {
        $student = $this->getStudent()->load('program.department');
        return view('student.profile', compact('student'));
    }

    public function updateProfile(Request $request)
    {
        $student = $this->getStudent();

        $validated = $request->validate([
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $student->update($validated);

        return redirect()->route('student.profile')->with('success', 'Profile updated successfully.');
    }

    // ===== COURSE ENROLLMENT =====
    public function availableCourses()
    {
        $student = $this->getStudent();
        $currentYear = AcademicYear::where('is_current', true)->first();

        $enrolledCourseIds = Registration::where('student_id', $student->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('course_id');

        $availableCourses = Course::with('lecturer', 'department', 'prerequisites.prerequisiteCourse')
            ->where('status', true)
            ->where('program_id', $student->program_id)
            ->whereNotIn('id', $enrolledCourseIds)
            ->get();

        return view('student.enrollment.available', compact('availableCourses', 'student', 'currentYear'));
    }

    public function enrollCourse(Request $request)
    {
        $student = $this->getStudent();
        $currentYear = AcademicYear::where('is_current', true)->first();

        if (!$currentYear) {
            return back()->withErrors(['error' => 'No active academic year set.']);
        }

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required|string|max:20',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        // Check prerequisites
        $prerequisites = Prerequisite::where('course_id', $course->id)->get();
        foreach ($prerequisites as $prereq) {
            $completed = AcademicRecord::where('student_id', $student->id)
                ->where('course_id', $prereq->prerequisite_course_id)
                ->whereNotNull('marks')
                ->where('marks', '>=', 50)
                ->exists();

            if (!$completed) {
                return back()->withErrors([
                    'error' => "Prerequisite not met: {$prereq->prerequisiteCourse->course_name} ({$prereq->prerequisiteCourse->course_code})"
                ]);
            }
        }

        // Check for duplicate
        $existing = Registration::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->where('academic_year_id', $currentYear->id)
            ->where('semester', $validated['semester'])
            ->first();

        if ($existing) {
            return back()->withErrors(['error' => 'You are already registered for this course.']);
        }

        Registration::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'academic_year_id' => $currentYear->id,
            'semester' => $validated['semester'],
            'registration_date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        // Notify
        $admins = \App\Models\User::whereIn('role', ['super_admin', 'registrar'])->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'New Enrollment Request',
                'message' => "Student {$student->full_name} has requested enrollment in {$course->course_name}.",
                'type' => 'info',
            ]);
        }

        return redirect()->route('student.my-courses')->with('success', 'Enrollment request submitted successfully. Waiting for approval.');
    }

    // ===== MY COURSES =====
    public function myCourses()
    {
        $student = $this->getStudent();

        $registrations = Registration::with(['course.lecturer', 'course.department', 'academicYear'])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.enrollment.my-courses', compact('registrations'));
    }

    public function dropCourse(Registration $registration)
    {
        $student = $this->getStudent();

        if ($registration->student_id !== $student->id) {
            abort(403);
        }

        $registration->update(['status' => 'dropped']);

        return redirect()->route('student.my-courses')->with('success', 'Course dropped successfully.');
    }

    // ===== RESULTS =====
    public function results()
    {
        $student = $this->getStudent();

        $records = AcademicRecord::with(['course', 'academicYear'])
            ->where('student_id', $student->id)
            ->whereNotNull('marks')
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate GPA per semester
        $semesterGpas = $records->groupBy(fn($r) => $r->academicYear->year_name . ' - ' . $r->semester)
            ->map(function ($semRecords) {
                $totalPoints = $semRecords->sum(fn($r) => $r->grade_point * $r->course->credits);
                $totalCredits = $semRecords->sum(fn($r) => $r->course->credits);
                return [
                    'records' => $semRecords,
                    'total_credits' => $totalCredits,
                    'gpa' => $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0,
                    'total_points' => $totalPoints,
                ];
            });

        // CGPA
        $allPoints = $records->sum(fn($r) => $r->grade_point * $r->course->credits);
        $allCredits = $records->sum(fn($r) => $r->course->credits);
        $cgpa = $allCredits > 0 ? round($allPoints / $allCredits, 2) : 0;

        return view('student.results', compact('records', 'semesterGpas', 'cgpa'));
    }

    // ===== REGISTRATION SLIP =====
    public function registrationSlip()
    {
        $student = $this->getStudent()->load('program.department');
        $currentYear = AcademicYear::where('is_current', true)->first();

        $registrations = Registration::with('course')
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student.registration-slip', compact('student', 'registrations', 'currentYear'));
        return $pdf->download("registration_slip_{$student->student_number}.pdf");
    }

    // ===== NOTIFICATIONS =====
    public function notifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('student.notifications', compact('notifications'));
    }

    public function markNotificationRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) abort(403);
        $notification->update(['is_read' => true]);
        return back();
    }

    // ===== TIMETABLE =====
    public function timetable()
    {
        $student = $this->getStudent();
        $registrations = Registration::with('course.timetables')
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->get();

        $timetables = collect();
        foreach ($registrations as $reg) {
            $timetables = $timetables->merge($reg->course->timetables);
        }

        $timetables = $timetables->sortBy('start_time');

        return view('student.timetable', compact('timetables'));
    }
}
