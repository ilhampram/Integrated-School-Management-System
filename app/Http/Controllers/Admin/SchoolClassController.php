<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $classes = SchoolClass::query()
            ->withCount(['students', 'schedules'])
            ->when($search !== '', fn ($query) => $query->where('class_name', 'like', "%{$search}%")
                ->orWhere('academic_year', 'like', "%{$search}%"))
            ->orderBy('academic_year', 'desc')
            ->orderBy('class_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.classes.index', compact('classes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.classes.form', ['schoolClass' => new SchoolClass]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        SchoolClass::create($this->validatedData($request));

        return redirect()->route('admin.classes.index')->with('status', 'Kelas berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(SchoolClass $class): View
    {
        return view('admin.classes.form', ['schoolClass' => $class]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        $class->update($this->validatedData($request, $class));

        return redirect()->route('admin.classes.index')->with('status', 'Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolClass $class): RedirectResponse
    {
        if ($class->users()->exists() || $class->schedules()->exists()) {
            return back()->withErrors(['class' => 'Kelas masih memiliki siswa atau jadwal dan tidak dapat dihapus.']);
        }

        $class->delete();

        return redirect()->route('admin.classes.index')->with('status', 'Kelas berhasil dihapus.');
    }

    private function validatedData(Request $request, ?SchoolClass $class = null): array
    {
        return $request->validate([
            'class_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classes', 'class_name')
                    ->where('academic_year', $request->input('academic_year'))
                    ->ignore($class),
            ],
            'academic_year' => ['required', 'string', 'max:20'],
        ]);
    }
}
