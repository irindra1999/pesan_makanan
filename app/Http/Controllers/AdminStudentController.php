<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RuntimeException;

class AdminStudentController extends Controller
{
    public function index(Request $request)
        {
            $query = Student::query();

            if ($request->filled('search')) { // pakai filled(), bukan has()
                $search = $request->search;
                $query->where(function($q) use ($search) { // wrap dengan closure!
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
                });
            }

            $students = $query->latest()->paginate(10);
            return view('admin.students.index', compact('students'));
        }

    public function create()
    {
        $categories = \App\Models\SubjectCategory::with('subjects')->orderBy('order')->get();
        return view('admin.students.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'nis' => 'required|string|unique:students,nis',
            'nisn' => 'required|string|unique:students,nisn',
            'guardian_name' => 'nullable|string|max:255',
            'class' => 'required|string',
            'major' => 'required|string',
            'graduation_status' => 'required|in:Lulus,Tidak Lulus',
            'average_grade' => 'nullable|numeric|min:0|max:100',
            'release_date' => 'nullable|date',
            'grades' => 'nullable|array',
            'grades.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $validated['qr_code_token'] = \Illuminate\Support\Str::random(32);
        
        // Pading NISN menjadi 10 digit jika kurang
        if (isset($validated['nisn']) && strlen($validated['nisn']) < 10) {
            $validated['nisn'] = str_pad($validated['nisn'], 10, '0', STR_PAD_LEFT);
        }

        $student = Student::create($validated);

        if ($request->has('grades')) {
            foreach ($request->grades as $subjectId => $grade) {
                if (!is_null($grade)) {
                    \App\Models\Grade::create([
                        'student_id' => $student->id,
                        'subject_id' => $subjectId,
                        'grade' => $grade
                    ]);
                }
            }
        }

        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $categories = \App\Models\SubjectCategory::with('subjects')->orderBy('order')->get();
        $studentGrades = $student->grades->pluck('grade', 'subject_id')->toArray();
        return view('admin.students.edit', compact('student', 'categories', 'studentGrades'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'nis' => 'required|string|unique:students,nis,'.$student->id,
            'nisn' => 'required|string|unique:students,nisn,'.$student->id,
            'guardian_name' => 'nullable|string|max:255',
            'class' => 'required|string',
            'major' => 'required|string',
            'graduation_status' => 'required|in:Lulus,Tidak Lulus',
            'average_grade' => 'nullable|numeric|min:0|max:100',
            'release_date' => 'nullable|date',
            'grades' => 'nullable|array',
            'grades.*' => 'nullable|numeric|min:0|max:100',
        ]);

        // Pading NISN menjadi 10 digit jika kurang
        if (isset($validated['nisn']) && strlen($validated['nisn']) < 10) {
            $validated['nisn'] = str_pad($validated['nisn'], 10, '0', STR_PAD_LEFT);
        }

        $student->update($validated);

        if ($request->has('grades')) {
            foreach ($request->grades as $subjectId => $grade) {
                if (!is_null($grade)) {
                    \App\Models\Grade::updateOrCreate(
                        ['student_id' => $student->id, 'subject_id' => $subjectId],
                        ['grade' => $grade]
                    );
                } else {
                    \App\Models\Grade::where('student_id', $student->id)->where('subject_id', $subjectId)->delete();
                }
            }
        }

        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function deleteAll()
    {
        // Gunakan DB transaction agar aman
        \Illuminate\Support\Facades\DB::transaction(function () {
            // Hapus semua data di tabel grades dulu
            \App\Models\Grade::query()->delete();
            // Baru hapus semua data siswa
            Student::query()->delete();
        });

        return redirect()->route('admin.students.index')->with('success', 'Seluruh data siswa berhasil dikosongkan.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx|max:5120',
        ]);

        try {
            $rows = $this->readExcelRows($request->file('file')->getRealPath());
        } catch (\Throwable $exception) {
            return redirect()
                ->route('admin.students.index')
                ->withErrors([
                    'file' => 'File Excel tidak dapat dibaca. Gunakan file `.xlsx` dari template yang disediakan.',
                ]);
        }

        if (count($rows) < 2) {
            return redirect()
                ->route('admin.students.index')
                ->withErrors([
                    'file' => 'File Excel belum berisi data siswa untuk diimport.',
                ]);
        }

        $headerRow = array_shift($rows);
        $indexMap = $this->buildImportIndexMap($headerRow);
        
        // Map dynamic subjects
        $subjects = \App\Models\Subject::all();
        $subjectIndexMap = [];
        foreach ($subjects as $subject) {
            $normalizedName = $this->normalizeHeader($subject->name);
            foreach ($headerRow as $i => $headerValue) {
                if ($this->normalizeHeader($headerValue) === $normalizedName) {
                    $subjectIndexMap[$subject->id] = $i;
                    break;
                }
            }
        }

        $count = 0;
        $skipped = 0;
        foreach ($rows as $data) {
            if ($this->rowIsEmpty($data)) {
                continue;
            }

            $name = trim((string) $this->getRowValue($data, $indexMap, 'name'));
            $nis  = trim((string) $this->getRowValue($data, $indexMap, 'nis'));
            $nisn = trim((string) $this->getRowValue($data, $indexMap, 'nisn'));
            $class = trim((string) $this->getRowValue($data, $indexMap, 'class'));
            $major = trim((string) $this->getRowValue($data, $indexMap, 'major'));
            $rawStatus = trim((string) $this->getRowValue($data, $indexMap, 'graduation_status'));
            
            // Fix: Excel menyimpan angka sebagai float, "12345" bisa jadi "12345.0"
            // Kita hilangkan ".0" di belakang tanpa menghilangkan "0" di depan
            if ($nis !== '' && is_numeric($nis)) {
                $nis = (str_contains($nis, '.') && str_ends_with($nis, '.0')) ? substr($nis, 0, -2) : $nis;
            }
            if ($nisn !== '' && is_numeric($nisn)) {
                $nisn = (str_contains($nisn, '.') && str_ends_with($nisn, '.0')) ? substr($nisn, 0, -2) : $nisn;
                // Khusus NISN biasanya 10 digit, jika kurang kita tambahkan nol di depan
                if (strlen($nisn) > 0 && strlen($nisn) < 10) {
                    $nisn = str_pad($nisn, 10, '0', STR_PAD_LEFT);
                }
            }
            
            $graduationStatus = null;
            $statusKey = preg_replace('/[^A-Z]/', '', mb_strtoupper($rawStatus));
            if (Str::contains($statusKey, 'LULUS') && ! Str::contains($statusKey, 'TIDAK')) {
                $graduationStatus = 'Lulus';
            } elseif (Str::contains($statusKey, 'TIDAKLULUS') || Str::contains($statusKey, 'TIDAK')) {
                $graduationStatus = 'Tidak Lulus';
            }

            if ($name === '' || $nis === '' || $nisn === '' || !$graduationStatus) {
                $skipped++;
                continue;
            }

            // Check if NISN is already used by another student
            $existingByNisn = Student::where('nisn', $nisn)->where('nis', '!=', $nis)->first();
            if ($existingByNisn) {
                $skipped++;
                continue;
            }

            $student = Student::where('nis', $nis)->first();
            
            $studentData = [
                'name' => $name,
                'birth_place' => $this->getRowValue($data, $indexMap, 'birth_place'),
                'birth_date' => $this->parseExcelDate($this->getRowValue($data, $indexMap, 'birth_date')),
                'birth_place_date' => $this->getRowValue($data, $indexMap, 'birth_place_date'),
                'nisn' => $nisn,
                'guardian_name' => $this->getRowValue($data, $indexMap, 'guardian_name'),
                'class' => $class,
                'major' => $major,
                'graduation_status' => $graduationStatus,
                'average_grade' => $this->parseNumeric($this->getRowValue($data, $indexMap, 'average_grade')),
            ];

            // Jika kolom baru kosong, tapi kolom lama (gabungan) ada isinya, coba pisahkan
            if (!$studentData['birth_place'] && !$studentData['birth_date'] && $studentData['birth_place_date']) {
                $parts = explode(',', $studentData['birth_place_date']);
                if (count($parts) >= 2) {
                    $studentData['birth_place'] = trim($parts[0]);
                    $studentData['birth_date'] = $this->parseExcelDate(trim($parts[1]));
                }
            }

            if (!$student) {
                // Siswa baru, buat token baru
                $studentData['nis'] = $nis;
                $studentData['qr_code_token'] = Str::random(32);
                $student = Student::create($studentData);
            } else {
                // Siswa sudah ada, update data tanpa mengubah token QR
                $student->update($studentData);
            }

            // Import dynamic grades
            foreach ($subjectIndexMap as $subjectId => $colIndex) {
                $gradeValue = isset($data[$colIndex]) ? $this->parseNumeric($data[$colIndex]) : null;
                if (!is_null($gradeValue)) {
                    \App\Models\Grade::updateOrCreate(
                        ['student_id' => $student->id, 'subject_id' => $subjectId],
                        ['grade' => $gradeValue]
                    );
                }
            }

            $count++;
        }

        $message = "$count data siswa berhasil diimport.";
        if ($skipped > 0) {
            $message .= " $skipped baris dilewati karena data belum lengkap atau status tidak valid.";
        }

        return redirect()->route('admin.students.index')->with('success', $message);
    }

    private function parseNumeric($value): ?float
    {
        if (is_null($value) || trim((string)$value) === '') return null;
        return (float) str_replace(',', '.', (string)$value);
    }

    private function parseExcelDate($value): ?string
    {
        if (!$value) return null;
        
        $value = trim((string)$value);
        
        // Jika nilai adalah numerik (Excel serial date)
        if (is_numeric($value) && (float)$value > 10000) {
            $unixDate = ($value - 25569) * 86400;
            return date('Y-m-d', $unixDate);
        }
        
        // Mapping bulan Indonesia ke Inggris untuk Carbon
        $months = [
            'januari' => 'January', 'februari' => 'February', 'maret' => 'March',
            'april' => 'April', 'mei' => 'May', 'juni' => 'June',
            'juli' => 'July', 'agustus' => 'August', 'september' => 'September',
            'oktober' => 'October', 'november' => 'November', 'desember' => 'December'
        ];
        
        $lowerValue = mb_strtolower($value);
        foreach ($months as $id => $en) {
            if (str_contains($lowerValue, $id)) {
                $value = str_ireplace($id, $en, $value);
                break;
            }
        }
        
        // Jika sudah string tanggal
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function export()
    {
        $students = Student::with('grades')->get();
        $subjects = \App\Models\Subject::orderBy('id')->get();
        
        $headers = [
            'NAMA', 'TEMPAT LAHIR', 'TANGGAL LAHIR', 'NIS', 'NISN', 'NAMA ORANG TUA', 'KELAS', 'JURUSAN', 'STATUS KELULUSAN', 'RATA-RATA NILAI'
        ];
        foreach ($subjects as $subject) {
            $headers[] = $subject->name;
        }

        $rows = [$headers];

        foreach ($students as $student) {
            $studentGrades = $student->grades->pluck('grade', 'subject_id')->toArray();
            $row = [
                $student->name,
                $student->birth_place,
                $student->birth_date,
                $student->nis,
                $student->nisn,
                $student->guardian_name,
                $student->class,
                $student->major,
                $student->graduation_status,
                $student->average_grade,
            ];
            foreach ($subjects as $subject) {
                $row[] = $studentGrades[$subject->id] ?? '';
            }
            $rows[] = $row;
        }

        $temporaryBasePath = tempnam(sys_get_temp_dir(), 'export_siswa_');
        @unlink($temporaryBasePath);
        $xlsxPath = $temporaryBasePath.'.xlsx';

        $this->createExcelWorkbook($rows, $xlsxPath);

        return response()->download(
            $xlsxPath,
            'data_siswa_'.date('Ymd_His').'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    public function download(Student $student)
    {
        return view('students.skl', compact('student'));
    }

    public function template()
    {
        $subjects = \App\Models\Subject::orderBy('id')->get();
        $headers = ['Nama', 'Tempat Lahir', 'Tanggal Lahir', 'NIS', 'NISN', 'Nama Orang Tua/Wali', 'Kelas', 'Jurusan', 'Status', 'Rata-rata Nilai'];
        foreach ($subjects as $subject) {
            $headers[] = $subject->name;
        }

        $sampleData = ['Budi Santoso', 'Sukabumi', '2007-05-10', '12345', '0012345678', 'Ahmad Santoso', 'XII', 'TKR', 'Lulus', '85.50'];
        foreach ($subjects as $subject) {
            $sampleData[] = '85';
        }

        $xlsxPath = storage_path('app/public/template_siswa.xlsx');
        $this->createExcelWorkbook([$headers, $sampleData], $xlsxPath);

        return response()->download(
            $xlsxPath,
            'template_import_siswa.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    private function buildImportIndexMap(array $header): array
    {
        $setting = Setting::first();
        $indexMap = [];

        foreach ($header as $i => $col) {
            $key = $this->normalizeHeader($col);
            if (in_array($key, ['nama', 'nama siswa', 'name'], true)) {
                $indexMap['name'] = $i;
            } elseif (in_array($key, ['tempat lahir', 'birth_place'], true)) {
                $indexMap['birth_place'] = $i;
            } elseif (in_array($key, ['tanggal lahir', 'birth_date'], true)) {
                $indexMap['birth_date'] = $i;
            } elseif (in_array($key, ['nis', 'nomor induk siswa', 'no induk'], true)) {
                $indexMap['nis'] = $i;
            } elseif (in_array($key, ['nisn', 'nomor induk siswa nasional'], true)) {
                $indexMap['nisn'] = $i;
            } elseif (in_array($key, ['nama orang tua/wali', 'nama orang tua / wali', 'nama orang tua', 'nama wali', 'guardian name'], true)) {
                $indexMap['guardian_name'] = $i;
            } elseif (in_array($key, ['kelas', 'class'], true)) {
                $indexMap['class'] = $i;
            } elseif (in_array($key, ['jurusan', 'major'], true)) {
                $indexMap['major'] = $i;
            } elseif (in_array($key, ['status', 'graduation status', 'status kelulusan'], true)) {
                $indexMap['graduation_status'] = $i;
            } elseif (in_array($key, ['rata-rata nilai', 'rata rata nilai', 'rata-rata', 'nilai', 'average', 'average grade'], true)) {
                $indexMap['average_grade'] = $i;
            } elseif (in_array($key, ['tempat dan tanggal lahir', 'ttl', 'tempat tanggal lahir', 'birth place date'], true)) {
                $indexMap['birth_place_date'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_pai, ['pendidikan agama', 'pai', 'agama'])) {
                $indexMap['grade_pai'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_pkn, ['pkn', 'pendidikan pancasila', 'ppkn'])) {
                $indexMap['grade_pkn'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_indo, ['bahasa indonesia', 'indo'])) {
                $indexMap['grade_indo'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_mtk, ['matematika', 'mtk'])) {
                $indexMap['grade_mtk'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_sejarah, ['sejarah indonesia', 'sejarah'])) {
                $indexMap['grade_sejarah'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_inggris, ['bahasa inggris', 'inggris'])) {
                $indexMap['grade_inggris'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_seni, ['seni budaya', 'seni'])) {
                $indexMap['grade_seni'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_penjas, ['penjas', 'pjok', 'olahraga'])) {
                $indexMap['grade_penjas'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_sunda, ['bahasa sunda', 'sunda'])) {
                $indexMap['grade_sunda'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_simkomdig, ['simkomdig', 'simulasi digital'])) {
                $indexMap['grade_simkomdig'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_dasar_keahlian, ['dasar program keahlian', 'dasar keahlian'])) {
                $indexMap['grade_dasar_keahlian'] = $i;
            } elseif ($this->matchDynamicHeader($key, $setting->label_kompetensi_keahlian, ['kompetensi keahlian grade', 'nilai kompetensi keahlian'])) {
                $indexMap['grade_kompetensi_keahlian'] = $i;
            }
        }

        return $indexMap;
    }

    private function matchDynamicHeader(string $normalizedValue, ?string $customLabel, array $defaults): bool
    {
        if ($customLabel && $normalizedValue === $this->normalizeHeader($customLabel)) {
            return true;
        }

        foreach ($defaults as $default) {
            if ($normalizedValue === $this->normalizeHeader($default)) {
                return true;
            }
        }

        return false;
    }

    private function normalizeHeader(mixed $value): string
    {
        $value = trim((string) $value);
        $value = preg_replace('/[\x{FEFF}\x{200B}]/u', '', $value);
        $value = preg_replace('/\s+/', ' ', $value);

        return mb_strtolower($value);
    }

    private function getRowValue(array $row, array $indexMap, string $field): ?string
    {
        if (! isset($indexMap[$field])) {
            return null;
        }

        return isset($row[$indexMap[$field]]) ? (string) $row[$indexMap[$field]] : null;
    }

    private function rowIsEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function createExcelWorkbook(array $rows, string $destinationPath): void
    {
        $tempDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'xlsx_'.Str::random(12);
        $sheetDirectory = $tempDir.DIRECTORY_SEPARATOR.'xl'.DIRECTORY_SEPARATOR.'worksheets';
        $relationDirectory = $tempDir.DIRECTORY_SEPARATOR.'_rels';
        $workbookRelationDirectory = $tempDir.DIRECTORY_SEPARATOR.'xl'.DIRECTORY_SEPARATOR.'_rels';

        if (! mkdir($sheetDirectory, 0777, true) && ! is_dir($sheetDirectory)) {
            throw new RuntimeException('Gagal membuat direktori workbook sementara.');
        }

        if (! is_dir($relationDirectory)) {
            mkdir($relationDirectory, 0777, true);
        }

        if (! is_dir($workbookRelationDirectory)) {
            mkdir($workbookRelationDirectory, 0777, true);
        }

        $sheetRowsXml = '';
        foreach ($rows as $rowIndex => $row) {
            $cellsXml = '';
            foreach ($row as $columnIndex => $value) {
                $cellReference = $this->columnLetter($columnIndex).($rowIndex + 1);
                $escapedValue = $this->escapeXml((string) $value);
                $cellsXml .= '<c r="'.$cellReference.'" t="inlineStr"><is><t>'.$escapedValue.'</t></is></c>';
            }

            $sheetRowsXml .= '<row r="'.($rowIndex + 1).'">'.$cellsXml.'</row>';
        }

        file_put_contents($tempDir.DIRECTORY_SEPARATOR.'[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>');

        file_put_contents($relationDirectory.DIRECTORY_SEPARATOR.'.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>');

        file_put_contents($tempDir.DIRECTORY_SEPARATOR.'xl'.DIRECTORY_SEPARATOR.'workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Data Siswa" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>');

        file_put_contents($workbookRelationDirectory.DIRECTORY_SEPARATOR.'workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>');

        file_put_contents($tempDir.DIRECTORY_SEPARATOR.'xl'.DIRECTORY_SEPARATOR.'styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
            .'<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/></cellXfs>'
            .'</styleSheet>');

        file_put_contents($sheetDirectory.DIRECTORY_SEPARATOR.'sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetData>'.$sheetRowsXml.'</sheetData>'
            .'</worksheet>');

        try {
            $this->zipDirectory($tempDir, $destinationPath);
        } finally {
            $this->deleteDirectory($tempDir);
        }
    }

    private function zipDirectory(string $sourcePath, string $destinationPath): void
    {
        if (class_exists('ZipArchive')) {
            $zip = new \ZipArchive();
            if ($zip->open($destinationPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Gagal membuat file zip: '.$destinationPath);
            }

            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($sourcePath, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $name => $file) {
                if (! $file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen(realpath($sourcePath)) + 1);
                    $relativePath = str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
                    $zip->addFile($filePath, $relativePath);
                }
            }

            if (! $zip->close()) {
                throw new RuntimeException('Gagal menutup file zip: '.$destinationPath);
            }

            return;
        }

        // Fallback: PowerShell (Windows)
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $psCommand = sprintf(
                'powershell -NoProfile -NonInteractive -Command "Add-Type -AssemblyName System.IO.Compression.FileSystem; [System.IO.Compression.ZipFile]::CreateFromDirectory(\'%s\', \'%s\')"',
                str_replace("'", "''", $sourcePath),
                str_replace("'", "''", $destinationPath)
            );
            exec($psCommand, $output, $returnCode);
            if ($returnCode === 0 && file_exists($destinationPath)) {
                return;
            }
        }

        // Fallback: Zip Command (Linux/Hosting)
        $zipCommand = sprintf('cd %s && zip -r %s .', escapeshellarg($sourcePath), escapeshellarg($destinationPath));
        exec($zipCommand, $output, $returnCode);
        if ($returnCode === 0 && file_exists($destinationPath)) {
            return;
        }

        throw new RuntimeException('Fitur ZipArchive tidak aktif dan tidak ada alat kompresi sistem (PowerShell/zip) yang tersedia.');
    }

    private function readExcelRows(string $filePath): array
    {
        $tempDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'xlsx_read_'.Str::random(12);
        if (! mkdir($tempDir, 0777, true) && ! is_dir($tempDir)) {
            throw new RuntimeException('Gagal membuat direktori baca sementara.');
        }

        try {
            $unzipped = false;

            // Method 1: ZipArchive
            if (class_exists('ZipArchive')) {
                $zip = new \ZipArchive();
                if ($zip->open($filePath) === true) {
                    $zip->extractTo($tempDir);
                    $zip->close();
                    $unzipped = true;
                }
            }

            // Fallback: PowerShell (Windows)
            if (! $unzipped && strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $psCommand = sprintf(
                    'powershell -NoProfile -NonInteractive -Command "Add-Type -AssemblyName System.IO.Compression.FileSystem; [System.IO.Compression.ZipFile]::ExtractToDirectory(\'%s\', \'%s\')"',
                    str_replace("'", "''", $filePath),
                    str_replace("'", "''", $tempDir)
                );
                exec($psCommand, $output, $returnCode);
                if ($returnCode === 0) $unzipped = true;
            }

            if (! $unzipped) throw new RuntimeException('Gagal mengekstrak file Excel.');

            $sharedStrings = [];
            $sharedStringsPath = $tempDir.DIRECTORY_SEPARATOR.'xl'.DIRECTORY_SEPARATOR.'sharedStrings.xml';
            if (file_exists($sharedStringsPath)) {
                $xmlStrings = simplexml_load_file($sharedStringsPath);
                if ($xmlStrings) {
                    // Gunakan local-name() untuk mengabaikan namespace prefix
                    $siElements = $xmlStrings->xpath('//*[local-name()="si"]');
                    foreach ($siElements as $si) {
                        $text = '';
                        $tElements = $si->xpath('.//*[local-name()="t"]');
                        foreach ($tElements as $t) {
                            $text .= (string) $t;
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }

            $sheetPath = $tempDir.DIRECTORY_SEPARATOR.'xl'.DIRECTORY_SEPARATOR.'worksheets'.DIRECTORY_SEPARATOR.'sheet1.xml';
            if (! file_exists($sheetPath)) throw new RuntimeException('Gagal menemukan data sheet Excel.');

            $xmlSheet = simplexml_load_file($sheetPath);
            if (!$xmlSheet) throw new RuntimeException('Gagal memuat XML sheet Excel.');

            $rows = [];
            // Gunakan local-name() untuk mengambil semua baris
            $rowElements = $xmlSheet->xpath('//*[local-name()="row"]');
            
            foreach ($rowElements as $row) {
                $rowData = [];
                // Ambil semua sel dalam baris ini
                $cellElements = $row->xpath('.//*[local-name()="c"]');
                
                foreach ($cellElements as $cell) {
                    $reference = (string) $cell['r'];
                    if (!$reference) continue;
                    
                    $columnIndex = $this->getColumnIndex($reference);
                    $type = (string) $cell['t'];
                    
                    // Ambil nilai dari tag <v>
                    $vElements = $cell->xpath('.//*[local-name()="v"]');
                    $value = isset($vElements[0]) ? (string) $vElements[0] : '';

                    if ($type === 's') {
                        $value = $sharedStrings[(int) $value] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $isElements = $cell->xpath('.//*[local-name()="is"]//*[local-name()="t"]');
                        $value = isset($isElements[0]) ? (string) $isElements[0] : '';
                    }

                    $rowData[$columnIndex] = $value;
                }
                
                if (! empty($rowData)) {
                    $maxIndex = max(array_keys($rowData));
                    $fullRow = [];
                    for ($i = 0; $i <= $maxIndex; $i++) {
                        $fullRow[] = $rowData[$i] ?? '';
                    }
                    $rows[] = $fullRow;
                }
            }

            return $rows;
        } finally {
            $this->deleteDirectory($tempDir);
        }
    }

    private function getZipEntryContent(\ZipArchive $zip, string $entryName): ?string
    {
        $content = $zip->getFromName($entryName);
        if ($content === false) {
            // Try with backslashes just in case
            $content = $zip->getFromName(str_replace('/', '\\', $entryName));
        }

        return $content !== false ? $content : null;
    }

    private function getColumnIndex(string $reference): int
    {
        preg_match('/^[A-Z]+/', $reference, $matches);
        $letters = $matches[0];
        $index = 0;
        foreach (str_split($letters) as $char) {
            $index = ($index * 26) + (ord($char) - ord('A') + 1);
        }

        return $index - 1;
    }

    private function columnLetter(int $index): string
    {
        $index++;
        $letters = '';

        while ($index > 0) {
            $remainder = ($index - 1) % 26;
            $letters = chr(65 + $remainder).$letters;
            $index = (int) floor(($index - 1) / 26);
        }

        return $letters;
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function deleteDirectory(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        $items = scandir($directory);
        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $path = $directory.DIRECTORY_SEPARATOR.$item;
            if (is_dir($path)) {
                $this->deleteDirectory($path);
            } elseif (file_exists($path)) {
                unlink($path);
            }
        }

        rmdir($directory);
    }
}
