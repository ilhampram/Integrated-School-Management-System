<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentMaterialController extends Controller
{
    public function download(Request $request, Material $material): StreamedResponse
    {
        $material = $this->classOwned($request, $material);

        $extension = pathinfo($material->file_path, PATHINFO_EXTENSION);
        $downloadName = Str::slug($material->title).($extension !== '' ? '.'.$extension : '');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download($material->file_path, $downloadName);
    }

    public function stream(Request $request, Material $material): StreamedResponse
    {
        $material = $this->classOwned($request, $material);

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

    private function classOwned(Request $request, Material $material): Material
    {
        return Material::query()
            ->whereKey($material->id)
            ->whereHas('schedule', fn ($query) => $query->where('class_id', $request->user()->class_id))
            ->firstOrFail();
    }
}
