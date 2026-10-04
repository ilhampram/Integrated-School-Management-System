<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirectToRole(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->role.'.dashboard');
    }

    public function index(Request $request): View
    {
        $roleLabel = match ($request->user()->role) {
            'admin' => 'Administrator',
            'guru' => 'Guru',
            'siswa' => 'Siswa',
        };

        return view('dashboard.index', compact('roleLabel'));
    }
}
