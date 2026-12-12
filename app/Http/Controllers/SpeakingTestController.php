<?php

namespace App\Http\Controllers;

use App\Models\DayWiseAssignModule;
use App\Models\DayWiseModule;
use App\Models\Result;
use App\Models\SpeakingModule;
use App\Models\SpeakingQuestion;
use App\Models\SpeakingTest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SpeakingTestController extends Controller
{

    public function speaking_test(Request $request)
    {

        $student_id = $request->student_id;
        $day_assign_module_day_id = $request->day_id;
        $day_assign_module = DayWiseAssignModule::where('day_id', $day_assign_module_day_id)->first();
        $speaking_module_id = $day_assign_module->speaking_module_id;


        $module = SpeakingQuestion::where('day_id', $day_assign_module_day_id)->where('speaking_module_id', $speaking_module_id)->orderBy('id', 'asc')->first();

        if (!$module) {
            return redirect()->back()->with('error', 'No question found for this module.');
        }
        return view('SpeakingTestModule.speaking_test_question', compact('module', 'student_id', 'day_assign_module_day_id', 'speaking_module_id'));
    }


    public function speaking_test_store(Request $request)
    {
        // dd($request->all());
        $student_id = $request->student_id;
        $day_id = $request->day_id;

        $data = User::where('id', auth()->user()->id)->first();

        DayWiseModule::where('id', $request->day_id)->update([
            'speaking' => 1
        ]);

        $audioPaths = [];
        $fields = [
            'speaking_audio_part_one',
            'speaking_audio_part_two',
            'speaking_audio_part_three'
        ];

        foreach ($fields as $field) {
            if ($request->filled($field)) {
                $base64  = preg_replace('/^data:audio\/\w+;base64,/', '', $request->input($field));
                $decoded = base64_decode($base64);
                $fileName = $field . '_' . $request->student_id . '_' . time() . '.webm';
                Storage::disk('public')->put('audio/speaking/' . $fileName, $decoded);
                $audioPaths[$field] = $fileName;
            } else {
                $audioPaths[$field] = null;
            }
        }

        SpeakingTest::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'day_id'     => $request->day_id,
                'test_id'    => $request->test_id,
            ],
            [
                'speaking_audio_part_one'   => $audioPaths['speaking_audio_part_one'],
                'speaking_audio_part_two'   => $audioPaths['speaking_audio_part_two'],
                'speaking_audio_part_three' => $audioPaths['speaking_audio_part_three'],
            ]
        );

        Result::updateOrCreate(
            [
                'day_id' => $request->day_id,
                'student_id' => Auth::user()->id,
                'batch_id' => $data->batch,
            ],
            [
                'speaking_id' => $request->test_id
            ]
        );

        // return redirect()->back();
        return redirect()->route('day_wise_module.show_day_wise_module_complete', ['day_id' => $day_id, 'student_id' => $student_id])->with('success', 'Speaking test submitted successfully!');
    }

    public function speaking_test_result(Request $request)
    {
        $speaking_test = SpeakingTest::first();

        return view('SpeakingTestModule.speaking_test_question_wise_result', compact('speaking_test'));
    }

    public function speaking_test_result_feedback(Request $request)
    {

        SpeakingTest::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'day_id'     => $request->day_id,
                'test_id'    => $request->speaking_id,
            ],
            [
                'teachers_feedback'   => $request->feedback,
                'teacher_id' => auth()->user()->id,
                'teachers_overall_brand' => $request->teachers_overall_brand,
                'feedback_date' => Carbon::now()
            ]
        );

        return redirect()->back()->with('success', 'Speaking test feedback submitted successfully!');
    }
}
