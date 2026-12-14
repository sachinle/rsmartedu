<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Homepage (/): views/home/index.blade.php and its sections in views/home/partials.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home.index');
    }
}
