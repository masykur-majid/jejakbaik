<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Peringatan Pertama - {{ $student->student_name }}</title>
    <style>
        /* Margin NORMAL untuk halaman 2 (Lampiran) dan seterusnya */
        @page {
            margin: 1.5cm 2cm 2cm 2cm; /* atas kanan bawah kiri */
        }

        /* Atur margin HALAMAN 1 secara bebas di sini */
        @page :first {
            margin: 1.5cm 2cm 2cm 2cm; /* atas kanan bawah kiri */
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11.5pt;
            line-height: 1.4;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* ================= KOP SURAT FULL 100% (MARGIN NEGATIF) ================= */
        .kop-image {
            margin-top: -1.5cm;   /* samakan dengan negatif margin-top @page :first */
            margin-left: -2cm;    /* samakan dengan negatif margin-left @page :first */
            margin-right: -2cm;   /* samakan dengan negatif margin-right @page :first */
            margin-bottom: 18px;
            padding: 0;
        }
        .kop-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* ================= META SURAT ================= */
        .header-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .header-meta td {
            vertical-align: top;
            padding: 1px 0;
        }

        /* ================= TUJUAN & ISI ================= */
        .recipient {
            margin-bottom: 16px;
            line-height: 1.35;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 16px 35px;
        }
        .data-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .data-table .label {
            width: 170px;
        }
        .data-table .colon {
            width: 15px;
            text-align: center;
        }
        .content p {
            text-align: justify;
            margin-top: 0;
            margin-bottom: 10px;
        }
        .content ol {
            margin-top: 4px;
            margin-bottom: 12px;
            padding-left: 25px;
            text-align: justify;
        }
        .content li {
            margin-bottom: 5px;
        }

        /* ================= TANDA TANGAN 2 ORANG (3 KOLOM FIXED) ================= */
        .signature-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-top: 25px;
            page-break-inside: avoid;
        }
        .signature-table td {
            vertical-align: top;
            text-align: left;
            line-height: 1.35;
            padding: 0;
        }
        .sig-nowrap {
            white-space: nowrap;
        }
        .signature-space {
            height: 70px;
        }
        .signature-space img {
            max-height: 65px;
            width: auto;
        }

        /* ================= PEMISAH HALAMAN 2 (LAMPIRAN) ================= */
        .page-break {
            page-break-before: always;
        }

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
            font-size: 11pt;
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
            font-size: 10.5pt;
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
</head>
<body>

    {{-- ================= HALAMAN 1: SURAT PERINGATAN PERTAMA ================= --}}

    {{-- KOP SURAT GAMBAR FULL LEBAR 100% --}}
    <div class="kop-image">
        <img src="{{ public_path('images/kop.png') }}" alt="Kop Surat">
    </div>

    {{-- NOMOR, LAMPIRAN, PERIHAL --}}
    <table class="header-meta">
        <tr>
            <td style="width: 90px;">Nomor</td>
            <td style="width: 15px;">:</td>
            <td>{{ $letter->letter_number }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>{{ $letter->attachment ?? '1 lembar' }}</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td><strong>SURAT PERINGATAN PERTAMA</strong></td>
        </tr>
    </table>

    {{-- TUJUAN SURAT --}}
    <div class="recipient">
        Yth.<br>
        <strong><em>Orang Tua / Wali Murid</em></strong><br>
        <strong><em>a.n. {{ $student->student_name }}</em></strong><br>
        di<br>
        tempat
    </div>

    {{-- ISI SURAT --}}
    <div class="content">
        <p><em>Assalamu'alaikum warahmatullahi wabarakatuh.</em></p>

        <p>
            Sehubungan dengan penegakan peraturan tata tertib yang berlaku di SMKS 1 Parahyangan,
            dengan ini kami sampaikan kepada Bapak/Ibu orang tua/wali dari murid atas nama berikut:
        </p>

        <table class="data-table">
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
                <td class="label">Kelas</td>
                <td class="colon">:</td>
                <td>{{ $student->classGroup?->class_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Kompetensi Keahlian</td>
                <td class="colon">:</td>
                <td>{{ $student->classGroup?->vocation?->vocation_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tahun Ajaran</td>
                <td class="colon">:</td>
                <td>{{ $letter->academic_year }}</td>
            </tr>
        </table>

        <p>
            Kepada murid tersebut di atas, SMKS 1 Parahyangan telah memutuskan untuk menjatuhkan sanksi
            berupa <strong>SURAT PERINGATAN PERTAMA (SP1)</strong>. Penerbitan surat peringatan pertama ini
            didasarkan pada:
        </p>

        <ol>
            <li>
                Murid tersebut telah melakukan pelanggaran-pelanggaran sebagaimana tercantum pada
                lampiran surat ini.
            </li>
            <li>
                Pelanggaran yang dilakukan telah mengurangi poin yang dimiliki murid sehingga poin yang
                saat ini dimiliki oleh murid tersebut <strong>kurang dari atau sama dengan 100 poin</strong>.
            </li>
        </ol>

        <p>
            Dengan diterbitkannya surat peringatan ini, kami harap Bapak/Ibu dapat lebih mengawasi kegiatan
            putra/i-nya. Kami juga berharap ananda {{ $student->student_name }} dapat melakukan introspeksi dan
            perbaikan diri dalam hal kedisiplinan.
        </p>

        <p>
            Surat peringatan ini berlaku selama murid masih memiliki poin. Jika poin yang dimiliki terus berkurang
            hingga kurang dari atau sama dengan 50 Poin, maka akan diterbitkan Surat Peringatan
            Kedua (SP2) untuk murid tersebut.
        </p>

        <p>
            Demikian surat peringatan ini dibuat untuk menjadi perhatian. Atas kerja sama Bapak/Ibu, kami
            ucapkan terima kasih.
        </p>

        <p><em>Wassalamu'alaikum warahmatullahi wabarakatuh.</em></p>
    </div>

    {{-- TANDA TANGAN HALAMAN 1 --}}
    <table class="signature-table">
        <tr>
            <td style="width: 35%; vertical-align: bottom;">
                Wali Kelas {{ $student->classGroup?->class_name ?? '-' }}
            </td>
            <td style="width: 17%;">&nbsp;</td>
            <td style="width: 48%;">
                <span class="sig-nowrap">Kab. Bandung Barat, {{ \Carbon\Carbon::parse($letter->issued_date)->translatedFormat('d F Y') }}</span><br>
                Mengetahui,<br>
                Kepala SMKS 1 Parahyangan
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
                <strong class="sig-nowrap"><u>{{ $student->classGroup?->teacher?->teacher_name ?? 'NAMA WALI KELAS' }}</u></strong><br>
                NUPTK. {{ $student->classGroup?->teacher?->nuptk ?? '-' }}
            </td>
            <td>&nbsp;</td>
            <td>
                <strong class="sig-nowrap"><u>IMAS ISRANI HARTINI, B.Sc., S.Pd.</u></strong><br>
                NUPTK. 5954757658130102
            </td>
        </tr>
    </table>


    {{-- ================= HALAMAN 2: LAMPIRAN CATATAN POIN ================= --}}
    <div class="page-break"></div>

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
            <td>{{ $student->classGroup?->class_name ?? '-' }} / {{ $student->classGroup?->vocation?->vocation_name ?? '-' }}</td>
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

    {{-- TANDA TANGAN HALAMAN 2 --}}
    <table class="signature-table">
        <tr>
            <td style="width: 35%; vertical-align: bottom;">
                Wali Kelas {{ $student->classGroup?->class_name ?? '-' }}
            </td>
            <td style="width: 17%;">&nbsp;</td>
            <td style="width: 48%;">
                <span class="sig-nowrap">Kab. Bandung Barat, {{ \Carbon\Carbon::parse($letter->issued_date)->translatedFormat('d F Y') }}</span><br>
                Mengetahui,<br>
                Kepala SMKS 1 Parahyangan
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
                <strong class="sig-nowrap"><u>{{ $student->classGroup?->teacher?->teacher_name ?? 'NAMA WALI KELAS' }}</u></strong><br>
                NUPTK. {{ $student->classGroup?->teacher?->nuptk ?? '-' }}
            </td>
            <td>&nbsp;</td>
            <td>
                <strong class="sig-nowrap"><u>IMAS ISRANI HARTINI, B.Sc., S.Pd.</u></strong><br>
                NUPTK. 5954757658130102
            </td>
        </tr>
    </table>

</body>
</html>