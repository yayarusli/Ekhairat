<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AjkRegisterController;
use App\Http\Controllers\AjkApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AjkStatusController;
use App\Http\Controllers\AjkDashboardController;
use App\Http\Controllers\PofileController;
use App\Http\Controllers\AjkSetupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TuntutanController;
use App\Http\Controllers\ApproveTuntutanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AjkProfileController;
use App\Http\Controllers\UserApprovalController;
use App\Http\Controllers\TanggunganController;

Route::get('/', function () {
    return redirect()->route('public');
});

// terus load view tanpa controller
Route::get('/public', function () {
    return view('public');
})->name('public');

Route::get('/pilihan', function () { 
    return view('pic.option');
})->name('pilihan');

// REGISTER PAGE
Route::get('/ajk/register', [AjkRegisterController::class, 'showForm'])->name('ajk.register');
Route::post('/register/complete', [AjkRegisterController::class, 'completeRegistration'])->name('ajk.complete');

Route::get('/user/register', [RegisterController::class, 'showform'])->name('ahliregister');
Route::post('/userregister', [RegisterController::class, 'store'])->name('user.register');

// AUTH ROUTES
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// REGISTER AHLI KARIAH
Route::get('/get-hargakhairat/{masjid}', [RegisterController::class, 'getHargaKhairat']);


// DEPENDENT DROPDOWN AJAX ROUTES
Route::get('/get-bandar/{negeri}', [RegisterController::class, 'getBandar']);
Route::get('/get-kariah/{bandar}', [RegisterController::class, 'getKariah']);
Route::get('/get-poskod/{bandar}', [RegisterController::class, 'getPoskod']);
Route::get('/get-masjid/{kariah}', [RegisterController::class, 'getMasjid']);

// CHECK STATUS
Route::get('/checkstatus', [AjkStatusController::class, 'index'])->name('check.status');
Route::post('/checkstatus', [AjkStatusController::class, 'check'])->name('status.check');

