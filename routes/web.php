<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Registrar\RegistrarController;
use App\Http\Controllers\Lecturer\LecturerController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (role-based)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== SUPER ADMIN =====
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Departments
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

    // Programs
    Route::get('/programs', [ProgramController::class, 'index'])->name('programs');
    Route::get('/programs/create', [ProgramController::class, 'create'])->name('programs.create');
    Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::get('/programs/{program}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');

    // Courses
    Route::get('/courses', [CourseController::class, 'index'])->name('courses');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // Academic Years
    Route::get('/academic-years', [AdminController::class, 'academicYears'])->name('academic-years');
    Route::get('/academic-years/create', [AdminController::class, 'createAcademicYear'])->name('academic-years.create');
    Route::post('/academic-years', [AdminController::class, 'storeAcademicYear'])->name('academic-years.store');
    Route::get('/academic-years/{academicYear}/edit', [AdminController::class, 'editAcademicYear'])->name('academic-years.edit');
    Route::put('/academic-years/{academicYear}', [AdminController::class, 'updateAcademicYear'])->name('academic-years.update');

    // Analytics
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
});

// ===== REGISTRAR =====
Route::middleware(['auth', 'role:registrar,super_admin'])->prefix('registrar')->name('registrar.')->group(function () {
    // Students
    Route::get('/students', [RegistrarController::class, 'students'])->name('students');
    Route::get('/students/create', [RegistrarController::class, 'createStudent'])->name('students.create');
    Route::post('/students', [RegistrarController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{student}/edit', [RegistrarController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{student}', [RegistrarController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [RegistrarController::class, 'deleteStudent'])->name('students.destroy');

    // Enrollments
    Route::get('/enrollments', [RegistrarController::class, 'enrollments'])->name('enrollments');
    Route::get('/enrollments/create', [RegistrarController::class, 'createEnrollment'])->name('enrollments.create');
    Route::post('/enrollments', [RegistrarController::class, 'storeEnrollment'])->name('enrollments.store');
    Route::post('/enrollments/{registration}/approve', [RegistrarController::class, 'approveEnrollment'])->name('enrollments.approve');
    Route::post('/enrollments/{registration}/reject', [RegistrarController::class, 'rejectEnrollment'])->name('enrollments.reject');
    Route::post('/enrollments/{registration}/drop', [RegistrarController::class, 'dropEnrollment'])->name('enrollments.drop');

    // Academic Records
    Route::get('/academic-records', [RegistrarController::class, 'academicRecords'])->name('academic-records');
    Route::get('/academic-records/create', [RegistrarController::class, 'createAcademicRecord'])->name('academic-records.create');
    Route::post('/academic-records', [RegistrarController::class, 'storeAcademicRecord'])->name('academic-records.store');

    // Transcripts
    Route::get('/transcripts', [RegistrarController::class, 'transcripts'])->name('transcripts');
    Route::get('/transcripts/{student}', [RegistrarController::class, 'transcripts'])->name('transcripts.show');
    Route::get('/transcripts/{student}/pdf', [RegistrarController::class, 'generateTranscriptPdf'])->name('transcripts.pdf');
});

// ===== LECTURER =====
Route::middleware(['auth', 'role:lecturer,super_admin'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/courses', [LecturerController::class, 'courses'])->name('courses');
    Route::get('/courses/{course}/students', [LecturerController::class, 'courseStudents'])->name('courses.students');
    Route::get('/marks', [LecturerController::class, 'marks'])->name('marks');
    Route::get('/marks/{course}/create', [LecturerController::class, 'addMarks'])->name('marks.create');
    Route::post('/marks/{course}', [LecturerController::class, 'storeMarks'])->name('marks.store');
    Route::get('/attendance', [LecturerController::class, 'attendance'])->name('attendance');
    Route::get('/attendance/{course}/take', [LecturerController::class, 'takeAttendance'])->name('attendance.take');
    Route::post('/attendance/{course}', [LecturerController::class, 'storeAttendance'])->name('attendance.store');
});

// ===== STUDENT =====
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
    Route::get('/available-courses', [StudentController::class, 'availableCourses'])->name('available-courses');
    Route::post('/enroll', [StudentController::class, 'enrollCourse'])->name('enroll');
    Route::get('/my-courses', [StudentController::class, 'myCourses'])->name('my-courses');
    Route::post('/my-courses/{registration}/drop', [StudentController::class, 'dropCourse'])->name('drop-course');
    Route::get('/results', [StudentController::class, 'results'])->name('results');
    Route::get('/registration-slip', [StudentController::class, 'registrationSlip'])->name('registration-slip');
    Route::get('/timetable', [StudentController::class, 'timetable'])->name('timetable');
    Route::get('/notifications', [StudentController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{notification}/read', [StudentController::class, 'markNotificationRead'])->name('notifications.read');
});

// ===== NOTIFICATIONS =====
Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
    Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
});

// ===== REPORTS =====
Route::middleware(['auth', 'role:super_admin,registrar'])->prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/student-course', [ReportController::class, 'studentCourseReport'])->name('student-course');
    Route::get('/enrollment', [ReportController::class, 'enrollmentReport'])->name('enrollment');
    Route::get('/academic-performance', [ReportController::class, 'academicPerformanceReport'])->name('academic-performance');
    Route::get('/gpa', [ReportController::class, 'gpaReport'])->name('gpa');
    Route::get('/lecturer-workload', [ReportController::class, 'lecturerWorkloadReport'])->name('lecturer-workload');
    Route::get('/export/{type}/csv', [ReportController::class, 'exportCsv'])->name('export.csv');
    Route::get('/export/student-course/pdf', [ReportController::class, 'exportStudentCoursePdf'])->name('export.student-course-pdf');
    Route::get('/export/enrollment/pdf', [ReportController::class, 'exportEnrollmentPdf'])->name('export.enrollment-pdf');
});

require __DIR__.'/auth.php';
