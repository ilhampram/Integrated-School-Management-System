<?php

namespace App\View\Composers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class NavigationComposer
{
    public function compose(View $view): void
    {
        $role = Auth::user()?->role ?? 'siswa';

        $roleDetails = match ($role) {
            'admin' => [
                'label' => 'Administrator',
                'menu' => 'Ringkasan admin',
                'items' => [
                    ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'users'],
                    ['label' => 'Kelas', 'route' => 'admin.classes.index', 'active' => 'admin.classes.*', 'icon' => 'classes'],
                    ['label' => 'Mata pelajaran', 'route' => 'admin.subjects.index', 'active' => 'admin.subjects.*', 'icon' => 'subjects'],
                    ['label' => 'Jadwal pelajaran', 'route' => 'admin.schedules.index', 'active' => 'admin.schedules.*', 'icon' => 'schedules'],
                ],
            ],
            'guru' => [
                'label' => 'Guru',
                'menu' => 'Jadwal mengajar',
                'icon' => 'teaching',
                'items' => [],
            ],
            default => [
                'label' => 'Siswa',
                'menu' => 'Study planner',
                'icon' => 'planner',
                'items' => [
                    ['label' => 'Nilai dan presensi', 'route' => 'siswa.report', 'active' => 'siswa.report', 'icon' => 'report'],
                ],
            ],
        };

        $view->with([
            'roleLabel' => $roleDetails['label'],
            'navigationLabel' => $roleDetails['menu'],
            'navigationIcon' => $roleDetails['icon'] ?? 'home',
            'navigationItems' => $roleDetails['items'],
        ]);
    }
}