// FORGOT PASSWORD
Route::get('/forgot-password', [AuthController::class, 'showEmailForm']);
Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);
Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('password.reset')->middleware('signed');
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// ADMIN ROUTES
Route::get('/admin/dashboard', [AjkApprovalController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/list-masjid', [AjkApprovalController::class, 'listMasjid'])->name('admin.list.masjid');
    Route::get('/admin/utama', function () {
        return view('admin.utama');
    })->name('adminutama');
    
Route::get('/admin/view/{id}', [AjkApprovalController::class, 'view'])->name('admin.view');
Route::post('/admin/approve-register/{id}', [AjkApprovalController::class, 'approveRegister'])->name('admin.approve.register');
Route::post('/admin/reject/{id}', [AjkApprovalController::class, 'reject'])->name('admin.reject');
Route::get('/details/{id}', [AjkApprovalController::class, 'details'])->name('admin.details');

Route::get('/user-approval', [UserApprovalController::class, 'index'])->name('admin.user');
Route::get('/user-approval/{id}', [UserApprovalController::class, 'show'])->name('user.view');
Route::put('/admin/user/{id}/approve', [UserApprovalController::class, 'approve'])->name('user.approve');
Route::put('/admin/user/{id}/reject', [UserApprovalController::class, 'reject'])->name('user.reject');

// ============== AJK ROUTES (REQUIRES AUTH) ==============
Route::middleware(['auth'])->group(function () {
    // DASHBOARD
    Route::get('/pic/dashboard', [AjkDashboardController::class, 'dashboard'])->name('pic.dashboard');
    
    // SETUP
    Route::get('/ajk/setup', [AjkSetupController::class, 'index'])->name('ajk.setup');
    Route::post('/ajk/setup', [AjkSetupController::class, 'store'])->name('ajk.setup.store');
    
    // MEMBERS
    Route::get('/senaraiahli', [AjkDashboardController::class, 'index'])->name('senariahli');
    Route::get('/list', [AjkDashboardController::class, 'index'])->name('khairat.list');
    Route::get('/butiran/{id}', [AjkDashboardController::class, 'butiranAhli'])->name('butiran.ahli');
    Route::get('/pic/IDlist', function () {return view('pic.members'); })->name('pic.members');
    
    // CLAIMS (TUNTUTAN)
    Route::get('/ajk/tuntutan', [ApproveTuntutanController::class, 'index'])->name('tuntut');
    Route::get('/ajk/keluarga/{user}',[ApproveTuntutanController::class, 'show'])->name('ajk.keluarga');
    Route::get('/ajk/tuntutan/{id}',[ApproveTuntutanController::class, 'showForm'])->name('ajk.approve');
    Route::put('/ajk/tuntutan/{id}/update',[ApproveTuntutanController::class, 'update'])->name('ajk.update');
    Route::put('/ajk/pembayaran/{id}',[PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::get('/manual/{id}', [TuntutanController::class, 'manualForm'])->name('khairat.manual');
    
    // ========== PACKAGE & SUBSCRIPTION ROUTES ==========
    Route::get('/pic/pakej', [PackageController::class, 'index'])->name('package.index');
    Route::get('/pic/pakej/{package}', [PackageController::class, 'selectPackage'])->name('packages.select');
    Route::get('/payment/basic', function () {return view('payment.basic');})->name('payment.basic');
    Route::get('/payment/premium', function () {return view('payment.premium');})->name('payment.premium');
    Route::post('/pic/bayar/proses', [PackageController::class, 'processPayment'])->name('payment.process');
    Route::get('/pic/bayar/berjaya', [PackageController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/pic/bayar/gagal', [PackageController::class, 'paymentFailed'])->name('payment.failed');
    Route::get('/api/subscription/check', [PackageController::class, 'checkSubscription'])->name('api.subscription.check');
    
    // PROFILE
   Route::get('/ajk/profile', [AjkProfileController::class, 'index'])
        ->name('ajk.profile');

    // Route::post('/ajk/profile', [AjkProfileController::class, 'update'])
    //     ->name('ajk.profile.update');
    
    // REPORTS
    Route::get('/laporanahli', function () {
        return view('kariah.laporan');
    })->name('laporanahli');
    
    // PAYMENT/FINANCE
    Route::get('/yuran', function () {
        return view('payment.yuran');
    })->name('yuran');
    Route::get('/finance', function () {
        return view('payment.duit');
    })->name('finance');
    Route::get('/report', function () {
        return view('payment.report');
    })->name('report');
    
    // TEST ROUTES
    Route::get('/fam2', function () {
        return view('test.fam1testt');
    })->name('fam2');
    Route::get('/fam3', function () {
        return view('test.test3');
    })->name('fam3');

    //user

    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/ahli-keluarga', [UserController::class, 'Keluarga'])->name('ahlikeluarga');
});

// ============== USER ROUTES (AHLI KARIAH) ==============
Route::middleware(['auth:web'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/ahliKeluarga', [UserController::class, 'Keluarga'])->name('ahlikeluarga');
    Route::get('/tanggungan/create', [TanggunganController::class, 'create'])->name('tanggungan.create');
    Route::post('/tanggungan', [TanggunganController::class, 'store'])->name('tanggungan.store');
    // TUNTUTAN ROUTES
    Route::get('/tuntutan/borang/{ahli_id}', [TuntutanController::class, 'modalForm'])->name('tuntutan.form');
    Route::post('/tuntutan/store', [TuntutanController::class, 'store'])->name('tuntutan.store');
    Route::get('/tuntutan/{tuntutan}', [TuntutanController::class, 'show'])->name('tuntutan.show');
    Route::put('/tuntutan/{tuntutan}', [TuntutanController::class, 'update'])->name('tuntutan.update');
    Route::get('/tuntutankhairat', [DashboardController::class, 'tuntut'])->name('user.rekodtuntut');


});

// ============== STAFF ROUTES ==============
Route::middleware(['auth:staff'])->group(function () {
    // BAHAGIAN ADMIN
});
Route::get('/debug-keluarga', [UserController::class, 'Keluarga']);
