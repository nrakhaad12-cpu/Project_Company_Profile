<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\Http\Request;

class StartupController extends Controller
{
    public function index(Request $request)
    {
        $query = Startup::query();

        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kota', 'like', "%{$search}%"); 
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $startups = $query->orderBy('nama')->get();

        $kategoris = Startup::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('welcome', compact('startups', 'kategoris'));
    }

    public function show(Startup $startup)
    {
        return view('startups.show', compact('startup'));
    }
}


