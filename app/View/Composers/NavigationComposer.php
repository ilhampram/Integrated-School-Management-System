<?php

namespace App\View\Composers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class NavigationComposer
{
    public function compose(View $view): void
    {
        $roleDetails = match (Auth::user()->role) {
            'admin' => [
                'label' => 'Administrator',
                'menu' => 'Ringkasan admin',
                'items' => [
                    ['label' => 'Pengguna', 'route' => 'admin.users.index'],
                    ['label' => 'Kelas', 'route' => 'admin.classes.index'],
                    ['label' => 'Mata pelajaran', 'route' => 'admin.subjects.index'],
                    ['label' => 'Jadwal', 'route' => 'admin.schedules.index'],
                ],
            ],
            'guru' => [
                'label' => 'Guru',
                'menu' => 'Ringkasan guru',
                'items' => [
                    ['label' => 'Jadwal mengajar', 'route' => 'guru.dashboard'],
                ],
            ],
            'siswa' => [
                'label' => 'Siswa',
                'menu' => 'Ringkasan siswa',
                'items' => [
                    ['label' => 'Study planner', 'route' => 'siswa.dashboard'],
                    ['label' => 'Nilai dan presensi', 'route' => 'siswa.report'],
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
