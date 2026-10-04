<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $subjects = Subject::query()
            ->withCount('schedules')
            ->when($search !== '', fn ($query) => $query->where('subject_code', 'like', "%{$search}%")
                ->orWhere('subject_name', 'like', "%{$search}%"))
            ->orderBy('subject_code')
            ->paginate(15)
            ->withQueryString();

        return view('admin.subjects.index', compact('subjects', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.subjects.form', ['subject' => new Subject]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Subject::create($this->validatedData($request));

        return redirect()->route('admin.subjects.index')->with('status', 'Mata pelajaran berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Subject $subject): View
    {
        return view('admin.subjects.form', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $subject->update($this->validatedData($request, $subject));

        return redirect()->route('admin.subjects.index')->with('status', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject): RedirectResponse
    {
        if ($subject->schedules()->exists()) {
            return back()->withErrors(['subject' => 'Mata pelajaran masih digunakan pada jadwal dan tidak dapat dihapus.']);
        }

        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('status', 'Mata pelajaran berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Subject $subject = null): array
    {
        return $request->validate([
            'subject_code' => ['required', 'string', 'max:50', Rule::unique('subjects', 'subject_code')->ignore($subject)],
            'subject_name' => ['required', 'string', 'max:255'],
        ]);
    }
}
