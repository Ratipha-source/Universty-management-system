<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Program;
use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CourseController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:super_admin'),
        ];
    }

    public function index()
    {
        $courses = Course::with('department', 'lecturer', 'program')
            ->withCount('registrations')
            ->latest()->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $departments = Department::where('status', true)->get();
        $programs = Program::where('status', true)->get();
        $lecturers = Lecturer::where('status', true)->get();
        return view('admin.courses.create', compact('departments', 'programs', 'lecturers'));
    }

    public function store(Request $request)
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

    public function edit(Course $course)
    {
        $departments = Department::where('status', true)->get();
        $programs = Program::where('status', true)->get();
        $lecturers = Lecturer::where('status', true)->get();
        return view('admin.courses.edit', compact('course', 'departments', 'programs', 'lecturers'));
    }

    public function update(Request $request, Course $course)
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

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses')->with('success', 'Course deleted successfully.');
    }
}
