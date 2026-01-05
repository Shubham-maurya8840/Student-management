<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\File;

class StudentController extends Controller
{
    /* List Students */
    public function index(Request $request)
    {
        $query = Student::query();

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%")
                ->orWhere('roll_number', 'like', "%{$request->search}%");
            });
        }

        // Filters
        if ($request->department) {
            $query->where('department', $request->department);
        }

        if ($request->semester) {
            $query->where('semester', $request->semester);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        return view('students.index', compact('students'));
    }

    /* Create Form */
    public function create()
    {
        return view('students.create');
    }

    /* Store Student */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|regex:/^[0-9]{10}$/',
            'department' => 'required',
            'semester' => 'required|integer|min:1|max:8',
            'gpa' => 'nullable|numeric|min:0|max:10',
        ]);

        Student::create([
            'roll_number' => 'RN-' . time(), // auto roll number
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'department' => $request->department,
            'semester' => $request->semester,
            'gpa' => $request->gpa,
            'address' => $request->address,
            'admission_date' => $request->admission_date,
            'status'      => $request->status ?? 1,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student registered successfully!');
    }

    /* Edit Form */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /* Update Student */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|regex:/^[0-9]{10}$/',
            'department' => 'required',
            'semester' => 'required|min:1|max:8',
            'gpa' => 'nullable|min:0|max:10',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    /* Soft Delete */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    /* Bulk Delete */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array'
        ]);

        $count = Student::whereIn('id', $request->ids)->delete();

        return back()->with('success', "$count students deleted successfully!");
    }

    /* Bulk Status Update */
    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'status' => 'required'
        ]);

        $statusValue = strtolower($request->status) === 'active' ? 1 : 0;

        $count = Student::whereIn('id', $request->ids)
            ->update(['status' => $statusValue]);

        return back()->with(
            'success',
            "$count students updated to " . ucfirst($request->status) . " status!"
        );
    }



    public function exportExcel()
    {
        $students = Student::all();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $headers = [
            'Roll Number', 'Name', 'Email', 'Phone',
            'Department', 'Semester', 'GPA',
            'Status', 'Created At'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col.'1', $header);
            $sheet->getStyle($col.'1')->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        // Data
        $row = 2;
        foreach ($students as $student) {
            $sheet->setCellValue('A'.$row, $student->roll_number);
            $sheet->setCellValue('B'.$row, $student->name);
            $sheet->setCellValue('C'.$row, $student->email);
            $sheet->setCellValue('D'.$row, $student->phone);
            $sheet->setCellValue('E'.$row, $student->department);
            $sheet->setCellValue('F'.$row, $student->semester);
            $sheet->setCellValue('G'.$row, $student->gpa);
            $sheet->setCellValue('H'.$row, $student->status);
            $sheet->setCellValue('I'.$row, $student->created_at);
            $row++;
        }

        $fileName = 'students_' . date('Y_m_d') . '.xlsx';
        $filePath = storage_path('app/public/' . $fileName);

        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        $path = $request->file('file')->getRealPath();
        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $successCount = 0;
        $errors = [];

        foreach ($rows as $index => $row) {

            // Skip header
            if ($index === 0) continue;

            $data = [
                'name'       => $row[1] ?? null,
                'email'      => $row[2] ?? null,
                'phone'      => $row[3] ?? null,
                'department' => $row[4] ?? null,
                'semester'   => $row[5] ?? null,
                'gpa'        => $row[6] ?? null,
            ];

            // Validation
            if (!$data['name']) {
                $errors[] = "Row ".($index+1).": Missing required field 'Name'";
                continue;
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Row ".($index+1).": Invalid email format";
                continue;
            }

            if (Student::where('email', $data['email'])->exists()) {
                $errors[] = "Row ".($index+1).": Email '{$data['email']}' already exists";
                continue;
            }

            if (!preg_match('/^[0-9]{10}$/', $data['phone'])) {
                $errors[] = "Row ".($index+1).": Phone number invalid format";
                continue;
            }

            if ($data['semester'] < 1 || $data['semester'] > 8) {
                $errors[] = "Row ".($index+1).": Semester must be between 1-8";
                continue;
            }

            if ($data['gpa'] !== null && ($data['gpa'] < 0 || $data['gpa'] > 10)) {
                $errors[] = "Row ".($index+1).": GPA must be between 0-10";
                continue;
            }

            // Insert
            Student::create([
                'roll_number' => 'RN-' . time() . rand(100,999),
                'name'        => $data['name'],
                'email'       => $data['email'],
                'phone'       => $data['phone'],
                'department'  => $data['department'],
                'semester'    => $data['semester'],
                'gpa'         => $data['gpa'],
                'status'      => 'Active',
            ]);

            $successCount++;
        }

        return back()->with([
            'success' => "$successCount students imported successfully!",
            'import_errors' => $errors
        ]);
    }



}
