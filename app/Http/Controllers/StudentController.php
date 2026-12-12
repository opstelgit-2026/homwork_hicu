<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\StudentEnrollment;
use App\Models\Teacher;
use App\Models\TeacherBatch;
use App\Models\User;
use App\Models\WrittingModuleType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function list(Request $request)
    {
        // $module_type = WrittingModuleType::orderBy('id', 'desc')->get();
        // // $student_batch = Batch::orderBy('id', 'desc')->get();
        // // $enrolled_students = StudentEnrollment::orderBy('id', 'desc')->get();
        // $student_batch = Batch::get();

        // $query = StudentEnrollment::query();

        // if ($request->filled('batch_id')) {
        //     $query->where('batch', $request->batch_id);
        // }

        // if (auth()->user()->role == 'teacher') {
        //     $user_id = auth()->user()->id;

        //     $teacher = Teacher::where('teacher_id', $user_id)->first();

        //     $batch_ids = $teacher
        //         ? TeacherBatch::where('teacher_id', $teacher->id)->pluck('batch_id')
        //         : collect();

        //     $enrolled_students = $query->orderBy('id', 'desc')->get();
        // } else {
        //     $enrolled_students = $query->orderBy('id', 'desc')->get();
        // }

        $module_type = WrittingModuleType::orderBy('id', 'desc')->get();

        $query = StudentEnrollment::query();

        if (auth()->user()->role == 'teacher') {
            $user_id = auth()->user()->id;

            $teacher = Teacher::where('teacher_id', $user_id)->first();

            $batch_ids = $teacher
                ? TeacherBatch::where('teacher_id', $teacher->id)->pluck('batch_id')
                : collect();

            $query->whereIn('batch', $batch_ids);

            $student_batch = Batch::whereIn('id', $batch_ids)->get();
        } else {
            $student_batch = Batch::get();
        }

        if ($request->filled('batch_id')) {
            $query->where('batch', $request->batch_id);
        }

        $enrolled_students = $query->orderBy('id', 'desc')->get();


        return view('StudentModule.student_module', compact('module_type', 'enrolled_students', 'student_batch'));
    }

    public function student_list(Request $request)
    {
        $module_type = WrittingModuleType::orderBy('id', 'desc')->get();
        $student_batch = Batch::orderBy('id', 'desc')->get();
        $enrolled_students = StudentEnrollment::orderBy('id', 'DESC')->get();
        return view('StudentModule.student_module_list', compact('module_type', 'enrolled_students', 'student_batch'));
    }

    public function store(Request $request)
    {
        // Validate input


        // $validator = Validator::make($request->all(), [
        //     'email' => 'required|email|unique:users,email',
        //     'phone_number' => 'required',
        // ]);
        // if ($validator->fails()) {
        //     return redirect()->back()->withErrors($validator)->withInput()->with('error', 'something went wrong try again');
        // }

        // // Generate unique password
        // do {
        //     $password = random_int(10000000, 99999999); // better than rand()
        // } while (StudentEnrollment::where('password', $password)->exists());

        // // Create user
        // $user = User::create([
        //     'name' => $request->student_name,
        //     'email' => $request->email,
        //     'batch' => $request->batch_name,
        //     'mobile' => $request->phone_number,
        //     'password' => Hash::make($password),
        // ]);

        // // Create enrollment
        // StudentEnrollment::create([
        //     'student_id' => $user->id,
        //     'exam_name' => $request->student_name,
        //     'batch' => $request->batch_name,
        //     'student_email' => $request->email,
        //     'student_phone' => $request->phone_number,
        //     'student_type' => $request->type_name,
        //     'password' => $password,
        // ]);

        // return redirect()->back()->with('success', 'Student enrollment created successfully!');


        // return redirect()->back()->with('success', 'Student enrollment created successfully!');
        // Validation
        $validator = Validator::make($request->all(), [
            'student_name' => 'required|string|max:255',
            'password' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'nullable|min:11|max:15',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Something went wrong, try again');
        }

        DB::beginTransaction();

        try {


            // Create User
            $user = User::create([
                'name' => $request->student_name,
                'email' => $request->email,
                'batch' => $request->batch_name,
                'mobile' => $request->phone_number,
                'password' => $request->password,
            ]);

            // Create Enrollment
            StudentEnrollment::create([
                'student_id' => $user->id,
                'exam_name' => $request->student_name,
                'batch' => $request->batch_name,
                'student_email' => $request->email,
                'student_phone' => $request->phone_number,
                'password' => $request->password,
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Student enrollment created successfully!');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        StudentEnrollment::where('student_id', $request->id)->delete();
        User::where('id', $request->id)->delete();
        return redirect()->back()->with('success', 'Student enrollment deleted successfully!');
    }

    public function exits(Request $request)
    {
        $exists = StudentEnrollment::where('student_id', $request->student_id)->first();
        return response()->json($exists);
        // return response()->json(['exists' => $exists]);
    }

    public function hicu_homework_registration(Request $request)
    {
        $module_type = WrittingModuleType::orderBy('id', 'desc')->get();
        $student_batch = Batch::orderBy('id', 'desc')->get();
        return view('hicu_public_registation.hicu_public_registation', compact('module_type', 'student_batch'));
    }

    public function hicu_homework_registration_store(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required',
        ]);

        // Generate unique password

        // Create user
        $user = User::create([
            'name' => $request->student_name,
            'email' => $request->email,
            'batch' => $request->batch_name,
            'mobile' => $request->phone_number,
            'password' =>  $request->password,
        ]);

        // Create enrollment
        StudentEnrollment::create([
            'student_id' => $user->id,
            'exam_name' => $request->student_name,
            'batch' => $request->batch_name,
            'student_email' => $request->email,
            'student_phone' => $request->phone_number,
            'student_type' => $request->type_name,
            'password' =>  $request->password,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration successful! Please login.');
    }

    public function downloadSampleCsv()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sample_students.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['student_name', 'email', 'phone_number', 'password']);
            fputcsv($file, ['John Doe', 'john@example.com', '01623627865', '123456']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    // public function importCsv(Request $request)
    // {
    //     $request->validate([
    //         'batch_id' => 'required|exists:batches,id',
    //         'csv_file' => 'required|file|mimes:csv,txt|max:2048',
    //     ]);

    //     $batchId = $request->batch_id;
    //     $path    = $request->file('csv_file')->getRealPath();
    //     $handle  = fopen($path, 'r');

    //     if (!$handle) {
    //         return redirect()->back()->with('error', 'CSV file open করা যায়নি।');
    //     }

    //     $header   = array_map('trim', fgetcsv($handle));
    //     $errors   = [];
    //     $imported = 0;
    //     $rowNum   = 1;

    //     DB::beginTransaction();
    //     try {
    //         while (($row = fgetcsv($handle)) !== false) {
    //             $rowNum++;

    //             if (count($row) !== count($header)) {
    //                 $errors[] = "Row {$rowNum}: column count mismatch, skipped.";
    //                 continue;
    //             }

    //             $data = array_combine($header, array_map('trim', $row));

    //             if (empty($data['student_name'])) {
    //                 $errors[] = "Row {$rowNum}: student_name খালি, skipped.";
    //                 continue;
    //             }
    //             if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    //                 $errors[] = "Row {$rowNum}: email invalid, skipped.";
    //                 continue;
    //             }
    //             if (User::where('email', $data['email'])->exists()) {
    //                 $errors[] = "Row {$rowNum}: {$data['email']} already exists, skipped.";
    //                 continue;
    //             }
    //             if (!empty($data['phone_number']) && User::where('mobile', $data['phone_number'])->exists()) {
    //                 $errors[] = "Row {$rowNum}: phone {$data['phone_number']} already exists, skipped.";
    //                 continue;
    //             }

    //             do {
    //                 $password = random_int(10000000, 99999999);
    //             } while (StudentEnrollment::where('password', $password)->exists());

    //             $user = User::create([
    //                 'name'     => $data['student_name'],
    //                 'email'    => $data['email'],
    //                 'batch'    => $batchId,               // ← modal থেকে selected batch
    //                 'mobile'   => $data['phone_number'] ?? null,
    //                 'password' => Hash::make($password),
    //             ]);

    //             StudentEnrollment::create([
    //                 'student_id'    => $user->id,
    //                 'exam_name'     => $data['student_name'],
    //                 'batch'         => $batchId,           // ← modal থেকে selected batch
    //                 'student_email' => $data['email'],
    //                 'student_phone' => $data['phone_number'] ?? null,
    //                 'student_type'  => $data['type_name']   ?? null,
    //                 'password'      => $password,
    //             ]);

    //             $imported++;
    //         }

    //         fclose($handle);
    //         DB::commit();

    //         $message = "{$imported} student(s) imported successfully.";
    //         if (!empty($errors)) $message .= ' কিছু row skip হয়েছে।';

    //         return redirect()->back()
    //             ->with('success', $message)
    //             ->with('import_errors', $errors);
    //     } catch (\Exception $e) {
    //         fclose($handle);
    //         DB::rollBack();
    //         return redirect()->back()->with('error', $e->getMessage());
    //     }
    // }
    public function importCsv(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $batchId = $request->batch_id;
        $path    = $request->file('csv_file')->getRealPath();
        $handle  = fopen($path, 'r');

        if (!$handle) {
            return redirect()->back()->with('error', 'CSV file open করা যায়নি।');
        }

        $header   = array_map('trim', fgetcsv($handle));
        $errors   = [];
        $imported = 0;
        $rowNum   = 1;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle)) !== false) {
                $rowNum++;

                if (count($row) !== count($header)) {
                    $errors[] = "Row {$rowNum}: column count mismatch, skipped.";
                    continue;
                }

                $data = array_combine($header, array_map('trim', $row));

                if (empty($data['student_name'])) {
                    $errors[] = "Row {$rowNum}: student_name খালি, skipped.";
                    continue;
                }
                if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Row {$rowNum}: email invalid, skipped.";
                    continue;
                }
                if (User::where('email', $data['email'])->exists()) {
                    $errors[] = "Row {$rowNum}: {$data['email']} already exists, skipped.";
                    continue;
                }
                if (!empty($data['phone_number']) && User::where('mobile', $data['phone_number'])->exists()) {
                    $errors[] = "Row {$rowNum}: phone {$data['phone_number']} already exists, skipped.";
                    continue;
                }

                // CSV থেকে password নেবে, খালি থাকলে skip
                if (empty($data['password'])) {
                    $errors[] = "Row {$rowNum}: password খালি, skipped.";
                    continue;
                }

                $plainPassword = $data['password'];

                $user = User::create([
                    'name'     => $data['student_name'],
                    'email'    => $data['email'],
                    'batch'    => $batchId,
                    'mobile'   => $data['phone_number'] ?? null,
                    'password' => Hash::make($plainPassword),
                ]);

                StudentEnrollment::create([
                    'student_id'    => $user->id,
                    'exam_name'     => $data['student_name'],
                    'batch'         => $batchId,
                    'student_email' => $data['email'],
                    'student_phone' => $data['phone_number'] ?? null,
                    'student_type'  => $data['type_name']   ?? null,
                    'password'      => $plainPassword,         // plain text store
                ]);

                $imported++;
            }

            fclose($handle);
            DB::commit();

            $message = "{$imported} student(s) imported successfully.";
            if (!empty($errors)) $message .= ' কিছু row skip হয়েছে।';

            return redirect()->back()
                ->with('success', $message)
                ->with('import_errors', $errors);
        } catch (\Exception $e) {
            fclose($handle);
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
