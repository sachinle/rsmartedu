<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Admission 2026-27 landing page: a standalone page (its own Bootstrap
 * styles, no site header or footer), as on the original site.
 */
class AdmissionController extends Controller
{
    public function __invoke(): View
    {
        return view('admission.index');
    }
}
