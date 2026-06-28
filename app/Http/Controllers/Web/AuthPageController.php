<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AuthPageController extends Controller
{
    public function login(): View
    {
        return view('welcome', ['authMode' => 'login']);
    }

    public function register(): View
    {
        return view('welcome', ['authMode' => 'register']);
    }
}
