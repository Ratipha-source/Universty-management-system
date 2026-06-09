<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Program;
use App\Models\Department;
use App\Models\Registration;
use App\Models\User;
use App\Models\Lecturer;
use App\Models\AcademicYear;
use App\Models\AcademicRecord;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isRegistrar()) {
            return $this->registrarDashboard();
        } elseif ($user->isLecturer()) {
            return $this->lecturerDashboard();
        } elseif ($user->isStudent()) {
            return $this->studentDashboard();
        }

        return redirect()->route('profile.edit');
    }

    private function adminDashboard()
    {
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalPrograms = Program::count();
        $totalDepartments = Department::count();
        $totalLecturers = Lecturer::count();
        $totalRegistrations = Registration::count();
        $pendingRegistrations = Registration::where('status', 'pending')->count();

        $recentRegistrations = Registration::with(['student', 'course'])
            ->latest()->take(5)->get();

        $registrationsByMonth = Registration::selectRaw("strftime('%m', registration_date) as month, COUNT(*) as total")
            ->groupBy('month')->orderBy('month')->get();

        $programDistribution = Program::withCount('students')->get();

        $notifications = Notification::where('user_id', Auth::id())
            ->latest()->take(5)->get();

        return view('dashboards.admin', compact(
            'totalStudents', 'totalCourses', 'totalPrograms', 'totalDepartments',
            'totalLecturers', 'totalRegistrations', 'pendingRegistrations',
            'recentRegistrations', 'registrationsByMonth', 'programDistribution',
            'notifications'
        ));
    }

    private function registrarDashboard()
    {
        $totalStudents = Student::count();
        $pendingRegistrations = Registration::where('status', 'pending')->count();
        $approvedRegistrations = Registration::where('status', 'approved')->count();
        $totalCourses = Course::count();

        $recentStudents = Student::with('program')->latest()->take(5)->get();
        $recentRegistrations = Registration::with(['student', 'course'])
            ->latest()->take(5)->get();

        $notifications = Notification::where('user_id', Auth::id())
            ->latest()->take(5)->get();

        return view('dashboards.registrar', compact(
            'totalStudents', 'pendingRegistrations', 'approvedRegistrations',
            'totalCourses', 'recentStudents', 'recentRegistrations', 'notifications'
        ));
    }

    private function lecturerDashboard()
    {
        $lecturer = Lecturer::where('user_id', Auth::id())->firstOrFail();
        $courses = Course::where('lecturer_id', $lecturer->id)->get();
        $courseIds = $courses->pluck('id');
        $totalStudents = Registration::whereIn('course_id', $courseIds)
            ->where('status', 'approved')->count();
        $totalCourses = $courses->count();

        $recentRegistrations = Registration::with(['student', 'course'])
            ->whereIn('course_id', $courseIds)
            ->where('status', 'approved')
            ->latest()->take(5)->get();

        $notifications = Notification::where('user_id', Auth::id())
            ->latest()->take(5)->get();

        $currentYear = AcademicYear::where('is_current', true)->first();

        return view('dashboards.lecturer', compact(
            'lecturer', 'courses', 'totalStudents', 'totalCourses',
            'recentRegistrations', 'notifications', 'currentYear'
        ));
    }

    private function studentDashboard()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $currentRegistrations = Registration::with('course')
            ->where('student_id', $student->id)
            ->where('status', 'approved')
            ->get();

        $pendingRegistrations = Registration::with('course')
            ->where('student_id', $student->id)
            ->where('status', 'pending')
            ->count();

        $totalCredits = $currentRegistrations->sum(fn($r) => $r->course->credits);
        $gpa = $student->current_gpa;

        $recentRecords = AcademicRecord::with('course')
            ->where('student_id', $student->id)
            ->whereNotNull('marks')
            ->latest()->take(5)->get();

        $notifications = Notification::where('user_id', Auth::id())
            ->latest()->take(5)->get();

        return view('dashboards.student', compact(
            'student', 'currentRegistrations', 'pendingRegistrations',
            'totalCredits', 'gpa', 'recentRecords', 'notifications'
        ));
    }
}
