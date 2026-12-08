
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceHistoryExportController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\GuruAttendanceController;

use App\Models\Student;
use App\Models\UserRole;
use App\Models\Extracurricular;
use App\Models\Attendance;


// ==========================================
// LOGIN DAN LOGOUT
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ==========================================
// DASHBOARD ADMIN
// ==========================================

Route::get('/admin/dashboard', function () {

    // Total siswa
    $totalSiswa = Student::count();

    // Total guru (guru ekskul dan wali kelas)
    // Satu akun dihitung satu kali meskipun memiliki dua role
    $totalGuru = UserRole::whereIn('role', [
        'guru_eksku',
        'wali_kelas'
    ])
        ->distinct()
        ->count('user_id');

    // Total ekstrakurikuler
    $totalEkskul = Extracurricular::count();

    // Total kehadiran
    $totalKehadiran = Attendance::count();

    return view('admin.dashboard', compact(
        'totalSiswa',
        'totalGuru',
        'totalEkskul',
        'totalKehadiran'
    ));

})->middleware('auth')->name('admin.dashboard');


// ==========================================
// DASHBOARD GURU EKSKUL
// ==========================================

Route::get('/guru/dashboard', [GuruController::class, 'dashboard'])
    ->middleware('auth')
    ->name('guru.dashboard');

Route::post('/guru/attendance', [GuruAttendanceController::class, 'store'])
    ->middleware('auth')
    ->name('guru.attendance.store');


Route::post('/guru/attendance/{id}/validate', [
    GuruAttendanceController::class,
    'validateAbsence'
])
    ->middleware('auth')
    ->name('guru.attendance.validate');



// ==========================================
// DASHBOARD WALI KELAS
// ==========================================

Route::get('/wali-kelas/dashboard', [WaliKelasController::class, 'dashboard'])
    ->middleware('auth')
    ->name('wali-kelas.dashboard');


// ==========================================
// VALIDASI WALI KELAS
// ==========================================

Route::get('/wali-kelas/validations', [ValidationController::class, 'waliIndex'])
    ->middleware('auth')
    ->name('wali-kelas.validations.index');

Route::get('/wali-kelas/validations/history', [ValidationController::class, 'waliHistory'])
    ->middleware('auth')
    ->name('wali-kelas.validations.history');

Route::post('/wali-kelas/validations/{id}/approve', [ValidationController::class, 'waliApprove'])
    ->middleware('auth')
    ->name('wali-kelas.validations.approve');

Route::post('/wali-kelas/validations/{id}/reject', [ValidationController::class, 'waliReject'])
    ->middleware('auth')
    ->name('wali-kelas.validations.reject');


// ==========================================
// DATA SISWA
// ==========================================

Route::get('/admin/students', [StudentController::class, 'index'])
    ->middleware('auth')
    ->name('admin.students.index');

Route::get('/admin/students/create', [StudentController::class, 'create'])
    ->middleware('auth')
    ->name('admin.students.create');

Route::post('/admin/students', [StudentController::class, 'store'])
    ->middleware('auth')
    ->name('admin.students.store');

Route::get('/admin/students/{student}/edit', [StudentController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.students.edit');

Route::put('/admin/students/{student}', [StudentController::class, 'update'])
    ->middleware('auth')
    ->name('admin.students.update');

Route::delete('/admin/students/{student}', [StudentController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.students.destroy');


// ==========================================
// DATA KELAS
// ==========================================

Route::get('/admin/classes', [ClassController::class, 'index'])
    ->middleware('auth')
    ->name('admin.classes.index');

Route::get('/admin/classes/create', [ClassController::class, 'create'])
    ->middleware('auth')
    ->name('admin.classes.create');

Route::post('/admin/classes', [ClassController::class, 'store'])
    ->middleware('auth')
    ->name('admin.classes.store');

Route::get('/admin/classes/{class}/edit', [ClassController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.classes.edit');

Route::put('/admin/classes/{class}', [ClassController::class, 'update'])
    ->middleware('auth')
    ->name('admin.classes.update');

Route::delete('/admin/classes/{class}', [ClassController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.classes.destroy');


// ==========================================
// DATA EKSTRAKURIKULER
// ==========================================

Route::get('/admin/extracurriculars', [ExtracurricularController::class, 'index'])
    ->middleware('auth')
    ->name('admin.extracurriculars.index');

Route::get('/admin/extracurriculars/create', [ExtracurricularController::class, 'create'])
    ->middleware('auth')
    ->name('admin.extracurriculars.create');

Route::post('/admin/extracurriculars', [ExtracurricularController::class, 'store'])
    ->middleware('auth')
    ->name('admin.extracurriculars.store');

Route::get('/admin/extracurriculars/{extracurricular}/edit', [ExtracurricularController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.extracurriculars.edit');

Route::put('/admin/extracurriculars/{extracurricular}', [ExtracurricularController::class, 'update'])
    ->middleware('auth')
    ->name('admin.extracurriculars.update');

Route::delete('/admin/extracurriculars/{extracurricular}', [ExtracurricularController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.extracurriculars.destroy');


// ==========================================
// DATA PENGGUNA
// ==========================================

Route::get('/admin/users', [UserController::class, 'index'])
    ->middleware('auth')
    ->name('admin.users.index');

Route::get('/admin/users/create', [UserController::class, 'create'])
    ->middleware('auth')
    ->name('admin.users.create');

Route::post('/admin/users', [UserController::class, 'store'])
    ->middleware('auth')
    ->name('admin.users.store');

Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.users.edit');

Route::put('/admin/users/{id}', [UserController::class, 'update'])
    ->middleware('auth')
    ->name('admin.users.update');

Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.users.destroy');


// ==========================================
// DATA KEHADIRAN ADMIN
// ==========================================

Route::get('/admin/attendances', [AttendanceController::class, 'index'])
    ->middleware('auth')
    ->name('admin.attendances.index');

Route::get('/admin/attendances/create', [AttendanceController::class, 'create'])
    ->middleware('auth')
    ->name('admin.attendances.create');

Route::post('/admin/attendances', [AttendanceController::class, 'store'])
    ->middleware('auth')
    ->name('admin.attendances.store');

Route::get('/admin/attendances/{id}/edit', [AttendanceController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.attendances.edit');

Route::put('/admin/attendances/{id}', [AttendanceController::class, 'update'])
    ->middleware('auth')
    ->name('admin.attendances.update');

Route::delete('/admin/attendances/{id}', [AttendanceController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.attendances.destroy');


// ==========================================
// VALIDASI ADMIN
// ==========================================

Route::get('/admin/validations', [ValidationController::class, 'index'])
    ->middleware('auth')
    ->name('admin.validations.index');

Route::get('/admin/validations/history', [ValidationController::class, 'history'])
    ->middleware('auth')
    ->name('admin.validations.history');

Route::get('/admin/validations/history/export', [AttendanceHistoryExportController::class, 'export'])
    ->middleware('auth')
    ->name('admin.validations.history.export');

Route::post('/admin/validations/{id}/approve', [ValidationController::class, 'approve'])
    ->middleware('auth')
    ->name('admin.validations.approve');

Route::post('/admin/validations/{id}/reject', [ValidationController::class, 'reject'])
    ->middleware('auth')
    ->name('admin.validations.reject');
