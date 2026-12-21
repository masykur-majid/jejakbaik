<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Peringatan Pertama - {{ $student->student_name }}</title>
    <style>
        /* Margin NORMAL untuk halaman 2 (Lampiran) dan seterusnya */
        @page {
            margin: 3cm 2.5cm 3cm 2.5cm; /* atas kanan bawah kiri */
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
            margin-top: -3cm;   /* samakan dengan negatif margin-top @page :first */
            margin-left: -2.5cm;    /* samakan dengan negatif margin-left @page :first */
            margin-right: -2.5cm;   /* samakan dengan negatif margin-right @page :first */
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

        
    </style>
</head>
<body>

    {{-- ================= HALAMAN 1: SURAT PERINGATAN PERTAMA ================= --}}

    {{-- KOP SURAT GAMBAR FULL LEBAR 100% --}}
    <div class="kop-image">
        @if ($student->current_grade < 10)
            <img src="{{ public_path('images/kop-smp.png') }}" alt="Kop Surat">
        @else
            <img src="{{ public_path('images/kop-smk.png') }}" alt="Kop Surat">
        @endif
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
            <td><strong>SURAT PERINGATAN KEDUA</strong></td>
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
            Sehubungan dengan penegakan peraturan tata tertib yang berlaku di {{ $student->current_grade < 10 ? 'SMP Parahyangan' : 'SMKS 1 Parahyangan' }},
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
                <td>{{ $student->current_grade}}</td>
            </tr>
            @if ($student->current_grade >= 10)
            <tr>
                <td class="label">Kompetensi Keahlian</td>
                <td class="colon">:</td>
                <td>{{ ucwords($student->classGroup?->vocation?->vocation_name ?? '-') }}</td>
            </tr>
            @endif
            <tr>
                <td class="label">Tahun Ajaran</td>
                <td class="colon">:</td>
                <td>{{ $letter->academic_year }}</td>
            </tr>
        </table>

        <p>
            Kepada murid tersebut di atas, SMKS 1 Parahyangan telah memutuskan untuk menjatuhkan sanksi
            berupa <strong>SURAT PERINGATAN KEDUA (SP2)</strong>. Penerbitan surat peringatan pertama ini
            didasarkan pada:
        </p>

        <ol>
            <li>
                Murid tersebut telah melakukan pelanggaran-pelanggaran sebagaimana tercantum pada
                lampiran surat ini.
            </li>
            <li>
                Pelanggaran yang dilakukan telah mengurangi poin yang dimiliki murid sehingga poin yang
                saat ini dimiliki oleh murid tersebut <strong>kurang dari atau sama dengan 50 poin</strong>.
            </li>
        </ol>

        <p>
            Dengan diterbitkannya surat peringatan ini, kami harap Bapak/Ibu dapat lebih mengawasi kegiatan
            putra/i-nya. Kami juga berharap ananda {{ $student->student_name }} dapat melakukan introspeksi dan
            perbaikan diri dalam hal kedisiplinan.
        </p>

        <p>
            Surat peringatan ini berlaku selama siswa masih memiliki poin. Jika poin yang dimiliki siswa terus berkurang 
            hingga tidak tersisa, maka siswa tersebut akan dikenakan sanksi berupa pencabutan hak dan 
            kewajibannya sebagai siswa {{ $student->current_grade < 10 ? 'SMP Parahyangan' : 'SMKS 1 Parahyangan' }} (<i>Drop Out</i>).

        </p>

        <p>
            Demikian surat peringatan ini dibuat untuk menjadi perhatian. Atas kerja sama Bapak/Ibu, kami
            ucapkan terima kasih.
        </p>

        <p><em>Wassalamu'alaikum warahmatullahi wabarakatuh.</em></p>
    </div>
    <br>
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
                <strong class="sig-nowrap"><u>{{ $student->current_grade < 10 ? 'ALDI ELIYAN SAPUTRA, S.Pd.' : 'IMAS ISRANI HARTINI, B.Sc., S.Pd.' }}</u></strong><br>
                NUPTK. {{ $student->current_grade < 10 ? '6249776677130093' : '5954757658130102' }}
            </td>
            <td>&nbsp;</td>
            <td>
                <strong class="sig-nowrap"><u>{{ $student->classGroup?->teacher?->teacher_name ?? 'NAMA WALI KELAS' }}</u></strong><br>
                NUPTK. {{ $student->classGroup?->teacher?->nuptk ?? '-' }}
            </td>            
        </tr>
    </table>
    <div class="page-break"></div>
    @include('warning-letter.lampiran-sp')
</body>
</html>