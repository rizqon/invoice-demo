<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Spatie\Browsershot\Browsershot;

class InvoicePdfController extends Controller
{
    public function __invoke(Request $request, Invoice $invoice)
    {
        $html = view('invoice', ['invoice' => $invoice])->render();

        // Demo bug: "paper" is passed to Chrome unvalidated; an unknown format makes Browsershot throw.
        $pdf = Browsershot::html($html)
            ->setChromePath(config('services.browsershot.chrome'))
            ->setNodeModulePath(base_path('node_modules'))
            ->noSandbox() // php-fpm runs as www-data; Ubuntu 24.04 blocks Chrome's userns sandbox
            ->setEnvironmentOptions(['HOME' => storage_path('app/chrome'), 'XDG_CONFIG_HOME' => storage_path('app/chrome'), 'XDG_CACHE_HOME' => storage_path('app/chrome')])
            ->format($request->input('paper', 'A4'))
            ->pdf();

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$invoice->number}.pdf\"",
        ]);
    }
}
