<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GradeExportController extends Controller
{
    public function export(Request $request, Assignment $assignment): Response
    {
        $assignment = Assignment::query()
            ->whereKey($assignment->id)
            ->whereHas('schedule', fn ($q) => $q->where('teacher_id', $request->user()->id))
            ->with([
                'schedule.subject',
                'schedule.schoolClass',
                'submissions.student',
            ])
            ->firstOrFail();

        $className = $assignment->schedule->schoolClass->class_name;
        $subjectName = $assignment->schedule->subject->subject_name;
        $filename = 'nilai-'.str_replace(' ', '-', strtolower($subjectName)).'-'.$className.'.csv';

        $rows = [['Nama Siswa', 'Email', 'Waktu Pengumpulan', 'Nilai']];

        foreach ($assignment->submissions->sortBy('student.name') as $submission) {
            $rows[] = [
                $submission->student->name,
                $submission->student->email,
                $submission->submitted_at->format('d/m/Y H:i'),
                $submission->grade ?? '',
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
}
