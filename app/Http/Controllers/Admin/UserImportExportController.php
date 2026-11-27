<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserImportExportController extends Controller
{
    // ── Import ────────────────────────────────────────────────────────────────

    public function importForm(): View
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.users.import', compact('classes'));
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'role' => ['required', 'in:guru,siswa'],
            'class_id' => ['nullable', 'required_if:role,siswa', 'integer', 'exists:classes,id'],
        ]);

        $role = $request->input('role');
        $classId = $role === 'siswa' ? $request->input('class_id') : null;

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        // Skip header row
        $header = fgetcsv($handle);
        if ($header === false) {
            return back()->withErrors(['file' => 'File CSV kosong.']);
        }

        $header = array_map('strtolower', array_map('trim', $header));
        $nameCol = array_search('name', $header, true);
        $emailCol = array_search('email', $header, true);
        $passwordCol = array_search('password', $header, true);

        if ($nameCol === false || $emailCol === false) {
            fclose($handle);

            return back()->withErrors(['file' => 'Kolom "name" dan "email" wajib ada di header CSV.']);
        }

        $created = 0;
        $skipped = 0;
        $row = 1;

        while (($line = fgetcsv($handle)) !== false) {
            $row++;
            $name = isset($line[$nameCol]) ? trim($line[$nameCol]) : '';
            $email = isset($line[$emailCol]) ? strtolower(trim($line[$emailCol])) : '';

            if ($name === '' || $email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;

                continue;
            }

            if (User::where('email', $email)->exists()) {
                $skipped++;

                continue;
            }

            // Use provided password or generate a default one (name + last 4 email chars)
            $rawPassword = ($passwordCol !== false && isset($line[$passwordCol]) && trim($line[$passwordCol]) !== '')
                ? trim($line[$passwordCol])
                : Str::lower(Str::slug($name)).'123';

            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($rawPassword),
                'role' => $role,
                'class_id' => $classId,
            ]);

            $created++;
        }

        fclose($handle);

        $message = "{$created} akun berhasil diimpor.";
        if ($skipped > 0) {
            $message .= " {$skipped} baris dilewati (email duplikat atau data tidak valid).";
        }

        return redirect()->route('admin.users.index')->with('status', $message);
    }

    // ── Export ────────────────────────────────────────────────────────────────

    public function exportForm(): View
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.users.export', compact('classes'));
    }

    public function export(Request $request): Response|RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'in:guru,siswa,admin'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
        ]);

        $role = $request->input('role');
        $classId = $request->input('class_id');

        $users = User::query()
            ->where('role', $role)
            ->when($classId !== null, fn ($q) => $q->where('class_id', $classId))
            ->with('schoolClass')
            ->orderBy('name')
            ->get();

        $filename = 'pengguna-'.$role.($classId ? '-kelas-'.$classId : '').'.csv';

        $rows = [];
        $rows[] = ['name', 'email', 'role', 'kelas', 'tahun_ajaran'];
        foreach ($users as $user) {
            $rows[] = [
                $user->name,
                $user->email,
                $user->role,
                $user->schoolClass?->class_name ?? '',
                $user->schoolClass?->academic_year ?? '',
            ];
        }

        $csv = '';
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(fn ($v) => '"'.str_replace('"', '""', $v).'"', $row))."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    // ── Template download ─────────────────────────────────────────────────────

    public function template(): Response
    {
        $csv = "name,email,password\n";
        $csv .= "\"Budi Santoso\",\"budi@example.com\",\"password123\"\n";
        $csv .= "\"Siti Rahayu\",\"siti@example.com\",\"\"\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-import-pengguna.csv"',
        ]);
    }
}
