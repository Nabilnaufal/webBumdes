<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        return view('index', compact('setting'));
    }
}

