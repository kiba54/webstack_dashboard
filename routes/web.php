<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Admin\MarketerController;
use App\Http\Controllers\Admin\StudentResultController;
use App\Http\Controllers\Admin\MarketerApprovalController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\StudentApprovalController;
use App\Http\Controllers\UserController;



use App\Http\Controllers\Tutor\TutorDashboardController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\StudentPaymentController;

use App\Http\Controllers\Marketer\DashboardController;
use App\Http\Controllers\Marketer\ReferralController;

// 🚪 Landing Page
Route::get('/', fn () => view('welcome'));

// 🔐 Auth
Auth::routes();

// 🏠 Fallback after login
Route::get('/home', [HomeController::class, 'index'])->name('home');

// 📥 Payment Upload & Approval Waiting
Route::middleware(['auth'])->group(function () {
    Route::get('/upload-payment', [StudentPaymentController::class, 'showPaymentForm'])->name('payment.form');
    Route::post('/upload-payment', [StudentPaymentController::class, 'submitPaymentProof'])->name('payment.submit');
    Route::get('/pending-approval', [StudentPaymentController::class, 'pendingApproval'])->name('payment.pending');

    // Blade fallback views
    Route::view('/waiting-approval', 'auth.waiting-approval')->name('waiting.approval');
});

// 🛠️ Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class)->except(['show']);
    Route::resource('tutors', TutorController::class)->except(['show']);
    Route::resource('marketers', MarketerController::class)->except(['show']);

    // Results
    Route::get('/student-results', [StudentResultController::class, 'index'])->name('student-results.index');
    Route::get('/student-results/{id}', [StudentResultController::class, 'show'])->name('student-results.show');
    Route::post('/student-results/{id}/upload-certificate', [StudentResultController::class, 'uploadCertificate'])->name('student-results.upload-certificate');

    // Marketer Approval
    Route::get('/approve-marketers', [MarketerApprovalController::class, 'index'])->name('marketers.pending');
    Route::put('/approve-marketer/{id}', [MarketerApprovalController::class, 'approve'])->name('approve.marketer');

    // Bank Details
    Route::get('/bank-account', [BankAccountController::class, 'index'])->name('bank_account.index');
    Route::post('/bank-account', [BankAccountController::class, 'store'])->name('bank_account.store');

    // Student Approval
    Route::get('/students/pending', [StudentApprovalController::class, 'index'])->name('students.pending');
    Route::get('/students/{id}/proof', [StudentApprovalController::class, 'previewProof'])->name('students.previewProof');
    Route::post('/students/{id}/approve', [StudentApprovalController::class, 'approve'])->name('students.approve');
});




// 👨‍🏫 Tutor Routes
Route::middleware(['auth', 'role:tutor'])->prefix('tutor')->name('tutor.')->group(function () {
    Route::get('/dashboard', [TutorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/students', [TutorDashboardController::class, 'viewStudents'])->name('students');

    // Course Materials
    Route::get('/materials', [TutorDashboardController::class, 'viewMaterials'])->name('materials');
    Route::get('/materials/create', [TutorDashboardController::class, 'addMaterialForm'])->name('materials.create');
    Route::post('/materials', [TutorDashboardController::class, 'storeMaterial'])->name('materials.store');
    Route::get('/materials/{material}/edit', [TutorDashboardController::class, 'editMaterial'])->name('materials.edit');
    Route::put('/materials/{material}', [TutorDashboardController::class, 'updateMaterial'])->name('materials.update');
    Route::delete('/materials/{material}', [TutorDashboardController::class, 'deleteMaterial'])->name('materials.delete');

    // Exams
    Route::get('/materials/{material}/exam/create', [TutorDashboardController::class, 'createExam'])->name('exams.create');
    Route::post('/materials/{material}/exam', [TutorDashboardController::class, 'storeExam'])->name('exams.store');

    // Exam Questions
    Route::prefix('exams')->name('exams.questions.')->group(function () {
        Route::get('{examId}/questions', [TutorDashboardController::class, 'listQuestions'])->name('index');
        Route::get('questions/{questionId}/edit', [TutorDashboardController::class, 'editQuestion'])->name('edit');
        Route::put('questions/{questionId}', [TutorDashboardController::class, 'updateQuestion'])->name('update');
        Route::delete('questions/{questionId}', [TutorDashboardController::class, 'deleteQuestion'])->name('delete');
    });
});

// 🎓 Student Routes
Route::middleware(['auth', 'role:student', 'student.approved'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/score', [StudentDashboardController::class, 'viewScore'])->name('view.score');
    Route::get('/download-certificate', [StudentDashboardController::class, 'downloadCertificate'])->name('download.certificate');
    Route::get('/exam/{examId}/take', [StudentDashboardController::class, 'takeExam'])->name('take.exam');
    Route::post('/exam/{examId}/submit', [StudentDashboardController::class, 'submitExam'])->name('submit.exam');
});

// 💼 Marketer Routes
Route::middleware(['auth', 'role:marketer', 'marketer.approved'])->prefix('marketer')->name('marketer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/referrals', [ReferralController::class, 'index'])->name('referrals.index');
});


// users

Route::get('/user/about', [App\Http\Controllers\UserController::class, 'about'])->name('user.about');
Route::get('/user/contact', [UserController::class, 'contact'])->name('user.contact');
Route::get('/user/digital-skills-training', [UserController::class, 'digitalSkills'])->name('user.digital-skills');
Route::get('/user/web-development', [UserController::class, 'webDevelopment'])->name('user.web-development');
Route::get('/user/co-working-space', [UserController::class, 'coWorkingSpace'])->name('user.co-working-space');
Route::get('/user/news', [UserController::class, 'news'])->name('user.news');

