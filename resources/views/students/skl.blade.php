@php
    $setting = \App\Models\Setting::first();
    $letterYear = $setting && $setting->skl_letter_date ? $setting->skl_letter_date->format('Y') : date('Y');
    $letterNumber = str_replace(['[YEAR]', '[NUMBER]'], [$letterYear, str_pad($student->id, 3, '0', STR_PAD_LEFT)], $setting->skl_letter_number_format);
    $introText = $setting->skl_intro_text ?: 'Kepala [SCHOOL_NAME] Tahun Pelajaran [YEAR_START]/[YEAR_END], dengan berdasarkan :';
    $basisText = $setting->skl_basis_text ?: "1. Penyelesaian seluruh program pembelajaran pada Kurikulum 2013/Kurikulum Merdeka;\n2. Kriteria kelulusan dari satuan pendidikan sesuai dengan peraturan perundang-undangan;\n3. Rapat Pleno Dewan Guru tentang Penetapan Kelulusan pada Tanggal [DATE];";

    $replacements = [
        '[SCHOOL_NAME]' => $setting->school_name,
        '[YEAR_START]' => (string) ((int) $letterYear - 1),
        '[YEAR_END]' => (string) $letterYear,
        '[DATE]' => $setting->skl_letter_date ? $setting->skl_letter_date->translatedFormat('j F Y') : now()->translatedFormat('j F Y'),
    ];

    $introText = strtr($introText, $replacements);
    $basisText = strtr($basisText, $replacements);

    // Helper function for Base64 image conversion with multiple path checks
    $toBase64 = function($path) {
        if (!$path) return null;
        
        $paths = [
            storage_path('app/public/' . $path),
            public_path('storage/' . $path),
            public_path($path),
        ];
        
        $fullPath = null;
        foreach ($paths as $p) {
            if (file_exists($p) && is_file($p)) {
                $fullPath = $p;
                break;
            }
        }
        
        if (!$fullPath) return null;
        
        try {
            $type = pathinfo($fullPath, PATHINFO_EXTENSION);
            $data = file_get_contents($fullPath);
            return 'data:image/' . ($type === 'svg' ? 'svg+xml' : $type) . ';base64,' . base64_encode($data);
        } catch (\Exception $e) {
            return null;
        }
    };

    $logoLeft = $toBase64($setting->kop_logo_left);
    $logoRight = $toBase64($setting->kop_logo_right);
    $signature = $toBase64($setting->signature);
    $stamp = $toBase64($setting->stamp);

    // Convert QR Code to Base64 to ensure it's captured in PDF
    $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode(route('students.show', $student->qr_code_token));
    $qrCodeBase64 = null;
    try {
        $ctx = stream_context_create(['http' => ['timeout' => 5]]);
        $qrCodeData = @file_get_contents($qrCodeUrl, false, $ctx);
        if ($qrCodeData) {
            $qrCodeBase64 = 'data:image/png;base64,' . base64_encode($qrCodeData);
        }
    } catch (\Exception $e) {
        $qrCodeBase64 = null;
    }
    $categories = \App\Models\SubjectCategory::with('subjects')->orderBy('order')->get();
    $studentGrades = $student->grades->pluck('grade', 'subject_id')->toArray();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKL_{{ str_replace(' ', '_', $student->name) }}</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- html2pdf.js for PDF download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.1; /* Slightly reduced line-height */
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
            font-size: 10px; /* Slightly smaller base font */
        }
        #skl-content {
            background-color: #fff;
            padding: 10mm;
            width: 210mm;
            height: 297mm;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            box-sizing: border-box;
            overflow: hidden;
            position: relative;
        }
        .header, .content, .footer-flex {
            width: 80%; /* Aligned with table width */
            margin-left: auto;
            margin-right: auto;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            margin-bottom: 6px;
            padding-bottom: 2px;
        }
        .header-text h3 {
            margin: 0;
            font-size: 10.5pt; /* Smaller font */
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.1; /* Tighter line-height */
        }
        .header-text h2 {
            margin: 0;
            font-size: 12pt; /* Smaller font */
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.1; /* Tighter line-height */
        }
        .header-text p {
            font-size: 8pt; /* Smaller font */
            margin: 0;
            line-height: 1.1; /* Tighter line-height */
        }
        .header-contact {
            font-size: 7.5pt; /* Smaller font */
            margin: 0;
            color: #0000FF;
            text-decoration: none;
        }
        .content {
            margin-top: 6px; /* Reduced margin */
        }
        .title-container {
            text-align: center;
            margin-bottom: 8px; /* Reduced margin */
        }
        .title {
            text-decoration: underline;
            font-weight: bold;
            font-size: 11.5pt; /* Slightly smaller font */
            margin-bottom: 1px; /* Reduced margin */
            text-transform: uppercase;
        }
        .letter-number {
            font-weight: bold;
            font-size: 9.5pt; /* Slightly smaller font */
        }
        .intro-text {
            margin-bottom: 6px; /* Reduced margin */
            font-size: 12px; /* Slightly smaller font */
        }
        .basis-list {
            margin: 0 0 8px 0; /* Reduced margin */
            padding: 0;
            list-style: none;
            font-size: 12px; /* Slightly smaller font */
        }
        .student-data {
            margin: 8px 0; /* Reduced margin */
            width: 100%;
            border-collapse: collapse;
            font-size: 12px; /* Slightly smaller font */
        }
        .student-data td {
            padding: 1px 5px; /* Reduced padding */
            vertical-align: top;
        }
        .student-data td.label {
            width: 40%;
        }
        .student-data td.colon {
            width: 2%;
        }
        .grades-table {
            width: 105%; /* Fill the 80% container width */
            border-collapse: collapse;
            margin: 9px 0;
            font-size: 12px;
        }
        .grades-table th, .grades-table td {
            border: 1px solid #000;
            padding: 2px 5px; /* Reduced padding */
        }
        .grades-table th {
            background-color: #99CCFF !important;
            text-transform: uppercase;
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .grades-table td.center {
            text-align: center;
        }
        .category-header {
            font-weight: bold;
            background-color: #f2f2f2 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .footer-flex {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 20px; /* Space above footer */
            page-break-inside: avoid;
        }
        .qr-section {
            width: 45%; /* Adjusted width */
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .qr-section p {
            font-size: 10.5px;
        }
        .qr-section p.small-text {
            font-size: 8.5px;
        }
        .signature-section {
            width: 30%; /* Adjusted width */
            text-align: left;
            padding-left: 20px;
        }
        .signature-section p {
            margin: 0;
            padding: 0;
            line-height: 1.1; /* Tighter line-height */
            font-size: 12px; /* Consistent font size */
        }
        .signature-area {
            position: relative;
            height: 100px; /* Slightly reduced height *//*jarak tanda tangan dan kotak*/
            margin: 3px 0; /* Reduced margin */
        }
        .signature-img {
            position: absolute;
            left: 30px;
            bottom: 10px;
            height: 70px;
            z-index: 2;
        }
        .stamp-img {
            position: absolute;
            left: -70px; /* Digeser ke kiri agar berada di posisi yang ditandai */
            top: -20px;   /* Sedikit ke atas agar posisi lebih pas */
            height: 4cm;
            width: 4cm;
            object-fit: contain;
            opacity: 0.7;
            z-index: 1;
        }

        @media print {
            body {
                background-color: #fff;
                padding: 0;
                margin: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            #skl-content {
                box-shadow: none;
                margin: 0;
                padding: 10mm;
                width: 210mm;
                height: 297mm;
                max-width: none;
                background-color: #fff;
            }
            .no-print {
                display: none;
            }
        }
        
        #skl-content.generating-pdf {
            box-shadow: none !important;
            margin: 0 !important;
            padding: 10mm !important;
            width: 210mm !important;
            height: 297mm !important;
            max-width: none !important;
            background-color: #fff !important;
            display: block !important;
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f8f9fa; padding: 15px; text-align: center; border-bottom: 1px solid #ddd; margin-bottom: 30px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-right: 10px;">
            <i class="fas fa-print"></i> CETAK SKL SEKARANG
        </button>
        <button id="download-btn" style="padding: 10px 20px; background: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
            <i class="fas fa-download"></i> DOWNLOAD FILE SKL (PDF)
        </button>
        <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">Gunakan fitur "Save as PDF" di menu cetak browser Anda jika download bermasalah.</p>
    </div>

    <div id="skl-content">
        <div class="header">
            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="width:12%; text-align:left; vertical-align:middle;">
                        @if($logoLeft)
                        <img src="{{ $logoLeft }}" alt="Logo Kiri" style="height:2.5cm; width:2.5cm; object-fit:contain;">
                        @endif
                    </td>
                    <td style="width:88%; text-align:center; vertical-align:middle;" class="header-text">
                        <h3 style="font-size: 1.2rem;">{{ $setting->kop_line_1 ?: 'PEMERINTAH DAERAH PROVINSI JAWA BARAT' }}</h3>
                        <h3 style="font-size: 1.2rem;">{{ $setting->kop_line_2 ?: 'DINAS PENDIDIKAN' }}</h3>
                        <h3 style="font-size: 1.1rem;">{{ $setting->kop_line_3 ?: 'CABANG DINAS PENDIDIKAN WILAYAH V' }}</h3>
                        <h2 style="font-size: 1.4rem;">{{ $setting->school_name ?: 'SEKOLAH MENENGAH KEJURUAN NEGERI 1 PALABUHANRATU' }}</h2>
                        <p>{{ $setting->school_address ?: 'Jalan H. Anwari KM 1,5 Ds. Citepus Kecamatan Palabuhanratu Kabupaten Sukabumi' }}</p>
                        <p class="header-contact">Telepon: {{ $setting->school_phone ?: '-' }} Email: {{ $setting->school_email ?: '-' }} Website: {{ $setting->school_website ?: '-' }}</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="content">
            <div class="title-container">
                <div class="title">SURAT KETERANGAN LULUS</div>
                <div class="letter-number">Nomor : {{ $letterNumber }}</div>
            </div>

            <p class="intro-text">{!! e($introText) !!}</p>
            <div class="basis-list" style="white-space: pre-line;">{!! e($basisText) !!}</div>

            <p style="margin-bottom: 5px;">Menerangkan bahwa :</p>
            <table class="student-data">
            <tr>
                <td class="label">Nama</td>
                <td class="colon">:</td>
                <td><strong>{{ strtoupper($student->name) }}</strong></td>
            </tr>
            <tr>
                <td class="label">Tempat dan Tanggal Lahir</td>
                <td class="colon">:</td>
                <td>{{ $student->full_birth_details ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">Nama Orang Tua</td>
                <td class="colon">:</td>
                <td>{{ $student->guardian_name }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Induk Sekolah</td>
                <td class="colon">:</td>
                <td>{{ $student->nis }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Induk Siswa Nasional</td>
                <td class="colon">:</td>
                <td>{{ $student->nisn }}</td>
            </tr>
            <tr>
                <td class="label">Kompetensi Kejuruan</td>
                <td class="colon">:</td>
                <td>{{ $student->major }}</td>
            </tr>
            <tr style="height: 10px;">
                <td colspan="3"></td>
            </tr>
            <tr>
                <td class="label">Dinyatakan</td>
                <td class="colon">:</td>
                <td><strong style="font-size: 1.2rem;">{{ strtoupper($student->graduation_status) }}</strong></td>
            </tr>
            @if($student->average_grade)
            <tr>
                <td class="label">dengan Rata-rata Nilai</td>
                <td class="colon">:</td>
                <td><strong>{{ number_format($student->average_grade, 2, ',', '.') }}</strong></td>
            </tr>
            @endif
        </table>

            {{-- Grades Table Section --}}
            <table class="grades-table">
                <thead>
                    <tr>
                        <th style="width: 1%;">No.</th>
                        <th style="width: 20%;">MATA PELAJARAN</th>
                        <th style="width: 2%;">NILAI</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($categories as $category)
                    @php
                        // Filter mapel yang memiliki nilai untuk kategori ini
                        $subjectsWithGrades = $category->subjects->filter(function($subject) use ($studentGrades) {
                            return isset($studentGrades[$subject->id]) && !is_null($studentGrades[$subject->id]) && $studentGrades[$subject->id] !== '';
                        });
                    @endphp

                    @if($subjectsWithGrades->count() > 0)
                        <tr class="category-header">
                            <td colspan="3">{{ $category->name }}</td>
                        </tr>
                        @foreach($subjectsWithGrades->values() as $index => $subject)
                            <tr>
                                <td class="center">{{ $index + 1 }}</td>
                                <td>{{ $subject->name }}</td>
                                <td class="center">
                                    {{ number_format($studentGrades[$subject->id], 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @endforeach
                <tr style="font-weight: bold;">
                    <td colspan="2" class="center">Rata-rata</td>
                    <td class="center">{{ number_format($student->average_grade, 2, ',', '.') }}</td>
                </tr>
            </tbody>
            </table>

            <p style="font-size: 0.7rem; font-style: italic; margin-top: 3px;">Surat keterangan ini berlaku sampai dengan diterbitkannya Ijazah asli bagi yang bersangkutan. Harap dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="footer-flex">
            <div class="qr-section">
                <p style="margin-bottom: 3px;">Verifikasi Dokumen:</p>
                <div style="border: 1px solid #000; padding: 3px; display: inline-block; background: #fff;">
                    <img src="{{ $qrCodeBase64 ?: $qrCodeUrl }}" alt="QR Code" width="75">
                </div>
                <p class="small-text" style="margin-top: 3px; color: #666;">Scan untuk validasi keaslian dokumen.</p>
            </div>
            <div class="signature-section">
                <p>{{ $setting->skl_city ?: 'Sukabumi' }}, {{ $setting->skl_letter_date ? $setting->skl_letter_date->translatedFormat('j F Y') : now()->translatedFormat('j F Y') }}</p>
                <p>{{ $setting->headmaster_title ?: 'Kepala Sekolah' }},</p>
                <div class="signature-area">
                    @if($signature)
                        <img class="signature-img" src="{{ $signature }}" alt="Tanda Tangan">
                    @endif
                    @if($stamp)
                        <img class="stamp-img" src="{{ $stamp }}" alt="Stempel">
                    @endif
                </div>
                <p><strong>{{ $setting->headmaster_name ?: 'Heri Ahmad Safari, S.Pd, M.T' }}</strong></p>
                <p>NIP. {{ $setting->headmaster_nip ?: '197912222003121006' }}</p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('download-btn').addEventListener('click', function() {
            const btn = this;
            const originalText = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> MEMPROSES...';
            
            const element = document.getElementById('skl-content');
            
            const options = {
                margin: 0,
                filename: 'SKL_{{ str_replace(' ', '_', $student->name) }}.pdf',
                image: { type: 'jpeg', quality: 1.0 },
                html2canvas: { 
                    scale: 3, 
                    useCORS: true,
                    logging: false,
                    letterRendering: true,
                    allowTaint: true,
                    width: 793.7, // Force A4 width in pixels (210mm at 96dpi)
                },
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a4', 
                    orientation: 'portrait',
                    compress: true
                }
            };

            element.classList.add('generating-pdf');
            
            setTimeout(() => {
                html2pdf().set(options).from(element).toContainer().toCanvas().toImg().toPdf().save().then(() => {
                    element.classList.remove('generating-pdf');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }).catch(err => {
                    console.error('PDF Error:', err);
                    alert('Terjadi kesalahan saat mengunduh PDF. Silakan gunakan fitur Cetak Browser.');
                    element.classList.remove('generating-pdf');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            }, 500);
        });

        // Auto download if query parameter exists
        window.addEventListener('load', (event) => {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('auto_download')) {
                // Wait a bit more for images to be fully ready in memory
                setTimeout(() => {
                    document.getElementById('download-btn').click();
                }, 1000);
            }
        });
    </script>
</body>
</html>