<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Models\Course;
use App\Models\Registration;
use App\Models\AcademicRecord;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class LecturerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:lecturer,super_admin'),
        ];
    }

    private function getLecturer()
    {
        return Lecturer::where('user_id', Auth::id())->firstOrFail();
    }

    // ===== COURSES =====
    public function courses()
    {
        $lecturer = $this->getLecturer();
        $courses = Course::with('department', 'program')
            ->withCount('registrations')
            ->where('lecturer_id', $lecturer->id)
            ->get();
        return view('lecturer.courses.index', compact('courses'));
    }

    public function courseStudents(Course $course)
    {
        $lecturer = $this->getLecturer();

        if ($course->lecturer_id !== $lecturer->id) {
            abort(403, 'You are not assigned to this course.');
        }

        $registrations = Registration::with('student')
            ->where('course_id', $course->id)
            ->where('status', 'approved')
            ->get();

        return view('lecturer.courses.students', compact('course', 'registrations'));
    }

    // ===== MARKS / ACADEMIC RECORDS =====
    public function marks()
    {
        $lecturer = $this->getLecturer();
        $courses = Course::where('lecturer_id', $lecturer->id)->get();
        $courseIds = $courses->pluck('id');

        $records = AcademicRecord::with(['student', 'course'])
            ->whereIn('course_id', $courseIds)
            ->latest()
            ->paginate(15);

        return view('lecturer.marks.index', compact('records', 'courses'));
    }

    public function addMarks(Course $course)
    {
        $lecturer = $this->getLecturer();

        if ($course->lecturer_id !== $lecturer->id) {
            abort(403);
        }

        $registrations = Registration::with('student')
            ->where('course_id', $course->id)
            ->where('status', 'approved')
            ->get();

        $academicYear = AcademicYear::where('is_current', true)->first();

        return view('lecturer.marks.create', compact('course', 'registrations', 'academicYear'));
    }

    public function storeMarks(Request $request, Course $course)
    {
        $lecturer = $this->getLecturer();

        if ($course->lecturer_id !== $lecturer->id) {
            abort(403);
        }

        $validated = $request->validate([
            'marks' => 'required|array',
            'marks.*' => 'required|numeric|min:0|max:100',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|string',
        ]);

        foreach ($validated['marks'] as $registrationId => $marks) {
            $registration = Registration::findOrFail($registrationId);

            $grade = AcademicRecord::calculateGrade($marks);

            AcademicRecord::updateOrCreate(
                ['registration_id' => $registrationId],
                [
                    'student_id' => $registration->student_id,
                    'course_id' => $course->id,
                    'marks' => $marks,
                    'grade' => $grade['grade'],
                    'grade_point' => $grade['grade_point'],
                    'semester' => $validated['semester'],
                    'academic_year_id' => $validated['academic_year_id'],
                ]
            );

            // Notify student
            Notification::create([
                'user_id' => $registration->student->user_id,
                'title' => 'Marks Posted',
                'message' => "Your marks for {$course->course_name} have been posted. Grade: {$grade['grade']}",
                'type' => 'info',
            ]);
        }

        return redirect()->route('lecturer.courses.students', $course)
            ->with('success', 'Marks recorded successfully.');
    }

    // ===== ATTENDANCE =====
    public function attendance()
    {
        $lecturer = $this->getLecturer();
        $courses = Course::where('lecturer_id', $lecturer->id)->get();
        return view('lecturer.attendance.index', compact('courses'));
    }

    public function takeAttendance(Course $course)
    {
        $lecturer = $this->getLecturer();

        if ($course->lecturer_id !== $lecturer->id) {
            abort(403);
        }

        $students = Student::whereHas('registrations', function ($q) use ($course) {
            $q->where('course_id', $course->id)->where('status', 'approved');
        })->get();

        return view('lecturer.attendance.create', compact('course', 'students'));
    }

    public function storeAttendance(Request $request, Course $course)
    {
        $lecturer = $this->getLecturer();

        if ($course->lecturer_id !== $lecturer->id) {
            abort(403);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent,late,excused',
        ]);

        foreach ($validated['attendance'] as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'course_id' => $course->id,
                    'date' => $validated['date'],
                ],
                [
                    'lecturer_id' => $lecturer->id,
                    'status' => $status,
                ]
            );
        }

        return redirect()->route('lecturer.attendance')
            ->with('success', 'Attendance recorded successfully.');
    }
}
