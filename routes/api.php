<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\PaketController;
use App\Http\Controllers\Api\WilayahController;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\InvoiceController;
use App\Exports\PelangganExport;
use Maatwebsite\Excel\Facades\Excel;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('paket-internet', PaketController::class);
Route::apiResource('wilayah', WilayahController::class);
Route::apiResource('/pelanggan', PelangganController::class);
Route::get('/export-pelanggan', [PelangganController::class, 'export']);
Route::post('/import-pelanggan', [PelangganController::class, 'import']);
Route::get('/invoice', [InvoiceController::class, 'index']);
Route::post('/invoice', [InvoiceController::class, 'store']);
Route::get('/payment/{id}/pdf', [InvoiceController::class, 'cetakStruk']);
Route::post('/invoice/{id}/bayar', [InvoiceController::class, 'bayar']);
Route::delete('/invoice/{id}', [InvoiceController::class, 'destroy']);
Route::get('/invoice/{id}/pdf', [InvoiceController::class, 'cetakPdf']);
Route::get('/invoice/{id}', [InvoiceController::class, 'show']);
Route::put('/invoice/{id}/update-nominal', [InvoiceController::class, 'updateNominal']);
Route::post('/invoice/generate', [InvoiceController::class, 'generate']);

Route::get('/export-pelanggan', function () {
    return Excel::download(new PelangganExport, 'pelanggan.xlsx');
});




