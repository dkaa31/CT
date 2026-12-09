<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        return view('admin.dashboard', compact('totalMahasiswa'));
    }

    public function mahasiswa()
    {
        $mahasiswaList = User::where('role', 'mahasiswa')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.mahasiswa', compact('mahasiswaList'));
    }
}
