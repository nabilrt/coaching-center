<?php

use App\Http\Controllers\AcademicClassController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PublicResultController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RollController;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Locale switch (available everywhere).
Route::get('locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Public parent result portal (no login).
Route::get('result', [PublicResultController::class, 'form'])->name('public.result');
Route::post('result', [PublicResultController::class, 'lookup'])->name('public.result.lookup');

// Authentication.
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'show'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});
Route::post('logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Students (view).
    Route::middleware('can:students.view')->group(function () {
        Route::get('students', [StudentController::class, 'index'])->name('students.index');
        Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');
        Route::get('students/{student}/id-card', [StudentController::class, 'idCard'])->name('students.id_card');
    });

    // Students & admissions (manage) + roll assignment.
    Route::middleware('can:students.manage')->group(function () {
        Route::get('admissions/create', [AdmissionController::class, 'create'])->name('admissions.create');
        Route::post('admissions', [AdmissionController::class, 'store'])->name('admissions.store');
        Route::get('students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::get('rolls', [RollController::class, 'index'])->name('rolls.index');
        Route::post('rolls/auto', [RollController::class, 'auto'])->name('rolls.auto');
        Route::post('rolls/save', [RollController::class, 'save'])->name('rolls.save');
    });

    // Attendance.
    Route::middleware('can:attendance.manage')->group(function () {
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    });

    // Exams / quizzes + marks entry.
    Route::middleware('can:exams.manage')->group(function () {
        Route::get('exams', [ExamController::class, 'index'])->name('exams.index');
        Route::get('exams/create', [ExamController::class, 'create'])->name('exams.create');
        Route::post('exams', [ExamController::class, 'store'])->name('exams.store');
        Route::get('exams/{exam}', [ExamController::class, 'show'])->name('exams.show');
        Route::post('exams/{exam}/publish', [ExamController::class, 'togglePublish'])->name('exams.publish');
        Route::delete('exams/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');
        Route::get('exams/{exam}/marks', [MarkController::class, 'entry'])->name('marks.entry');
        Route::post('exams/{exam}/marks', [MarkController::class, 'store'])->name('marks.store');
        Route::post('exams/{exam}/marks/sms', [MarkController::class, 'sendSms'])->name('marks.sms');
    });

    // Class routine (view is read-only; manage adds/edits slots).
    Route::middleware('can:routines.view')->group(function () {
        Route::get('routines', [RoutineController::class, 'index'])->name('routines.index');
        Route::get('routines/print', [RoutineController::class, 'print'])->name('routines.print');
    });
    Route::middleware('can:routines.manage')->group(function () {
        Route::get('routines/create', [RoutineController::class, 'create'])->name('routines.create');
        Route::post('routines', [RoutineController::class, 'store'])->name('routines.store');
        Route::get('routines/{routine}/edit', [RoutineController::class, 'edit'])->name('routines.edit');
        Route::put('routines/{routine}', [RoutineController::class, 'update'])->name('routines.update');
        Route::delete('routines/{routine}', [RoutineController::class, 'destroy'])->name('routines.destroy');
    });

    // Report cards.
    Route::middleware('can:reportcards.view')->group(function () {
        Route::get('report-cards', [ReportCardController::class, 'index'])->name('reportcards.index');
        Route::get('exams/{exam}/merit-list', [ExamController::class, 'merit'])->name('exams.merit');
        Route::get('report-cards/exam/{exam}', [ReportCardController::class, 'exam'])->name('reportcards.exam');
        Route::get('report-cards/exam/{exam}/student/{student}', [ReportCardController::class, 'student'])->name('reportcards.student');
    });

    // SMS.
    Route::middleware('can:sms.manage')->group(function () {
        Route::get('sms/logs', [SmsController::class, 'logs'])->name('sms.logs');
        Route::get('sms/compose', [SmsController::class, 'compose'])->name('sms.compose');
        Route::post('sms/send', [SmsController::class, 'send'])->name('sms.send');
    });

    // Fees.
    Route::middleware('can:fees.manage')->group(function () {
        Route::get('fees', [FeeController::class, 'index'])->name('fees.index');
        Route::get('fees/create', [FeeController::class, 'create'])->name('fees.create');
        Route::post('fees', [FeeController::class, 'store'])->name('fees.store');
        Route::get('fees/generate', [FeeController::class, 'generateForm'])->name('fees.generate.form');
        Route::post('fees/generate', [FeeController::class, 'generate'])->name('fees.generate');
        Route::get('fees/{invoice}', [FeeController::class, 'show'])->name('fees.show');
        Route::delete('fees/{invoice}', [FeeController::class, 'destroy'])->name('fees.destroy');
        Route::post('fees/{invoice}/remind', [FeeController::class, 'remind'])->name('fees.remind');
        Route::post('fees-remind-all', [FeeController::class, 'remindAll'])->name('fees.remind_all');
    });

    // Payments.
    Route::middleware('can:payments.manage')->group(function () {
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/create/{invoice}', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('payments/{invoice}', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    });

    // Academic setup: classes / subjects / batches / grades.
    Route::middleware('can:academics.manage')->group(function () {
        Route::resource('classes', AcademicClassController::class)->except(['show'])
            ->parameters(['classes' => 'class']);
        Route::resource('subjects', SubjectController::class)->except(['show']);
        Route::resource('batches', BatchController::class)->except(['show']);
        Route::get('grades', [GradeController::class, 'index'])->name('grades.index');
        Route::post('grades', [GradeController::class, 'store'])->name('grades.store');
        Route::put('grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
        Route::delete('grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');
    });

    // Teachers.
    Route::middleware('can:teachers.manage')->group(function () {
        Route::resource('teachers', TeacherController::class)->except(['show']);
    });

    // Users.
    Route::middleware('can:users.manage')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Roles & permissions.
    Route::middleware('can:roles.manage')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show']);
    });

    // Settings & branding.
    Route::middleware('can:settings.manage')->group(function () {
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('settings/branding', [SettingController::class, 'updateBranding'])->name('settings.branding');
        Route::post('settings/sms', [SettingController::class, 'updateSms'])->name('settings.sms');
    });

    // Backup & restore.
    Route::middleware('can:backups.manage')->group(function () {
        Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('backups', [BackupController::class, 'store'])->name('backups.store');
        Route::get('backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
        Route::post('backups/{backup}/restore', [BackupController::class, 'restore'])->name('backups.restore');
        Route::post('backups-restore-upload', [BackupController::class, 'restoreUpload'])->name('backups.restore_upload');
        Route::delete('backups/{backup}', [BackupController::class, 'destroy'])->name('backups.destroy');
    });
});
