<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Schedule;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialController extends Controller
{
    public function create(Request $request, Schedule $schedule): View
    {
        $schedule = $this->ownedSchedule($request, $schedule);

        return view('guru.materials.create', compact('schedule'));
    }

    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule = $this->ownedSchedule($request, $schedule);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => [
                'required',
                File::types(['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'jpg', 'jpeg', 'png', 'mp4', 'mov', 'avi', 'webm'])
                    ->max('50mb'),
            ],
        ]);

        /** @var UploadedFile $file */
        $file = $data['file'];
        $filePath = $file->store('materials', 'local');

        $schedule->materials()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $filePath,
        ]);

        return redirect()->route('guru.schedules.show', $schedule)->with('status', 'Materi berhasil diunggah.');
    }

    public function download(Request $request, Material $material): StreamedResponse
    {
        $material = Material::query()
            ->whereKey($material->id)
            ->whereHas('schedule', fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->firstOrFail();

        $extension = pathinfo($material->file_path, PATHINFO_EXTENSION);
        $downloadName = Str::slug($material->title).($extension !== '' ? '.'.$extension : '');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download($material->file_path, $downloadName);
    }

    public function stream(Request $request, Material $material): StreamedResponse
    {
        $material = Material::query()
            ->whereKey($material->id)
            ->whereHas('schedule', fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->firstOrFail();

        return $this->streamVideo($material);
    }

    public function destroy(Request $request, Material $material): RedirectResponse
    {
        $material = Material::query()
            ->whereKey($material->id)
            ->whereHas('schedule', fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->firstOrFail();

        $schedule = $material->schedule;
        Storage::disk('local')->delete($material->file_path);
        $material->delete();

        return redirect()->route('guru.schedules.show', $schedule)->with('status', 'Materi berhasil dihapus.');
    }

    private function ownedSchedule(Request $request, Schedule $schedule): Schedule
    {
        return Schedule::query()
            ->where('teacher_id', $request->user()->id)
            ->whereKey($schedule->id)
            ->firstOrFail();
    }

    private function streamVideo(Material $material): StreamedResponse
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        $mimeTypes = [
            'mp4' => 'video/mp4',
            'mov' => 'video/quicktime',
            'avi' => 'video/x-msvideo',
            'webm' => 'video/webm',
        ];
        $ext = strtolower(pathinfo($material->file_path, PATHINFO_EXTENSION));
        $mime = $mimeTypes[$ext] ?? 'application/octet-stream';

        return $disk->response($material->file_path, null, ['Content-Type' => $mime]);
    }
}
