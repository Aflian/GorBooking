<?php

use App\Models\Payment;
use App\Exports\PaymentsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',[HomeController::class,'home'])->name('home');

Route::get('/booking', [BookingController::class, 'create'])->name('book');
Route::post('/booking', [BookingController::class, 'store']);
Route::get('/payment/{code}', [BookingController::class, 'payment'])->name('booking.payment');

Route::get('/admin/export/excel', function () {
    return Excel::download(new PaymentsExport, 'laporan-transaksi.xlsx');
})->middleware('auth');

Route::get('/admin/export/pdf', function () {
    $payments = Payment::with('booking.court')
        ->where('payment_status', 'lunas')
        ->get();

    $pdf = Pdf::loadView('reports.transactions-pdf', compact('payments'));
    return $pdf->download('laporan-transaksi.pdf');
})->middleware('auth');