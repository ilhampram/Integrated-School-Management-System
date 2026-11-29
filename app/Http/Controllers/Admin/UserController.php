<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $users = User::query()
            ->with('schoolClass')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User,
            'classes' => SchoolClass::orderBy('class_name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        User::create($this->validatedData($request));

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'classes' => SchoolClass::orderBy('class_name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validatedData($request, $user);

        if ($user->role !== $data['role'] && $user->role === 'admin'
            && User::where('role', 'admin')->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Admin terakhir tidak dapat diubah rolenya.',
            ]);
        }

        if (($user->teachingSchedules()->exists() && $data['role'] !== 'guru')
            || (($user->attendances()->exists() || $user->submissions()->exists()) && $data['role'] !== 'siswa')) {
            throw ValidationException::withMessages([
                'role' => 'Role tidak dapat diubah karena akun sudah memiliki jadwal atau riwayat akademik.',
            ]);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['user' => 'Admin terakhir tidak dapat dihapus.']);
        }

        if ($user->role === 'guru' && $user->teachingSchedules()->exists()) {
            return back()->withErrors(['user' => 'Guru masih memiliki jadwal mengajar aktif sehingga tidak dapat dihapus.']);
        }

        foreach ($user->submissions as $submission) {
            if ($submission->file_path) {
                Storage::disk('local')->delete($submission->file_path);
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Akun berhasil dihapus.');
    }

    private function validatedData(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'class_id' => ['nullable', 'required_if:role,siswa', 'integer', Rule::exists('classes', 'id')],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($data['role'] !== 'siswa') {
            $data['class_id'] = null;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
