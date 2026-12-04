<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\CompanyProfile;
use App\Models\Article;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlahStartup = Startup::count();
        $jumlahProfil = CompanyProfile::count();
        $jumlahArtikel = Article::count();

        return view('admin.dashboard', compact(
            'jumlahStartup',
            'jumlahProfil',
            'jumlahArtikel'
        ));
    }
}