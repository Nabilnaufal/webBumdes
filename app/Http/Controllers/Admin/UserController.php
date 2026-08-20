<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\setting;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        return view('admin.users', compact('setting'));
    }

    public function create(): View
    {
        $setting = setting::first();

        return view('admin.user-form', compact('setting'));
    }
}

