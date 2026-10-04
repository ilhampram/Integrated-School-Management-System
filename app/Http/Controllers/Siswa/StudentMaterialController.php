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
        $material = Material::query()
            ->whereKey($material->id)
            ->whereHas('schedule', fn ($query) => $query->where('class_id', $request->user()->class_id))
            ->firstOrFail();

        $extension = pathinfo($material->file_path, PATHINFO_EXTENSION);
        $downloadName = Str::slug($material->title).($extension !== '' ? '.'.$extension : '');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download($material->file_path, $downloadName);
    }
}
