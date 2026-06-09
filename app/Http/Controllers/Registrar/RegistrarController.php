<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Program;
use App\Models\Course;
use App\Models\Registration;
use App\Models\AcademicRecord;
use App\Models\AcademicYear;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;

class RegistrarController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:registrar,super_admin'),
        ];
    }

    // ===== STUDENT MANAGEMENT =====
    public function students()
    {
        $students = Student::with('program', 'user')->latest()->paginate(15);
        return view('registrar.students.index', compact('students'));
    }

    public function createStudent()
    {
        $programs = Program::where('status', true)->get();
        return view('registrar.students.create', compact('programs'));
    }

    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'student_number' => 'required|string|max:20|unique:students',
            'gender' => 'nullable|in:male,female,other',
            'email' => 'required|email|unique:students|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'program_id' => 'required|exists:programs,id',
            'academic_year' => 'required|string|max:20',
            'enrollment_date' => 'nullable|date',
        ]);

        // Create user account
        $user = User::create([
            'name' => $validated['full_name'],
            'username' => $validated['student_number'],
            'email' => $validated['email'],
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => true,
        ]);

        $validated['user_id'] = $user->id;
        Student::create($validated);

        // Notify
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Created',
            'message' => 'Your student account has been created. Login with your email and password: password123',
            'type' => 'success',
        ]);

        return redirect()->route('registrar.students')->with('success', 'Student registered successfully. Default password: password123');
    }

    public function editStudent(Student $student)
    {
        $programs = Program::where('status', true)->get();
        return view('registrar.students.edit', compact('student', 'programs'));
    }

    public function updateStudent(Request $request, Student $student)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'student_number' => 'required|string|max:20|unique:students,student_number,' . $student->id,
            'gender' => 'nullable|in:male,female,other',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'program_id' => 'required|exists:programs,id',
            'academic_year' => 'required|string|max:20',
            'enrollment_date' => 'nullable|date',
            'status' => 'boolean',
        ]);

        $student->update($validated);

        // Update user
        $student->user->update([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
            'status' => $validated['status'] ?? $student->user->status,
        ]);

        return redirect()->route('registrar.students')->with('success', 'Student updated successfully.');
    }

    public function deleteStudent(Student $student)
    {
        $user = $student->user;
        $student->delete();
        $user->delete();
        return redirect()->route('registrar.students')->with('success', 'Student deleted successfully.');
    }

    // ===== ENROLLMENT MANAGEMENT =====
    public function enrollments()
    {
        $registrations = Registration::with(['student', 'course', 'academicYear'])
            ->latest()->paginate(15);
        return view('registrar.enrollments.index', compact('registrations'));
    }

    public function createEnrollment()
    {
        $students = Student::where('status', true)->get();
        $courses = Course::where('status', true)->get();
        $academicYears = AcademicYear::all();
        return view('registrar.enrollments.create', compact('students', 'courses', 'academicYears'));
    }

    public function storeEnrollment(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|string|max:20',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $validated['registration_date'] = now()->toDateString();

        Registration::create($validated);

        // Notify student
        $student = Student::find($validated['student_id']);
        $course = Course::find($validated['course_id']);
        Notification::create([
            'user_id' => $student->user_id,
            'title' => 'Course Registration',
            'message' => "You have been registered for {$course->course_name} ({$course->course_code})",
            'type' => 'info',
        ]);

        return redirect()->route('registrar.enrollments')->with('success', 'Enrollment created successfully.');
    }

    public function approveEnrollment(Registration $registration)
    {
        $registration->update(['status' => 'approved']);

        Notification::create([
            'user_id' => $registration->student->user_id,
            'title' => 'Enrollment Approved',
            'message' => "Your enrollment for {$registration->course->course_name} has been approved.",
            'type' => 'success',
        ]);

        return redirect()->route('registrar.enrollments')->with('success', 'Enrollment approved.');
    }

    public function rejectEnrollment(Registration $registration)
    {
        $registration->update(['status' => 'rejected']);

        Notification::create([
            'user_id' => $registration->student->user_id,
            'title' => 'Enrollment Rejected',
            'message' => "Your enrollment for {$registration->course->course_name} has been rejected.",
            'type' => 'error',
        ]);

        return redirect()->route('registrar.enrollments')->with('success', 'Enrollment rejected.');
    }

    public function dropEnrollment(Registration $registration)
    {
        $registration->update(['status' => 'dropped']);

        Notification::create([
            'user_id' => $registration->student->user_id,
            'title' => 'Course Dropped',
            'message' => "You have been dropped from {$registration->course->course_name}.",
            'type' => 'warning',
        ]);

        return redirect()->route('registrar.enrollments')->with('success', 'Course dropped successfully.');
    }

    // ===== ACADEMIC RECORDS =====
    public function academicRecords()
    {
        $records = AcademicRecord::with(['student', 'course', 'academicYear'])
            ->latest()->paginate(15);
        return view('registrar.academic-records.index', compact('records'));
    }

    public function createAcademicRecord()
    {
        $students = Student::where('status', true)->get();
        $courses = Course::where('status', true)->get();
        $academicYears = AcademicYear::all();
        return view('registrar.academic-records.create', compact('students', 'courses', 'academicYears'));
    }

    public function storeAcademicRecord(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'marks' => 'required|numeric|min:0|max:100',
            'semester' => 'required|string|max:20',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $registration = Registration::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->where('status', 'approved')
            ->first();

        if (!$registration) {
            return back()->withErrors(['error' => 'No approved registration found for this student-course combination.']);
        }

        $grade = AcademicRecord::calculateGrade($validated['marks']);

        AcademicRecord::updateOrCreate(
            ['registration_id' => $registration->id],
            [
                'student_id' => $validated['student_id'],
                'course_id' => $validated['course_id'],
                'marks' => $validated['marks'],
                'grade' => $grade['grade'],
                'grade_point' => $grade['grade_point'],
                'semester' => $validated['semester'],
                'academic_year_id' => $validated['academic_year_id'],
            ]
        );

        return redirect()->route('registrar.academic-records')->with('success', 'Academic record created successfully.');
    }

    // ===== TRANSCRIPTS =====
    public function transcripts(Student $student = null)
    {
        if (!$student) {
            $students = Student::with('program')->where('status', true)->get();
            return view('registrar.transcripts.select', compact('students'));
        }

        $records = AcademicRecord::with('course')
            ->where('student_id', $student->id)
            ->whereNotNull('marks')
            ->get();

        $totalCredits = $records->sum(fn($r) => $r->course->credits);
        $totalPoints = $records->sum(fn($r) => $r->grade_point * $r->course->credits);
        $gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;

        return view('registrar.transcripts.show', compact('student', 'records', 'totalCredits', 'gpa'));
    }

    public function generateTranscriptPdf(Student $student)
    {
        $records = AcademicRecord::with('course')
            ->where('student_id', $student->id)
            ->whereNotNull('marks')
            ->get();

        $totalCredits = $records->sum(fn($r) => $r->course->credits);
        $totalPoints = $records->sum(fn($r) => $r->grade_point * $r->course->credits);
        $gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('registrar.transcripts.pdf', compact('student', 'records', 'totalCredits', 'gpa'));
        return $pdf->download("transcript_{$student->student_number}.pdf");
    }
}
