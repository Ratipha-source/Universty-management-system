<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Department;
use App\Models\Program;
use App\Models\Course;
use App\Models\Lecturer;
use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\AcademicRecord;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:super_admin'),
        ];
    }

    // ===== USER MANAGEMENT =====
    public function users()
    {
        $users = User::with('student', 'lecturer')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:super_admin,registrar,lecturer,student',
            'status' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,registrar,lecturer,student',
            'status' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);
        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    // ===== DEPARTMENT MANAGEMENT =====
    public function departments()
    {
        $departments = Department::withCount('programs', 'lecturers', 'courses')->latest()->paginate(15);
        return view('admin.departments.index', compact('departments'));
    }

    public function createDepartment()
    {
        return view('admin.departments.create');
    }

    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments',
            'description' => 'nullable|string',
        ]);

        Department::create($validated);
        return redirect()->route('admin.departments')->with('success', 'Department created successfully.');
    }

    public function editDepartment(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
        ]);

        $department->update($validated);
        return redirect()->route('admin.departments')->with('success', 'Department updated successfully.');
    }

    public function deleteDepartment(Department $department)
    {
        $department->delete();
        return redirect()->route('admin.departments')->with('success', 'Department deleted successfully.');
    }

    // ===== PROGRAM MANAGEMENT =====
    public function programs()
    {
        $programs = Program::with('department')->withCount('students', 'courses')->latest()->paginate(15);
        return view('admin.programs.index', compact('programs'));
    }

    public function createProgram()
    {
        $departments = Department::where('status', true)->get();
        return view('admin.programs.create', compact('departments'));
    }

    public function storeProgram(Request $request)
    {
        $validated = $request->validate([
            'program_name' => 'required|string|max:255',
            'program_code' => 'required|string|max:20|unique:programs',
            'department_id' => 'required|exists:departments,id',
            'duration' => 'required|integer|min:1|max:8',
            'description' => 'nullable|string',
        ]);

        Program::create($validated);
        return redirect()->route('admin.programs')->with('success', 'Program created successfully.');
    }

    public function editProgram(Program $program)
    {
        $departments = Department::where('status', true)->get();
        return view('admin.programs.edit', compact('program', 'departments'));
    }

    public function updateProgram(Request $request, Program $program)
    {
        $validated = $request->validate([
            'program_name' => 'required|string|max:255',
            'program_code' => 'required|string|max:20|unique:programs,program_code,' . $program->id,
            'department_id' => 'required|exists:departments,id',
            'duration' => 'required|integer|min:1|max:8',
            'description' => 'nullable|string',
        ]);

        $program->update($validated);
        return redirect()->route('admin.programs')->with('success', 'Program updated successfully.');
    }

    public function deleteProgram(Program $program)
    {
        $program->delete();
        return redirect()->route('admin.programs')->with('success', 'Program deleted successfully.');
    }

    // ===== COURSE MANAGEMENT =====
    public function courses()
    {
        $courses = Course::with('department', 'lecturer', 'program')
            ->withCount('registrations')
            ->latest()->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    public function createCourse()
    {
        $departments = Department::where('status', true)->get();
        $programs = Program::where('status', true)->get();
        $lecturers = Lecturer::where('status', true)->get();
        return view('admin.courses.create', compact('departments', 'programs', 'lecturers'));
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'course_code' => 'required|string|max:20|unique:courses',
            'course_name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:20',
            'semester' => 'nullable|string|max:20',
            'lecturer_id' => 'nullable|exists:lecturers,id',
            'department_id' => 'required|exists:departments,id',
            'program_id' => 'nullable|exists:programs,id',
            'description' => 'nullable|string',
        ]);

        Course::create($validated);
        return redirect()->route('admin.courses')->with('success', 'Course created successfully.');
    }

    public function editCourse(Course $course)
    {
        $departments = Department::where('status', true)->get();
        $programs = Program::where('status', true)->get();
        $lecturers = Lecturer::where('status', true)->get();
        return view('admin.courses.edit', compact('course', 'departments', 'programs', 'lecturers'));
    }

    public function updateCourse(Request $request, Course $course)
    {
        $validated = $request->validate([
            'course_code' => 'required|string|max:20|unique:courses,course_code,' . $course->id,
            'course_name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:20',
            'semester' => 'nullable|string|max:20',
            'lecturer_id' => 'nullable|exists:lecturers,id',
            'department_id' => 'required|exists:departments,id',
            'program_id' => 'nullable|exists:programs,id',
            'description' => 'nullable|string',
        ]);

        $course->update($validated);
        return redirect()->route('admin.courses')->with('success', 'Course updated successfully.');
    }

    public function deleteCourse(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses')->with('success', 'Course deleted successfully.');
    }

    // ===== ACADEMIC YEAR MANAGEMENT =====
    public function academicYears()
    {
        $academicYears = AcademicYear::latest()->paginate(15);
        return view('admin.academic-years.index', compact('academicYears'));
    }

    public function createAcademicYear()
    {
        return view('admin.academic-years.create');
    }

    public function storeAcademicYear(Request $request)
    {
        $validated = $request->validate([
            'year_name' => 'required|string|max:20|unique:academic_years',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'boolean',
        ]);

        if ($validated['is_current'] ?? false) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }

        AcademicYear::create($validated);
        return redirect()->route('admin.academic-years')->with('success', 'Academic year created successfully.');
    }

    public function editAcademicYear(AcademicYear $academicYear)
    {
        return view('admin.academic-years.edit', compact('academicYear'));
    }

    public function updateAcademicYear(Request $request, AcademicYear $academicYear)
    {
        $validated = $request->validate([
            'year_name' => 'required|string|max:20|unique:academic_years,year_name,' . $academicYear->id,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'boolean',
        ]);

        if ($validated['is_current'] ?? false) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }

        $academicYear->update($validated);
        return redirect()->route('admin.academic-years')->with('success', 'Academic year updated successfully.');
    }

    // ===== ANALYTICS =====
    public function analytics()
    {
        $totalUsers = User::count();
        $totalStudents = Student::count();
        $totalLecturers = Lecturer::count();
        $totalCourses = Course::count();
        $totalRegistrations = Registration::count();
        $approvedRegistrations = Registration::where('status', 'approved')->count();
        $pendingRegistrations = Registration::where('status', 'pending')->count();

        $registrationsByStatus = Registration::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->get();

        $studentsByProgram = Program::withCount('students')->get();
        $coursesByDepartment = Department::withCount('courses')->get();

        $currentYear = AcademicYear::where('is_current', true)->first();

        return view('admin.analytics', compact(
            'totalUsers', 'totalStudents', 'totalLecturers', 'totalCourses',
            'totalRegistrations', 'approvedRegistrations', 'pendingRegistrations',
            'registrationsByStatus', 'studentsByProgram', 'coursesByDepartment',
            'currentYear'
        ));
    }
}
