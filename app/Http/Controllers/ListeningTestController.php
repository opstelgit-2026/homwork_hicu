<?php

namespace App\Http\Controllers;

use App\Models\DayWiseAssignModule;
use App\Models\DayWiseModule;
use App\Models\ListeningAnswer;
use App\Models\ListeningModule;
use App\Models\ListeningTest;
use App\Models\Result;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Termwind\Components\Li;

class ListeningTestController extends Controller
{
    public function listening_test(Request $request)
    {

        $day_assign_module_day_id = $request->day_id;
        $day_assign_module = DayWiseAssignModule::where('day_id', $request->day_id)->first();
        $listening_module_id = $day_assign_module->listening_module_id;
        $listening_module = ListeningModule::where('id', $listening_module_id)->first();


        if ($listening_module->name == '01 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_ono', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '02 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_two', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '03 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_three', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '04 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_four', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '05 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_five', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '06 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_six', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '07 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_saven', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '08 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_eight', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '09 : Listening') {
            return view('ListeningTestModule.Listening_test_zero_nine', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '10 : Listening') {
            return view('ListeningTestModule.Listening_test_ten', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '11 : Listening') {
            return view('ListeningTestModule.Listening_test_eleven', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '12 : Listening') {
            return view('ListeningTestModule.Listening_test_twelve', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '13 : Listening') {
            return view('ListeningTestModule.Listening_test_thirteen', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '14 : Listening') {
            return view('ListeningTestModule.Listening_test_fourteen', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '15 : Listening') {
            return view('ListeningTestModule.Listening_test_fifteen', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '16 : Listening') {
            return view('ListeningTestModule.Listening_test_sixteen', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '17 : Listening') {
            return view('ListeningTestModule.Listening_test_seventeen', compact('listening_module_id', 'day_assign_module_day_id'));
        } else if ($listening_module->name == '18 : Listening') {
            return view('ListeningTestModule.Listening_test_eighteen', compact('listening_module_id', 'day_assign_module_day_id'));
        }
    }

    public function listening_test_store(Request $request)
    {

        //dd($request->all());

        $data = User::where('id', auth()->user()->id)->first();


        DayWiseModule::where('id', $request->day_id)->update([
            'listening' => 1
        ]);

        foreach ($request->all() as $key => $value) {

            if (str_starts_with($key, 'q')) {

                $questionSerial = intval(substr($key, 1));

                // check if this student already submitted this question
                $record = ListeningTest::where('test_id', $request->test_id)
                    ->where('student_id', Auth::user()->id)
                    ->where('question_serial_no', $questionSerial)
                    ->first();

                if ($record) {
                    // Remove previous answer
                    $record->delete();
                }

                // Create new record always
                ListeningTest::create([
                    'test_id' => $request->test_id,
                    'day_id' => $request->day_id,
                    'student_id' => Auth::user()->id,
                    'question_serial_no' => $questionSerial,
                    'attempted' => $value,
                ]);
            }
        }


        Result::updateOrCreate(
            [
                'day_id' => $request->day_id,
                'student_id' => Auth::user()->id,
                'batch_id' => $data->batch,
            ],
            [
                'listening_id' => $request->test_id
            ]
        );

        return redirect()->route('day_wise_module.show_day_wise_module_reading', ['id' => $request->day_id])->with('success', 'Exam submitted successfully!');
    }

    public function listening_test_result(Request $request)
    {
        $student_id = ListeningTest::max('id');

        $last_student_id = ListeningTest::where('id', $student_id)
            ->value('student_id');
        $last_test_id = ListeningTest::where('id', $student_id)
            ->value('test_id');

        $listening_module_name = ListeningModule::where('id', $last_test_id)->first()->name;


        // Get correct answers
        $correctAnswers = ListeningAnswer::where('listening_module_id', $last_test_id)
            ->get()
            ->keyBy('question_serial_no');

        // Get student attempts
        $studentAttempts = ListeningTest::where('student_id', $last_student_id)
            ->where('test_id', $last_test_id)
            ->get()
            ->keyBy('question_serial_no');

        $results = [];
        $correctCount = 0;

        foreach ($correctAnswers as $questionNo => $answerData) {

            $correctAnswer = strtolower(trim($answerData->answer));
            $studentAnswer = '';

            if (isset($studentAttempts[$questionNo])) {
                $studentAnswer = strtolower(trim($studentAttempts[$questionNo]->attempted));
            }

            $isCorrect = $correctAnswer === $studentAnswer;

            if ($isCorrect) {
                $correctCount++;
            }

            $results[] = [
                'question_no' => $questionNo,
                'correct_answer' => $answerData->answer,
                'student_answer' => $studentAttempts[$questionNo]->attempted ?? 'Not Answered',
                'is_correct' => $isCorrect
            ];
        }

        $totalQuestions = count($results);
        $bandScore = $this->calculateBand($correctCount);

        return view('ListeningTestResult.Listening_test_result', compact('results', 'last_student_id', 'listening_module_name', 'correctCount', 'totalQuestions', 'bandScore'));
    }
    private function calculateBand($score)
    {
        if ($score >= 39) return 9.0;
        if ($score >= 37) return 8.5;
        if ($score >= 35) return 8.0;
        if ($score >= 32) return 7.5;
        if ($score >= 30) return 7.0;
        if ($score >= 26) return 6.5;
        if ($score >= 23) return 6.0;
        if ($score >= 18) return 5.5;
        if ($score >= 16) return 5.0;
        if ($score >= 13) return 4.5;
        if ($score >= 11) return 4.0;
        if ($score >= 8) return 3.5;
        if ($score >= 6) return 3.0;
        if ($score >= 4) return 2.5;

        return 0;
    }
}
