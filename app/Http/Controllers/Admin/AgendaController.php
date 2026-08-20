<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        return view('admin.agenda', compact('setting'));
    }

    public function create(): View
    {
        $setting = setting::first();

        return view('admin.agenda-form', compact('setting'));
    }
}

