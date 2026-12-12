<?php

namespace App\Http\Controllers;

use App\Models\DayWiseAssignModule;
use App\Models\DayWiseModule;
use App\Models\ReadingAnswer;
use App\Models\ReadingModule;
use App\Models\ReadingTest;
use App\Models\Result;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingTestController extends Controller
{
    public function reading_test(Request $request)
    {
        $student_id = Auth::user()->id;
        $day_assign_module_day_id = $request->day_id;
        $day_assign_module = DayWiseAssignModule::where('day_id', $request->day_id)->first();
        $reading_module_id = $day_assign_module->reading_module_id;
        $reading_module = ReadingModule::where('id', $reading_module_id)->first();

        if ($reading_module->name == '01 : Reading') {
            return view('ReadingTestModule.Reading_test_one', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '02 : Reading') {
            return view('ReadingTestModule.Reading_test_two', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '03 : Reading') {
            return view('ReadingTestModule.Reading_test_three', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '04 : Reading') {
            return view('ReadingTestModule.Reading_test_four', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '05 : Reading') {
            return view('ReadingTestModule.Reading_test_five', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '06 : Reading') {
            return view('ReadingTestModule.Reading_test_six', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '07 : Reading') {
            return view('ReadingTestModule.Reading_test_saven', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '08 : Reading') {
            return view('ReadingTestModule.Reading_test_eight', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '09 : Reading') {
            return view('ReadingTestModule.Reading_test_nine', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '10 : Reading') {
            return view('ReadingTestModule.Reading_test_ten', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '11 : Reading') {
            return view('ReadingTestModule.Reading_test_eleven', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '12 : Reading') {
            return view('ReadingTestModule.Reading_test_twelve', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '13 : Reading') {
            return view('ReadingTestModule.Reading_test_thirteen', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '14 : Reading') {
            return view('ReadingTestModule.Reading_test_fourteen', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '15 : Reading') {
            return view('ReadingTestModule.Reading_test_fifteen', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '16 : Reading') {
            return view('ReadingTestModule.Reading_test_sixteen', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '17 : Reading') {
            return view('ReadingTestModule.Reading_test_saventeen', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        } else if ($reading_module->name == '18 : Reading') {
            return view('ReadingTestModule.Reading_test_eighteen', compact('reading_module_id', 'student_id', 'day_assign_module_day_id'));
        }
    }



    public function reading_test_store(Request $request)
    {
       // dd($request->all());
        $data = User::where('id', auth()->user()->id)->first();

        DayWiseModule::where('id', $request->day_id)->update([
            'reading' => 1
        ]);

        foreach ($request->all() as $key => $value) {

            if (str_starts_with($key, 'q')) {

                $questionSerial = intval(substr($key, 1));

                // check if this student already submitted this question
                $record = ReadingTest::where('test_id', $request->test_id)
                    ->where('student_id', Auth::user()->id)
                    ->where('question_serial_no', $questionSerial)
                    ->first();

                if ($record) {
                    // Remove previous answer
                    $record->delete();
                }

                // Create new record always
                ReadingTest::create([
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
                'reading_id' => $request->test_id
            ]
        );


        return redirect()->route('day_wise_module.show_day_wise_module_writing', ['id' => $request->day_id])->with('success', 'Exam submitted successfully!');
    }

    public function reading_test_result(Request $request)
    {
        $student_id = ReadingTest::max('id');

        $last_student_id = ReadingTest::where('id', $student_id)
            ->value('student_id');
        $last_test_id = ReadingTest::where('id', $student_id)
            ->value('test_id');

        $reading_module_name = ReadingModule::where('id', $last_test_id)->first()->name;


        // Get correct answers
        $correctAnswers = ReadingAnswer::where('reading_module_id', $last_test_id)
            ->get()
            ->keyBy('question_serial_no');

        // Get student attempts
        $studentAttempts = ReadingTest::where('student_id', $last_student_id)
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

        return view('ReadingTestResult.Reading_test_result', compact('results', 'last_student_id', 'reading_module_name', 'correctCount', 'totalQuestions', 'bandScore'));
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
