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
                'menu' => 'Ringkasan guru',
                'items' => [
                    ['label' => 'Jadwal mengajar', 'route' => 'guru.dashboard', 'active' => 'guru.*', 'icon' => 'teaching'],
                ],
            ],
            default => [
                'label' => 'Siswa',
                'menu' => 'Ringkasan siswa',
                'items' => [
                    ['label' => 'Study planner', 'route' => 'siswa.dashboard', 'active' => 'siswa.dashboard', 'icon' => 'planner'],
                    ['label' => 'Nilai dan presensi', 'route' => 'siswa.report', 'active' => 'siswa.report', 'icon' => 'report'],
                ],
            ],
        };

        $view->with([
            'roleLabel' => $roleDetails['label'],
            'navigationLabel' => $roleDetails['menu'],
            'navigationItems' => $roleDetails['items'],
        ]);
    }
}
