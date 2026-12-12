<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\DayWiseModule;
use App\Models\ListeningAnswer;
use App\Models\ListeningModule;
use App\Models\ListeningTest;
use App\Models\ReadingAnswer;
use App\Models\ReadingModule;
use App\Models\ReadingTest;
use App\Models\Result;
use App\Models\SpeakingModule;
use App\Models\SpeakingQuestion;
use App\Models\SpeakingTest;
use App\Models\Teacher;
use App\Models\TeacherBatch;
use App\Models\User;
use App\Models\WritingTest;
use App\Models\WrittingModule;
use App\Models\WrittingQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller {
    public function day_wise(Request $request) {

        // $query = Result::join('day_wise_modules', 'results.day_id', '=', 'day_wise_modules.id')
        //     ->join('listening_modules', 'results.listening_id', '=', 'listening_modules.id')
        //     ->join('reading_modules', 'results.reading_id', '=', 'reading_modules.id')
        //     ->join('writting_modules', 'results.writing_id', '=', 'writting_modules.id')
        //     ->join('speaking_modules', 'results.speaking_id', '=', 'speaking_modules.id')
        //     ->select(
        //         'results.*',
        //         'day_wise_modules.day as day_name',
        //         'speaking_modules.name as speaking_name',
        //         'listening_modules.name as listening_name',
        //         'reading_modules.name as reading_name',
        //         'writting_modules.name as writing_name'
        //     );

        // // Teacher হলে শুধু তার batch এর result দেখাবে
        // if (auth()->user()->role == 'teacher') {
        //     $teacher = Teacher::where('teacher_id', auth()->user()->id)->firstOrFail();
        //     $teacherBatchIds = TeacherBatch::where('teacher_id', $teacher->id)->pluck('batch_id');
        //     $query->whereIn('results.batch_id', $teacherBatchIds);
        // }

        // // Filters
        // if ($request->filled('day_id')) {
        //     $query->where('results.day_id', $request->day_id);
        // }

        // if ($request->filled('batch_id')) {
        //     $query->where('results.batch_id', $request->batch_id);
        // }

        // if ($request->filled('date')) {
        //     $query->whereDate('results.created_at', $request->date);
        // }

        // $result = $query->orderBy('results.id', 'desc')->paginate();
        // $days   = DayWiseModule::orderBy('id', 'asc')->get();
        // $batch  = Batch::get();
        $query = Result::leftJoin('day_wise_modules', 'results.day_id', '=', 'day_wise_modules.id')
        ->leftJoin('listening_modules', 'results.listening_id', '=', 'listening_modules.id')
        ->leftJoin('reading_modules', 'results.reading_id', '=', 'reading_modules.id')
        ->leftJoin('writting_modules', 'results.writing_id', '=', 'writting_modules.id')
        ->leftJoin('speaking_modules', 'results.speaking_id', '=', 'speaking_modules.id')
        ->select(
        'results.*',
        'day_wise_modules.day as day_name',
        'speaking_modules.name as speaking_name',
        'listening_modules.name as listening_name',
        'reading_modules.name as reading_name',
        'writting_modules.name as writing_name'
        );

        // Teacher হলে শুধু তার batch এর result দেখাবে
        if (auth()->user()->role == 'teacher') {
            $teacher         = Teacher::where('teacher_id', auth()->user()->id)->firstOrFail();
            $teacherBatchIds = TeacherBatch::where('teacher_id', $teacher->id)->pluck('batch_id');
            $query->whereIn('results.batch_id', $teacherBatchIds);
        }

        // Filters
        if ($request->filled('day_id')) {
            $query->where('results.day_id', $request->day_id);
        }

        if ($request->filled('batch_id')) {
            $query->where('results.batch_id', $request->batch_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('results.created_at', $request->date);
        }

        // Search — student name বা email দিয়ে (users টেবিলে সরাসরি join নেই, তাই subquery দিয়ে খোঁজা হচ্ছে)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereIn('results.student_id', function ($q) use ($searchTerm) {
                $q->select('id')->from('users')
                ->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        $result = $query->orderBy('results.id', 'desc')
        ->paginate(50)
        ->appends($request->query()); // pagination link এ গেলে filter/search সব query string এ থেকে যাবে



        $days  = DayWiseModule::orderBy('id', 'asc')->get();
        $batch = Batch::get();

        return view('AllResult.all_test_list', compact('result', 'days', 'batch'));
    }
    //******************** old code ***************************//
    // public function get_result(Request $request)
    // {
    //     $day_id = $request->day_id;
    //     $student_id = $request->student_id;
    //     $listening_id = $request->listening_id;
    //     $reading_id = $request->reading_id;
    //     $writing_id = $request->writing_id;
    //     $day_name = DayWiseModule::where('id', $day_id)->first();

    //     /**********************  Listening  Result***********************************/

    //     $listening_module_name = ListeningModule::where('id', $listening_id)->first()->name;


    //     // Get correct answers
    //     $correctAnswers = ListeningAnswer::where('listening_module_id', $listening_id)
    //         ->get()
    //         ->keyBy('question_serial_no');

    //     // Get student attempts
    //     $studentAttempts = ListeningTest::where('day_id', $day_id)
    //         ->where('student_id', $student_id)
    //         ->where('test_id', $listening_id)
    //         ->get()
    //         ->keyBy('question_serial_no');

    //     $results = [];
    //     $correctCount = 0;

    //     foreach ($correctAnswers as $questionNo => $answerData) {

    //         $correctAnswer = strtolower(trim($answerData->answer));
    //         $studentAnswer = '';

    //         if (isset($studentAttempts[$questionNo])) {
    //             $studentAnswer = strtolower(trim($studentAttempts[$questionNo]->attempted));
    //         }

    //         $isCorrect = $correctAnswer === $studentAnswer;

    //         if ($isCorrect) {
    //             $correctCount++;
    //         }

    //         $results[] = [
    //             'question_no' => $questionNo,
    //             'correct_answer' => $answerData->answer,
    //             'student_answer' => $studentAttempts[$questionNo]->attempted ?? 'Not Answered',
    //             'is_correct' => $isCorrect
    //         ];
    //     }

    //     $totalQuestions = count($results);
    //     $bandScore = $this->calculateBand($correctCount);


    //     /**********************  Reading  Result***********************************/

    //     $reading_results = [];
    //     $reading_correctCount = 0;

    //     $reading_module_name = ReadingModule::where('id', $reading_id)->first()->name;

    //     // Get correct answers for reading
    //     $readingCorrectAnswers = ReadingAnswer::where('reading_module_id', $reading_id)
    //         ->get()
    //         ->keyBy('question_serial_no');

    //     // Get student attempts for reading
    //     $readingStudentAttempts = ReadingTest::where('day_id', $day_id)
    //         ->where('student_id', $student_id)
    //         ->where('test_id', $reading_id)
    //         ->get()
    //         ->keyBy('question_serial_no');

    //     foreach ($readingCorrectAnswers as $questionNo => $answerData) {
    //         $correctAnswer = strtolower(trim($answerData->answer));
    //         $studentAnswer = '';

    //         if (isset($readingStudentAttempts[$questionNo])) {
    //             $studentAnswer = strtolower(trim($readingStudentAttempts[$questionNo]->attempted));
    //         }

    //         $isCorrect = $correctAnswer === $studentAnswer;

    //         if ($isCorrect) {
    //             $reading_correctCount++;
    //         }

    //         $reading_results[] = [
    //             'question_no'    => $questionNo,
    //             'correct_answer' => $answerData->answer,
    //             'student_answer' => $readingStudentAttempts[$questionNo]->attempted ?? 'Not Answered',
    //             'is_correct'     => $isCorrect,
    //         ];
    //     }

    //     $reading_totalQuestions = count($reading_results);

    //     $reading_bandScore = $this->calculateBand($reading_correctCount);



    //     return view('AllResult.get_result', compact('results', 'day_name', 'reading_results', 'student_id', 'listening_module_name', 'reading_module_name', 'reading_correctCount', 'correctCount', 'totalQuestions', 'reading_totalQuestions', 'reading_bandScore', 'bandScore'));
    // }


    public function get_result(Request $request) {
        $day_id       = $request->day_id;
        $student_id   = $request->student_id ?? '';
        $listening_id = $request->listening_id ?? '';
        $reading_id   = $request->reading_id ?? '';
        $writing_id   = $request->writing_id ?? '';
        $day_name     = DayWiseModule::where('id', $day_id)->first();

        /**********************  Listening  Result***********************************/

        $listening_module_name = ListeningModule::where('id', $listening_id)->first()->name ?? '';


        // Get correct answers
        $correctAnswers = ListeningAnswer::where('listening_module_id', $listening_id)
        ->get()
        ->keyBy('question_serial_no');

        // Get student attempts
        $studentAttempts = ListeningTest::where('day_id', $day_id)
        ->where('student_id', $student_id)
        ->where('test_id', $listening_id)
        ->get()
        ->keyBy('question_serial_no');



        $results      = [];
        $correctCount = 0;

        foreach ($correctAnswers as $questionNo => $answerData) {

            $studentAnswer = '';

            if (isset($studentAttempts[$questionNo])) {
                $studentAnswer = $studentAttempts[$questionNo]->attempted;
            }

            // ekhane multiple accepted answer check hoy: "colour | color", "ten days | 10 days"
            $isCorrect = $this->isAnswerCorrect($studentAnswer, $answerData->answer);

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


        /**********************  Reading  Result***********************************/

        $reading_results      = [];
        $reading_correctCount = 0;

        $reading_module_name = ReadingModule::where('id', $reading_id)->first()->name ?? '';

        // Get correct answers for reading
        $readingCorrectAnswers = ReadingAnswer::where('reading_module_id', $reading_id)
        ->get()
        ->keyBy('question_serial_no');

        // Get student attempts for reading
        $readingStudentAttempts = ReadingTest::where('day_id', $day_id)
        ->where('student_id', $student_id)
        ->where('test_id', $reading_id)
        ->get()
        ->keyBy('question_serial_no');

        foreach ($readingCorrectAnswers as $questionNo => $answerData) {

            $studentAnswer = '';

            if (isset($readingStudentAttempts[$questionNo])) {
                $studentAnswer = $readingStudentAttempts[$questionNo]->attempted;
            }

            $isCorrect = $this->isAnswerCorrect($studentAnswer, $answerData->answer);

            if ($isCorrect) {
                $reading_correctCount++;
            }

            $reading_results[] = [
                'question_no'    => $questionNo,
                'correct_answer' => $answerData->answer,
                'student_answer' => $readingStudentAttempts[$questionNo]->attempted ?? 'Not Answered',
                'is_correct'     => $isCorrect,
            ];
        }

        $reading_totalQuestions = count($reading_results);

        $reading_bandScore = $this->calculateBand($reading_correctCount);


        return view('AllResult.get_result', compact('results', 'day_name', 'reading_results', 'student_id', 'listening_module_name', 'reading_module_name', 'reading_correctCount', 'correctCount', 'totalQuestions', 'reading_totalQuestions', 'reading_bandScore', 'bandScore'));
    }


    /**
     * Student answer ta correct answer er kono ekta variant er sathe mile kina.
     * Correct answer e multiple option dite parben:  colour | color   ba   ten days / 10 days
     */
    private function isAnswerCorrect($studentAnswer, $correctAnswer) {
        $student = $this->cleanAnswer($studentAnswer);

        if ($student === '') {
            return false;
        }

        // | ba / ba " or " diye alada kora sob accepted answer
        $correctAnswer = str_ireplace([' or ', '/', ';'], '|', (string) $correctAnswer);

        foreach (explode('|', $correctAnswer) as $option) {

            // bracket thakle dui vabei accept: "(the) frame" -> "the frame" ebong "frame"
            $withBracket    = preg_replace('/[\(\)\[\]\{\}]/', ' ', $option);
            $withoutBracket = preg_replace('/[\(\[\{][^\)\]\}]*[\)\]\}]/', ' ', $option);

            foreach ([$withBracket, $withoutBracket] as $variant) {
                $variant = $this->cleanAnswer($variant);

                if ($variant !== '' && $variant === $student) {
                    return true;
                }
            }
        }

        return false;
    }


    /**
     * Case, extra space, punctuation, article, T/F/NG shorthand normalize kore.
     */
    private function cleanAnswer($value) {
        $value = mb_strtolower(trim((string) $value));

        // punctuation shorabo, space e convert
        $value = preg_replace('/[^a-z0-9\s]/u', ' ', $value);
        $value = preg_replace('/\s+/', ' ', $value);
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        $shortForms = [
            't'        => 'true',
            'f'        => 'false',
            'ng'       => 'not given',
            'n g'      => 'not given',
            'notgiven' => 'not given',
            'y'        => 'yes',
            'n'        => 'no',
        ];

        if (isset($shortForms[$value])) {
            $value = $shortForms[$value];
        }

        // suru te a / an / the thakle bad
        $value = preg_replace('/^(a|an|the)\s+/', '', $value);

        return trim($value);
    }
    private function calculateBand($score) {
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


    public function student_get_result(Request $request) {


        $day_id          = $request->day_id;
        $batch_id        = $request->batch_id;
        $student_id      = Auth::user()->id;
        $result_students = Result::where('day_id', $day_id)->where('student_id', $student_id)->where('batch_id', $batch_id)->first();

        $listening_id = $result_students->listening_id;
        $reading_id   = $result_students->reading_id;
        $speaking_id  = $result_students->speaking_id;
        $writing_id   = $result_students->writing_id;

        $day_name = DayWiseModule::where('id', $day_id)->first();

        /**********************  Listening  Result***********************************/

        $listening_module_name = ListeningModule::where('id', $listening_id)->first()->name ?? '';


        // Get correct answers
        $correctAnswers = ListeningAnswer::where('listening_module_id', $listening_id)
        ->get()
        ->keyBy('question_serial_no');

        // Get student attempts
        $studentAttempts = ListeningTest::where('day_id', $day_id)
        ->where('student_id', $student_id)
        ->where('test_id', $listening_id)
        ->get()
        ->keyBy('question_serial_no');

        $results      = [];
        $correctCount = 0;

        foreach ($correctAnswers as $questionNo => $answerData) {

            $correctAnswer = strtolower(trim($answerData->answer));
            $studentAnswer = '';

            if (isset($studentAttempts[$questionNo])) {
                $studentAnswer = strtolower(trim($studentAttempts[$questionNo]->attempted));
            }

            $isCorrect = $this->isAnswerCorrect($studentAnswer, $answerData->answer);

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
        $bandScore      = $this->calculateBand($correctCount);


        /**********************  Reading  Result***********************************/

        $reading_results      = [];
        $reading_correctCount = 0;

        $reading_module_name = ReadingModule::where('id', $reading_id)->first()->name ?? '';

        // Get correct answers for reading
        $readingCorrectAnswers = ReadingAnswer::where('reading_module_id', $reading_id)
        ->get()
        ->keyBy('question_serial_no');

        // Get student attempts for reading
        $readingStudentAttempts = ReadingTest::where('day_id', $day_id)
        ->where('student_id', $student_id)
        ->where('test_id', $reading_id)
        ->get()
        ->keyBy('question_serial_no');

        foreach ($readingCorrectAnswers as $questionNo => $answerData) {
            $correctAnswer = strtolower(trim($answerData->answer));
            $studentAnswer = '';

            if (isset($readingStudentAttempts[$questionNo])) {
                $studentAnswer = strtolower(trim($readingStudentAttempts[$questionNo]->attempted));
            }

            $isCorrect = $this->isAnswerCorrect($studentAnswer, $answerData->answer);

            if ($isCorrect) {
                $reading_correctCount++;
            }

            $reading_results[] = [
                'question_no'    => $questionNo,
                'correct_answer' => $answerData->answer,
                'student_answer' => $readingStudentAttempts[$questionNo]->attempted ?? 'Not Answered',
                'is_correct'     => $isCorrect,
            ];
        }

        $reading_totalQuestions = count($reading_results);


        $reading_bandScore = $this->calculateBand($reading_correctCount);

        $speaking_test = SpeakingTest::where('speaking_tests.day_id', $day_id)
        ->where('speaking_tests.test_id', $speaking_id)
        ->where('speaking_tests.student_id', $student_id)
        // ->join('speaking_questions', function ($join) {
        //     $join->on('speaking_tests.test_id', '=', 'speaking_questions.speaking_module_id')
        //         ->on('speaking_tests.day_id', '=', 'speaking_questions.day_id');
        // })
        // ->select(
        //     'speaking_tests.*',
        //     'speaking_questions.*',
        //     'speaking_tests.id as speaking_student_id',      // ✅ speaking_tests এর id
        //     'speaking_tests.test_id as speaking_test_id', // ✅ speaking_questions এর id
        //      'speaking_tests.student_id as speaking_student_id', // ✅ speaking_questions এর id
        // )
        ->first();


        $speaking_module_name = SpeakingModule::where('id', $speaking_id)->first()->name ?? '';


        $writing_test = WritingTest::where('writing_tests.day_id', $day_id)
        ->where('writing_tests.test_id', $writing_id)
        ->where('writing_tests.student_id', $student_id)
        // ->join('writing_questions', function ($join) {
        //     $join->on('writing_tests.test_id', '=', 'writing_questions.writing_module_id')
        //         ->on('writing_tests.day_id', '=', 'writing_questions.day_id');
        // })
        // ->select(
        //     'speaking_tests.*',
        //     'speaking_questions.*',
        //     'speaking_tests.id as speaking_student_id',      // ✅ speaking_tests এর id
        //     'speaking_tests.test_id as speaking_test_id', // ✅ speaking_questions এর id
        //      'speaking_tests.student_id as speaking_student_id', // ✅ speaking_questions এর id
        // )
        ->first();




        $writing_module_name = WrittingModule::where('id', $writing_id)->first()->name ?? '';


        return view('AllResult.student_get_result', compact('results', 'writing_test', 'writing_id', 'day_id', 'writing_module_name', 'speaking_module_name', 'day_name', 'speaking_test', 'reading_results', 'student_id', 'listening_module_name', 'reading_module_name', 'reading_correctCount', 'correctCount', 'totalQuestions', 'reading_totalQuestions', 'reading_bandScore', 'bandScore'));
    }

    public function writing_result(Request $request) {

        $day_id     = $request->day_id;
        $student_id = $request->student_id;
        $writing_id = $request->writing_id;



        $writing_test_list = WritingTest::where('writing_tests.day_id', $day_id)
        ->where('writing_tests.test_id', $writing_id)
        ->where('writing_tests.student_id', $student_id)
        ->join('writting_modules', 'writting_modules.id', '=', 'writing_tests.test_id')
        ->join('writting_module_types', 'writting_module_types.id', '=', 'writing_tests.test_type_id')
        ->select('writing_tests.*', 'writting_modules.name as module_name', 'writting_module_types.name as module_type_name')
        ->first();

        // $batch_id = User::where('id', $request->student_id)->first()->batch;

        $batch_raw = User::where('id', $request->student_id)->value('batch');
        $batch_id  = is_array($batch_raw) ? $batch_raw : ($batch_raw ? [$batch_raw] : []);

        // $writing_question_list = WrittingQuestion::where('day_id', $day_id)->where('batch_id', $batch_id)->where('writing_module_id', $writing_id)->first();

        $writing_question_list = WrittingQuestion::where('day_id', $day_id)
        ->where('writing_module_id', $writing_id)
        ->where(function ($q) use ($batch_id) {
            foreach ($batch_id as $bid) {
                $q->orWhereJsonContains('batch_id', (string) $bid);
            }
        })
        ->first();


        $day_name            = DayWiseModule::where('id', $day_id)->first();
        $writing_module_name = WrittingModule::where('id', $writing_id)->first();

        // return view('WritingTestResult.writing_test_result_zero_one', compact('writing_test_list', 'day_name', [
        //     'writing_question_list' => $writing_question_list, // Writing_question_list model
        //     'writing_test_list'     => $writing_test_list,     // writing_test_list model
        // ]));
        return view('WritingTestResult.writing_test_result_zero_one', [
            'writing_test_list'     => $writing_test_list,
            'day_name'              => $day_name,
            'day_id'                => $day_id,
            'student_id'            => $student_id,
            'writing_id'            => $writing_id,
            'writing_question_list' => $writing_question_list,
        ]);

        // if ($writing_module_name->name == '01 : Writing') {
        //     return view('WritingTestResult.writing_test_result_zero_one', compact('writing_test_list', 'day_name'));
        // } elseif ($writing_module_name->name == '02 : Writing') {
        //     return view('WritingTestResult.writing_test_result_zero_one', compact('writing_test_list', 'day_name'));
        // } else {
        //     return 'none';
        // }
    }

    public function speaking_result(Request $request) {
        $day_id      = $request->day_id;
        $student_id  = $request->student_id;
        $speaking_id = $request->speaking_id;

        $module = SpeakingQuestion::where('day_id', $day_id)->where('speaking_module_id', $speaking_id)->first();

        // $speaking_answer = SpeakingTest::where('day_id', $day_id)->where('test_id', $speaking_id)->where('student_id', $student_id)
        //     ->join('speaking_questions', 'speaking_tests.day_id', '=', 'speaking_questions.day_id')
        //     ->join('speaking_questions', 'speaking_tests.test_id', '=', 'speaking_questions.speaking_module_id')
        //     ->select('speaking_questions.*', 'speaking_tests.*')
        //     ->first();

        $speaking_test = SpeakingTest::where('speaking_tests.day_id', $day_id)
        ->where('speaking_tests.test_id', $speaking_id)
        ->where('speaking_tests.student_id', $student_id)
        // ->join('speaking_questions', function ($join) {
        //     $join->on('speaking_tests.test_id', '=', 'speaking_questions.speaking_module_id')
        //         ->on('speaking_tests.day_id', '=', 'speaking_questions.day_id');
        // })
        // ->select(
        //     'speaking_tests.*',
        //     'speaking_questions.*',
        //     'speaking_tests.id as speaking_student_id',      // ✅ speaking_tests এর id
        //     'speaking_tests.test_id as speaking_test_id', // ✅ speaking_questions এর id
        //      'speaking_tests.student_id as speaking_student_id', // ✅ speaking_questions এর id
        // )
        ->first();
        //return $speaking_test->speaking_audio_part_one;
        return view('SpeakingTestModule.speaking_test_question_wise_result', compact('module', 'day_id', 'student_id', 'speaking_id', 'speaking_test'));
    }

    public function student_result_list(Request $request) {
        // $result = Result::where('student_id', auth()->user()->id)->join('day_wise_modules', 'results.day_id', '=', 'day_wise_modules.id')
        //     ->join('listening_modules', 'results.listening_id', '=', 'listening_modules.id')
        //     ->join('reading_modules', 'results.reading_id', '=', 'reading_modules.id')
        //     ->join('writting_modules', 'results.writing_id', '=', 'writting_modules.id')
        //     ->join('speaking_modules', 'results.speaking_id', '=', 'speaking_modules.id')
        //     ->select('results.*', 'day_wise_modules.day as day_name', 'speaking_modules.name as speaking_name', 'listening_modules.name as listening_name', 'reading_modules.name as reading_name', 'writting_modules.name as writing_name')
        //     ->orderBy('results.id', 'desc')
        //     ->get();
    $result = Result::where('results.student_id', auth()->user()->id)
        ->leftJoin('day_wise_modules', 'results.day_id', '=', 'day_wise_modules.id')
        ->leftJoin('listening_modules', 'results.listening_id', '=', 'listening_modules.id')
        ->leftJoin('reading_modules', 'results.reading_id', '=', 'reading_modules.id')
        ->leftJoin('writting_modules', 'results.writing_id', '=', 'writting_modules.id')
        ->leftJoin('speaking_modules', 'results.speaking_id', '=', 'speaking_modules.id')
        // ৪টার অন্তত যেকোনো একটা থাকতে হবে
        ->where(function ($q) {
            $q->whereNotNull('results.listening_id')
            ->orWhereNotNull('results.reading_id')
            ->orWhereNotNull('results.writing_id')
            ->orWhereNotNull('results.speaking_id');
        })
        ->select(
        'results.*',
        'day_wise_modules.day as day_name',
        'listening_modules.name as listening_name',
        'reading_modules.name as reading_name',
        'writting_modules.name as writing_name',
        'speaking_modules.name as speaking_name'
        )
        ->orderBy('results.id', 'desc')
        ->get();

        return view('day_wise_module_assign.student_result_list', compact('result'));
    }

    public function expired_result_list(Request $request) {
        $results = Result::join('day_wise_modules', 'results.day_id', '=', 'day_wise_modules.id')
        ->join('listening_modules', 'results.listening_id', '=', 'listening_modules.id')
        ->join('reading_modules', 'results.reading_id', '=', 'reading_modules.id')
        ->join('writting_modules', 'results.writing_id', '=', 'writting_modules.id')
        ->join('speaking_modules', 'results.speaking_id', '=', 'speaking_modules.id')
        ->select(
        'results.*',
        'day_wise_modules.day as day_name',
        'speaking_modules.name as speaking_name',
        'listening_modules.name as listening_name',
        'reading_modules.name as reading_name',
        'writting_modules.name as writing_name'
        )

        ->where('results.created_at', '<', now()->subDays(30))
        ->orderBy('results.created_at', 'desc')
        ->get();

        return view('expired_result.expired_result', compact('results'));
    }
    public function destroy(Request $request) {
        // Result::where('student_id', $request->student_id)
        //     ->where('day_id', $request->day_id)
        //     ->where('batch_id', $request->batch_id)
        //     ->where('listening_id', $request->listening_id)
        //     ->where('writing_id', $request->reading_id)
        //     ->where('reading_id', $request->writing_id)->delete();

        // ListeningTest::where('student_id', $request->student_id)
        //     ->where('day_id', $request->day_id)
        //     ->where('test_id', $request->listening_id)
        //     ->delete();
        // WritingTest::where('student_id', $request->student_id)
        //     ->where('day_id', $request->day_id)
        //     ->where('test_id', $request->listening_id)
        //     ->delete();
        // SpeakingTest::where('student_id', $request->student_id)
        //     ->where('day_id', $request->day_id)
        //     ->where('test_id', $request->listening_id)
        //     ->delete();
        // ReadingTest::where('student_id', $request->student_id)
        //     ->where('day_id', $request->day_id)
        //     ->where('test_id', $request->listening_id)
        //     ->delete();

        // if (request()->ajax()) {
        //     return response()->json(['success' => true]);
        // }

        $cutoff = now()->subDays(30);

        $deleted = 0;

        $deleted += Result::where('student_id', $request->student_id)
        ->where('day_id', $request->day_id)
        ->where('batch_id', $request->batch_id)
        ->where('listening_id', $request->listening_id)
        ->where('writing_id', $request->writing_id)   // ✅ fixed
        ->where('reading_id', $request->reading_id)   // ✅ fixed
        ->where('speaking_id', $request->speaking_id)
        ->where('created_at', '<=', $cutoff)
        ->delete();

        $deleted += ListeningTest::where('student_id', $request->student_id)
        ->where('day_id', $request->day_id)
        ->where('test_id', $request->listening_id)
        ->where('created_at', '<=', $cutoff)
        ->delete();

        $deleted += WritingTest::where('student_id', $request->student_id)
        ->where('day_id', $request->day_id)
        ->where('test_id', $request->writing_id)
        ->where('created_at', '<=', $cutoff)
        ->delete();

        $deleted += SpeakingTest::where('student_id', $request->student_id)
        ->where('day_id', $request->day_id)
        ->where('test_id', $request->speaking_id)
        ->where('created_at', '<=', $cutoff)
        ->delete();

        $deleted += ReadingTest::where('student_id', $request->student_id)
        ->where('day_id', $request->day_id)
        ->where('test_id', $request->reading_id)
        ->where('created_at', '<=', $cutoff)
        ->delete();

        if ($deleted > 0) {
            return redirect()->back()->with('success', 'Result deleted successfully.');
        } else {
            return redirect()->back()->with('error', 'No data found older than 30 days.');
        }
    }
}
