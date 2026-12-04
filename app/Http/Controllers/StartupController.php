<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\CompanyProfile;
use App\Models\Article;
use Illuminate\Http\Request;

class StartupController extends Controller
{
    public function index(Request $request)
    {
        $query = Startup::query();

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('kota', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $startups = $query->orderBy('nama')->get();

        $kategoris = Startup::query()
            ->select('kategori')
            ->whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $profile = CompanyProfile::latest()->first();

        $articles = Article::latest()
            ->take(3)
            ->get();

        return view('welcome', compact(
            'startups',
            'kategoris',
            'profile',
            'articles'
        ));
    }

    public function show(Startup $startup)
    {
        return view('startups.show', compact('startup'));
    }
}


