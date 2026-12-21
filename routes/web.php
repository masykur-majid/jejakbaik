<?php

use App\Models\WarningLetter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
});

Route::livewire('/view-point', 'pages::view-point');

Route::get('/warning-letters/{record}/print', function (WarningLetter $record) {
    $record->load(
        'student.classGroup.vocation',
        'student.classGroup.teacher',
        'student.pointLogDetails.conductRule',
    );
    $student = $record->student;
    $pointLogDetails = $student->pointLogDetails
        ->sortBy('occurrence_date')
        ->values();
    $pointLogDetails->each(function ($detail) {
        $detail->setAttribute(
            'evidence_image',
            $detail->evidence_photo
                ? 'data:image/webp;base64,'.base64_encode(Storage::disk('r2')->get($detail->evidence_photo))
                : null,
        );
    });
    $violations = $pointLogDetails
        ->filter(fn ($detail) => $detail->conductRule?->category === 'Violation')
        ->values();
    $achievements = $pointLogDetails
        ->filter(fn ($detail) => $detail->conductRule?->category === 'Achievement')
        ->values();

    $pdf = Pdf::loadView('warning-letter.sp1', [
        'letter' => $record,
        'student' => $student,
        'violations' => $violations,
        'achievements' => $achievements,
        'totalViolationPoints' => $violations->sum(fn ($detail) => abs((int) $detail->counted_point)),
        'totalAchievementPoints' => $achievements->sum(fn ($detail) => abs((int) $detail->counted_point)),
        'remainingPoints' => $student->current_points,
    ])->setPaper('A4', 'portrait');

    return $pdf->stream('SP1-' . $student->student_name . '.pdf');
})->name('warning-letter.print')->middleware(['auth']);
