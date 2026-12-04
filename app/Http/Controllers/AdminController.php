<?php

namespace App\Http\Controllers;

use App\Models\Startup;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlahStartup = Startup::count();

        return view('admin.dashboard', compact('jumlahStartup'));
    }
}