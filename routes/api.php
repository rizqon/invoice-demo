<?php

use App\Http\Controllers\InvoicePdfController;
use Illuminate\Support\Facades\Route;

Route::post('/invoices/{invoice}/pdf', InvoicePdfController::class);
