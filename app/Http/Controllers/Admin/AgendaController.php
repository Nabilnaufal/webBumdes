<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        return view('admin.agenda');
    }

    public function create(): View
    {
        return view('admin.agenda-form');
    }
}
