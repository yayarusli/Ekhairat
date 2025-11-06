<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return redirect()->route('public');
});

// terus load view tanpa controller
Route::get('/public', function () {
    return view('public');
})->name('public');

//REGISTER PAGE
Route::get('/ajk/register', function () {
    return view('register.ajk');
})->name('pic.register');


// terus load view tanpa controller
Route::get('/pic/dashboard', function () {
    return view('pic.dashboard');
})->name('pic.dashboard');

//AJK
Route::get('/pic/IDlist', function () {
    return view('pic.members'); 
})->name('pic.members');

//PROFILE AJK
Route::get('/pic/profile', function () {
    return view('pic.profile'); 
})->name('pic.profile');

Route::get('/pic/editprofile', function () {
    return view('pic.edit'); 
})->name('pic.edit');

//EVENT

Route::get('/pic/events/add', function () {
    return view('event.addevent');
})->name('pic.events.add');


//MEMBERS AHLI KARIAH
Route::get('/senaraiahli', function () {
    return view('kariah.senarai');
})->name('senariahli');

Route::get('/list', function () {
    return view('khairat.list');
})->name('list');

Route::get('/laporanahli', function () {
    return view('kariah.laporan');
})->name('list');




//TEST

Route::get('/fam1', function () {
    return view('test.fam1');
})->name('fam1');

//KEWANGAN THINGZZ
Route::get('/finance', function () {
    return view('payment.duit');
})->name('finance');

Route::get('/report', function () {
    return view('payment.report');
})->name('report');




// tambah route untuk add member (dummy)
Route::get('/pic/members/create', function () {
    return view('pic.addmember');
})->name('pic.members.create');

Route::post('/pic/members', function () {
    return redirect()->route('pic.members.create')
                     ->with('success', 'Ahli baru berjaya ditambah (dummy mode).');
})->name('pic.members.store');

// List ketua ahli
Route::get('/pic/members', function () {
    return view('pic.listmember');
})->name('pic.members.list');

// Senarai tanggungan untuk ketua ahli tertentu
Route::get('/pic/members/{id}/dependants', function ($id) {
    return view('pic.dependants', ['id' => $id]);
})->name('pic.members.dependants');

Route::get('/pic/members/dependants2', function () {
    return view('pic.dependents2');
})->name('pic.dependents2');



//approval
Route::get('/pic/payments', function () {
    return view('payment.approval');
})->name('payment.approval');

Route::get('/payment/fundreport', function () {
    return view('payment.fundreport');
})->name('payment.fundreport');

// PIC - Khairat Requests (Dummy)
Route::get('/pic/khairat/requests', function () {
    return view('khairat.khairatquest');
})->name('pic.khairat.requests');


Route::get('/pic/members/claim2', function () {
    return view('khairat.claim2');
})->name('pic.members.claim');

Route::get('/pic/members/claim', function () {
    return view('khairat.claim');
})->name('pic.members.claim');


