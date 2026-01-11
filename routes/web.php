<?php

use Illuminate\Support\Facades\Route;
use App\Exports\PaymentsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\BookingController;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Payment;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect('/booking');
});

Route::get('/booking', [BookingController::class, 'create']);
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