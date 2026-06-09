<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProgramController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:super_admin'),
        ];
    }

    public function index()
    {
        $programs = Program::with('department')->withCount('students', 'courses')->latest()->paginate(15);
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        $departments = Department::where('status', true)->get();
        return view('admin.programs.create', compact('departments'));
    }

    public function store(Request $request)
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

    public function edit(Program $program)
    {
        $departments = Department::where('status', true)->get();
        return view('admin.programs.edit', compact('program', 'departments'));
    }

    public function update(Request $request, Program $program)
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

    public function destroy(Program $program)
    {
        $program->delete();
        return redirect()->route('admin.programs')->with('success', 'Program deleted successfully.');
    }
}
