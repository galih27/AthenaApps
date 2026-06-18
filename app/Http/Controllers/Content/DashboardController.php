<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // Jika ada data yang perlu dikirim ke view, tambahkan di sini
        // Contoh: $data = ...;
        // return view('content.dashboard', compact('data'));

        return view('content.dashboard');
    }
}
