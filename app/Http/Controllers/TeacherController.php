<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('batches')->get();
        $batches  = DB::table('batches')->get();

        return view('TeacherModule.teacher_module', compact('teachers', 'batches'));
    }

    public function store(Request $request)
    {
        // $request->validate([
        //     'teacher_name' => 'required',
        //     'email'        => 'required|email|unique:users,email',
        //     'mobile'       => 'required|digits_between:10,15|unique:users,mobile',
        //     'password'     => 'required|min:6',
        //     'batch_ids'    => 'required|array|min:1',
        //     'batch_ids.*'  => 'exists:batches,id',
        // ]);
        try {
            $request->validate([
                'teacher_name' => 'required|string|max:255',
                'email'        => 'required|email|unique:users,email',
                'password'     => 'required|min:6',
                'batch_ids'    => 'required|array|min:1',
                'batch_ids.*'  => 'exists:batches,id',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('teacher_module.index')
                ->with('error', 'Email or mobile number already exists. Please use a different one.');
        }

        // users table এ insert
        $user = User::create([
            'name'     => $request->teacher_name,
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => 'teacher',
        ]);

        // teachers table এ insert
        $teacher = Teacher::create([
            'teacher_id'    => $user->id,
            'teacher_name'  => $request->teacher_name,
            'teacher_email' => $request->email,
            'password'      => $request->password,
        ]);

        // pivot: batch assign
        $teacher->batches()->sync($request->batch_ids);

        return redirect()->route('teacher_module.index')
            ->with('success', 'Teacher added successfully.');
    }

    public function update(Request $request, $id)
    {

        $teacher = Teacher::findOrFail($id);
        $user    = User::where('id', $teacher->teacher_id)->firstOrFail();


        // users table update
        $userData = [
            'name'   => $request->teacher_name,
            'email'  => $request->email,
        ];

        // teachers table update
        $teacherData = [
            'teacher_name'  => $request->teacher_name,
            'teacher_email' => $request->email,
        ];

        // password শুধু দিলে update হবে
        if ($request->filled('password')) {
            $userData['password']    = $request->password;
            $teacherData['password'] = $request->password;
        }

        $user->update($userData);
        $teacher->update($teacherData);

        // batch sync (পুরনো সরিয়ে নতুন assign)
        $teacher->batches()->sync($request->batch_ids);

        return redirect()->route('teacher_module.index')
            ->with('success', 'Teacher updated successfully.');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);

        // pivot detach → teacher delete → user delete
        $teacher->batches()->detach();
        User::where('id', $teacher->teacher_id)->delete();
        $teacher->delete();

        return redirect()->route('teacher_module.index')
            ->with('success', 'Teacher deleted successfully.');
    }
}
