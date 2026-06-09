<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Program;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $programs = Program::where('status', true)->get();
        return view('auth.register', compact('programs'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'program_id' => ['required', 'exists:programs,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
        ]);

        // Create student record automatically for student role
        if ($user->isStudent()) {
            $studentNumber = $this->generateStudentNumber();
            Student::create([
                'user_id' => $user->id,
                'student_number' => $studentNumber,
                'full_name' => $user->name,
                'email' => $user->email,
                'program_id' => $request->program_id,
                'academic_year' => 'Year 1',
                'enrollment_date' => now()->toDateString(),
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Welcome to Smart University',
                'message' => 'Welcome! Your student account has been created successfully. Your student number is: ' . $studentNumber,
                'type' => 'success',
            ]);
        }

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    /**
     * Generate a unique student number.
     */
    private function generateStudentNumber(): string
    {
        $year = now()->format('Y');
        $lastStudent = Student::where('student_number', 'like', $year . '%')
            ->orderBy('student_number', 'desc')
            ->first();

        if ($lastStudent) {
            $lastNumber = intval(substr($lastStudent->student_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $year . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
