<style>
    /* ================= STYLE HALAMAN 2: LAMPIRAN CATATAN POIN ================= */
        .title-block {
            text-align: center;
            margin-bottom: 18px;
        }
        .title-block h3 {
            margin: 0 0 4px 0;
            font-size: 12.5pt;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .title-block p {
            margin: 0;
            font-size: 10.5pt;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10pt;
        }
        .info-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .info-table .label {
            width: 150px;
        }
        .info-table .colon {
            width: 15px;
            text-align: center;
        }
        .point-history-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 10pt;
        }
        .point-history-table th,
        .point-history-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }
        .point-history-table th {
            background-color: #f0f0f0;
            text-align: center;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .summary-row td {
            font-weight: bold;
            background-color: #fafafa;
        }
        .empty-state {
            text-align: center;
            font-style: italic;
            padding: 15px !important;
        }
        .evidence-image {
            display: block;
            max-width: 110px;
            max-height: 80px;
            margin: 0 auto;
        }
</style>
{{-- ================= HALAMAN 2: LAMPIRAN CATATAN POIN ================= --}}
    <div class="title-block">
        <h3>Lampiran Daftar Pelanggaran dan Prestasi Murid</h3>
        <p>Nomor Surat: {{ $letter->letter_number ?? '-' }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Lengkap</td>
            <td class="colon">:</td>
            <td><strong>{{ strtoupper($student->student_name) }}</strong></td>
        </tr>
        <tr>
            <td class="label">NIS / NISN</td>
            <td class="colon">:</td>
            <td>{{ $student->nis }} / {{ $student->nisn }}</td>
        </tr>
        <tr>
            <td class="label">Kelas / Jurusan</td>
            <td class="colon">:</td>
            <td>{{ $student->current_grade ?? '-' }} / {{ ucwords($student->classGroup?->vocation?->vocation_name ?? '-') }}</td>
        </tr>
        <tr>
            <td class="label">Tahun Ajaran</td>
            <td class="colon">:</td>
            <td>{{ $letter->academic_year ?? '2026/2027' }}</td>
        </tr>
    </table>

    <h4>Daftar Pelanggaran</h4>
    <table class="point-history-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 24%;">Pelanggaran</th>
                <th style="width: 7%;">Jumlah</th>
                <th style="width: 8%;">Poin</th>
                <th style="width: 26%;">Keterangan / Tindak Lanjut</th>
                <th style="width: 19%;">Bukti</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($violations as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($item->occurrence_date)->translatedFormat('d M Y') }}
                    </td>
                    <td>{{ $item->conductRule?->conduct_name ?? '-' }}</td>
                    <td class="text-center">{{ $item->occurrence_number }}</td>
                    <td class="text-center">-{{ abs((int) $item->counted_point) }}</td>
                    <td>
                        {{ $item->action_notes ?: '-' }}
                        @if ($item->conductRule?->follow_up_action)
                            <br><strong>Tindak lanjut:</strong> {{ $item->conductRule->follow_up_action }}
                        @endif
                    </td>
                    <td class="text-center">
                        @if ($item->evidence_image)
                            <img src="{{ $item->evidence_image }}" class="evidence-image" alt="Bukti pelanggaran">
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">Tidak ada catatan pelanggaran.</td>
                </tr>
            @endforelse

            <tr class="summary-row">
                <td colspan="5" class="text-right">Total Poin Pelanggaran</td>
                <td class="text-center">-{{ $totalViolationPoints }}</td>
                <td>Sisa Poin: <strong>{{ $remainingPoints }} Poin</strong></td>
            </tr>
        </tbody>
    </table>

    <h4>Daftar Prestasi</h4>
    <table class="point-history-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 24%;">Prestasi</th>
                <th style="width: 7%;">Jumlah</th>
                <th style="width: 8%;">Poin</th>
                <th style="width: 26%;">Keterangan</th>
                <th style="width: 19%;">Bukti</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($achievements as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($item->occurrence_date)->translatedFormat('d M Y') }}
                    </td>
                    <td>{{ $item->conductRule?->conduct_name ?? '-' }}</td>
                    <td class="text-center">{{ $item->occurrence_number }}</td>
                    <td class="text-center">+{{ abs((int) $item->counted_point) }}</td>
                    <td>
                        {{ $item->action_notes ?: '-' }}
                        @if ($item->conductRule?->follow_up_action)
                            <br><strong>Keterangan:</strong> {{ $item->conductRule->follow_up_action }}
                        @endif
                    </td>
                    <td class="text-center">
                        @if ($item->evidence_image)
                            <img src="{{ $item->evidence_image }}" class="evidence-image" alt="Bukti prestasi">
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">Tidak ada catatan prestasi.</td>
                </tr>
            @endforelse

            <tr class="summary-row">
                <td colspan="5" class="text-right">Total Poin Prestasi</td>
                <td class="text-center">+{{ $totalAchievementPoints }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    {{-- TANDA TANGAN HALAMAN 1 --}}
    <table class="signature-table">
        <tr>
            <td style="width: 45%;">
                <br>
                Mengetahui,<br>
                Kepala {{ $student->current_grade < 10 ? 'SMP Parahyangan' : 'SMKS 1 Parahyangan' }}
            </td>
            <td style="width: 20%;">&nbsp;</td>
            <td style="width: 35%; vertical-align: bottom;">
                <span class="sig-nowrap">Padalarang, {{ \Carbon\Carbon::parse($letter->issued_date)->translatedFormat('d F Y') }}</span><br>
                <br>Wali Kelas
            </td>
        </tr>
        <tr>
            <td class="signature-space">
                {{-- <img src="{{ public_path('images/ttd-walikelas.png') }}" alt="TTD Wali Kelas"> --}}
            </td>
            <td>&nbsp;</td>
            <td class="signature-space">
                {{-- <img src="{{ public_path('images/ttd-kepsek.png') }}" alt="TTD Kepala Sekolah"> --}}
            </td>
        </tr>
        <tr>
            <td>
                <strong class="sig-nowrap"><u>{{ ucwords($student->current_grade < 10 ? 'Aldi Eliyan Saputra, S.Pd.' : 'Imas Israni Hartini, B.Sc., S.Pd.') }}</u></strong><br>
                NUPTK. {{ $student->current_grade < 10 ? '6249776677130093' : '5954757658130102' }}
            </td>
            <td>&nbsp;</td>
            <td>
                <strong class="sig-nowrap"><u>{{ ucwords($student->classGroup?->teacher?->teacher_name ?? 'nama wali kelas') }}</u></strong><br>
                NUPTK. {{ $student->classGroup?->teacher?->nuptk ?? '-' }}
            </td>            
        </tr>
    </table>