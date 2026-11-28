<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class TouristController extends Controller
{
    public function index()
    {
        $tourists = User::where('role', 'tourist')
            ->latest()
            ->get();

        return view('admin.tourists.index', compact('tourists'));
    }

    public function destroy(User $user)
    {
        if ($user->role === 'tourist') {
            $user->delete();
        }

        return back()->with('success', 'Akun tourist berhasil dihapus.');
    }
}