<?php

test('warning letter appendix renders recorded violations and achievements', function () {
    $student = (object) [
        'student_name' => 'Siswa Contoh',
        'nis' => '12345',
        'nisn' => '98765',
        'current_points' => 145,
        'classGroup' => (object) [
            'class_name' => 'X RPL 1',
            'vocation' => (object) ['vocation_name' => 'Rekayasa Perangkat Lunak'],
            'teacher' => (object) [
                'teacher_name' => 'Guru Contoh',
                'nuptk' => '112233',
            ],
        ],
    ];

    $letter = (object) [
        'letter_number' => 'SP1/001',
        'attachment' => '1 lembar',
        'academic_year' => '2026/2027',
        'issued_date' => '2026-12-21',
    ];

    $violations = collect([
        (object) [
            'occurrence_date' => '2026-12-10',
            'conductRule' => (object) [
                'conduct_name' => 'Terlambat',
                'follow_up_action' => 'Pembinaan wali kelas',
            ],
            'occurrence_number' => 1,
            'counted_point' => -5,
            'action_notes' => 'Terlambat masuk sekolah',
            'evidence_image' => 'data:image/webp;base64,dmlvbGF0aW9u',
        ],
    ]);

    $achievements = collect([
        (object) [
            'occurrence_date' => '2026-12-15',
            'conductRule' => (object) [
                'conduct_name' => 'Juara lomba',
                'follow_up_action' => null,
            ],
            'occurrence_number' => 1,
            'counted_point' => 10,
            'action_notes' => 'Juara tingkat kabupaten',
            'evidence_image' => 'data:image/webp;base64,YWNoaWV2ZW1lbnQ=',
        ],
    ]);

    $html = view('warning-letter.sp1', [
        'letter' => $letter,
        'student' => $student,
        'violations' => $violations,
        'achievements' => $achievements,
        'totalViolationPoints' => 5,
        'totalAchievementPoints' => 10,
        'remainingPoints' => 145,
    ])->render();

    expect($html)
        ->toContain('Terlambat masuk sekolah')
        ->toContain('Juara tingkat kabupaten')
        ->toContain('Pembinaan wali kelas')
        ->toContain('Juara lomba')
        ->toContain('data:image/webp;base64,dmlvbGF0aW9u')
        ->toContain('data:image/webp;base64,YWNoaWV2ZW1lbnQ=');
});
