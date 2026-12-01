<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render the Phase 1 foundation homepage shell.
     */
    public function __invoke(): View
    {
        return view('pages.home');
    }
}
