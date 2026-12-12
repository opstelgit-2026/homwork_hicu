<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DaySetupController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ExamModuleController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ListeningAnswerController;
use App\Http\Controllers\ListeningController;
use App\Http\Controllers\ListeningTestController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReadingAnswerController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\ReadingTestController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SpeakingController;
use App\Http\Controllers\SpeakingTestController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentEnrollmentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\WritingController;
use App\Http\Controllers\WritingQuestionController;
use App\Http\Controllers\WritingTestController;
use App\Http\Controllers\WrittingController;
use App\Models\Store;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/**--------------Frontend Modules---------------**/
Route::middleware('auth')->name('frontend.')->group(function () {
    Route::get('/', [FrontendController::class, 'exam_module'])->name('exam_module');
    Route::get('/exam-module', [FrontendController::class, 'exam_module_others'])->name('exam_module_others');
    Route::get('/listening', [FrontendController::class, 'listening'])->name('listening');
    Route::get('/reading', [FrontendController::class, 'reading'])->name('reading');
    Route::get('/writing-type', [FrontendController::class, 'writing_type'])->name('writing_type');
    Route::get('/writing', [FrontendController::class, 'writing'])->name('writing');
});


/**--------------Day Setup Module Wise---------------**/
Route::prefix('day-wise-module/')->name('day_wise_module.')->group(function () {
    Route::get('/day-wise-assign-module', [DaySetupController::class, 'day_wise_assign_module'])->name('day_wise_assign_module')->middleware(['auth', 'role:admin,teacher']);
    Route::get('/show-day-wise-module', [DaySetupController::class, 'show_day_wise_module'])->name('show_day_wise_module')->middleware('auth')->middleware('auth');
    Route::get('/show-day-wise-module-reading', [DaySetupController::class, 'show_day_wise_module_reading'])->name('show_day_wise_module_reading')->middleware('auth');
    Route::get('/show-day-wise-module-writing', [DaySetupController::class, 'show_day_wise_module_writing'])->name('show_day_wise_module_writing')->middleware('auth');
    Route::get('/show-day-wise-module-speaking', [DaySetupController::class, 'show_day_wise_module_speaking'])->name('show_day_wise_module_speaking')->middleware('auth');
    Route::get('/show-day-wise-module-complete', [DaySetupController::class, 'show_day_wise_module_complete'])->name('show_day_wise_module_complete')->middleware('auth');
    Route::post('/day-wise-assign-module-store', [DaySetupController::class, 'day_wise_assign_module_store'])->name('day_wise_assign_module_store')->middleware(['auth', 'role:admin,teacher']);
    // Route::get('/day-wise-assign-module-destroy', [DaySetupController::class, 'day_wise_assign_module_destroy'])->name('day_wise_assign_module_destroy');
    Route::get('day-wise-assign-module/destroy/{id}', [DaySetupController::class, 'day_wise_assign_module_destroy'])->name('day_wise_assign_module_destroy')->middleware(['auth', 'role:admin,teacher']);
    Route::post('day-wise-assign-module/update/{id}', [DaySetupController::class, 'day_wise_assign_module_update'])->name('day_wise_assign_module_update')->middleware(['auth', 'role:admin,teacher']);
    Route::post('day-wise-assign-module/time-update/{id}', [DaySetupController::class, 'day_wise_assign_module_time_update'])->name('day_wise_assign_module_time_update')->middleware(['auth', 'role:admin,teacher']);
    Route::get('day-wise-assign-module/toggle/{id}', [DaySetupController::class, 'day_wise_assign_module_toggle'])->name('day_wise_assign_module_toggle')->middleware(['auth', 'role:admin,teacher']);
});
// Route::controller(DaySetupController::class)->name('day_wise_module.')->group(function () {
//     Route::post('day-wise-assign-module/store', 'day_wise_assign_module_store')->name('day_wise_assign_module_store');

//     Route::get('day-wise-assign-module/destroy/{id}', 'day_wise_assign_module_destroy')->name('day_wise_assign_module_destroy');
// });

Route::get('/result/delete/', [ResultController::class, 'destroy'])->name('result.destroy')->middleware('auth');

/**--------------Day Setup Module Wise---------------**/
Route::prefix('result-list/')->middleware('auth')->name('day_wise_result.')->group(function () {
    Route::get('/day-wise', [ResultController::class, 'day_wise'])->name('day_wise')->middleware(['auth', 'role:admin,teacher']);
    Route::get('/expired-result-list', [ResultController::class, 'expired_result_list'])->name('expired_result_list')->middleware(['auth', 'role:admin,teacher']);
    Route::get('/get-result', [ResultController::class, 'get_result'])->name('get_result')->middleware(['auth', 'role:admin,teacher']);
    Route::get('/student-result-list', [ResultController::class, 'student_result_list'])->name('student_result_list');
    Route::get('/student-get-result', [ResultController::class, 'student_get_result'])->name('student_get_result');
    Route::get('/writing-result', [ResultController::class, 'writing_result'])->name('writing_result')->middleware(['auth', 'role:admin,teacher']);
    Route::get('/speaking-result', [ResultController::class, 'speaking_result'])->name('speaking_result')->middleware(['auth', 'role:admin,teacher']);
});

/**--------------Listening Modules Test---------------**/
Route::middleware('auth')->name('ListeningTest.')->group(function () {
    Route::get('/listening-test', [ListeningTestController::class, 'listening_test'])->name('listening_test');
    Route::get('/listening-test-result', [ListeningTestController::class, 'listening_test_result'])->name('listening_test_result');
    Route::post('/listening-test-store', [ListeningTestController::class, 'listening_test_store'])->name('listening_test_store');
});

/**--------------Speaking Modules Test---------------**/
Route::middleware('auth')->name('SpeakingTest.')->group(function () {
    Route::get('/speaking-test', [SpeakingTestController::class, 'speaking_test'])->name('speaking_test');
    Route::get('/speaking-test-result', [SpeakingTestController::class, 'speaking_test_result'])->name('speaking_test_result');
    Route::post('/speaking-test-result-feedback', [SpeakingTestController::class, 'speaking_test_result_feedback'])->name('speaking_test_result_feedback')->middleware(['auth', 'role:admin,teacher']);
    Route::post('/speaking-test-store', [SpeakingTestController::class, 'speaking_test_store'])->name('speaking_test_store');
});

/**--------------Reading Modules Test---------------**/
Route::middleware('auth')->name('ReadingTest.')->group(function () {
    Route::get('/reading-test', [ReadingTestController::class, 'reading_test'])->name('reading_test');
    Route::get('/reading-test-result', [ReadingTestController::class, 'reading_test_result'])->name('reading_test_result');
    Route::post('/reading-test-store', [ReadingTestController::class, 'reading_test_store'])->name('reading_test_store');
});

/**--------------Writing Modules Test---------------**/
Route::middleware('auth')->name('WritingTest.')->group(function () {
    Route::get('/writing-test', [WritingTestController::class, 'writing_test'])->name('writing_test');
    Route::post('/writing-test-store', [WritingTestController::class, 'writing_test_store'])->name('writing_test_store');
    Route::post('/writing-test-feedback', [WritingTestController::class, 'writing_test_feedback'])->name('writing_test_feedback')->middleware(['auth', 'role:admin,teacher']);
});

/**--------------Writing Modules Test---------------**/
Route::prefix('writing-test/')->middleware(['auth', 'role:admin,teacher'])->name('writing_test.')->group(function () {
    Route::get('/all', [WritingTestController::class, 'all_writing_modules_test'])->name('all_writing_modules_test');
    Route::get('/writing-test-result', [WritingTestController::class, 'writing_test_result'])->name('writing_test_result');
    Route::get('writing-result-print', [WritingTestController::class, 'writing_result_print'])
        ->name('writing_result_print');
    Route::get('student-writing-result-print', [WritingTestController::class, 'student_writing_result_print'])
        ->name('student_writing_result_print');
});

Route::prefix('writing-test/')->middleware(['auth', 'role:admin,teacher,student'])->name('writing_test.')->group(function () {
    Route::get('/all', [WritingTestController::class, 'all_writing_modules_test'])->name('all_writing_modules_test');
    Route::get('/writing-test-result', [WritingTestController::class, 'writing_test_result'])->name('writing_test_result');
    Route::get('writing-result-print', [WritingTestController::class, 'writing_result_print'])
        ->name('writing_result_print');
    Route::get('student-writing-result-print', [WritingTestController::class, 'student_writing_result_print'])
        ->name('student_writing_result_print');
});
Route::post('/writing-test/ai-feedback', [WritingTestController::class, 'ai_feedback'])
    ->middleware(['auth:practice_user', 'throttle:8,1'])
    ->name('WritingTest.ai_feedback')->middleware(['auth', 'role:admin,teacher']);

/**--------------Exam Modules---------------**/
Route::prefix('exam-module/')->middleware(['auth', 'role:admin'])->name('exam_module.')->group(function () {
    Route::get('/list', [ExamModuleController::class, 'list'])->name('list');
    Route::get('/destroy', [ExamModuleController::class, 'destroy'])->name('destroy');
    Route::post('/store', [ExamModuleController::class, 'store'])->name('store');
});

/**--------------Writing Modules Type---------------**/
Route::prefix('writing-module-type/')->middleware(['auth', 'role:admin'])->name('writing_module_type.')->group(function () {
    Route::get('/type-list', [WritingController::class, 'type_list'])->name('type_list');
    Route::get('/type-destroy', [WritingController::class, 'destroy_type'])->name('destroy_type');
    Route::post('/type-store', [WritingController::class, 'type_store'])->name('type_store');
});


/**--------------Listening Modules---------------**/
Route::prefix('listening-module/')->middleware(['auth', 'role:admin,teacher'])->name('listening_module.')->group(function () {
    Route::get('/list', [ListeningController::class, 'list'])->name('list');
    Route::get('/destroy', [ListeningController::class, 'destroy'])->name('destroy');
    Route::post('/store', [ListeningController::class, 'store'])->name('store');
});


/**--------------Speaking Question Add Modules---------------**/
Route::prefix('speaking-module/')->middleware(['auth', 'role:admin,teacher'])->name('speaking_module.')->group(function () {
    Route::get('/list', [SpeakingController::class, 'list'])->name('list');
    Route::get('/speaking-question', [SpeakingController::class, 'speaking_question'])->name('speaking_question');
    Route::get('/speaking-question-delete', [SpeakingController::class, 'speaking_question_delete'])->name('speaking_question_delete');
    Route::get('/speaking-question-view', [SpeakingController::class, 'speaking_question_view'])->name('speaking_question_view');
    Route::get('/destroy', [SpeakingController::class, 'destroy'])->name('destroy');
    Route::post('/store', [SpeakingController::class, 'store'])->name('store');
    Route::post('/store-speaking-question', [SpeakingController::class, 'store_speaking_question'])->name('store_speaking_question');
});

/**--------------Writing Question Add Modules---------------**/
Route::prefix('writing-question-module/')->middleware(['auth', 'role:admin,teacher'])->name('writing_question_module.')->group(function () {
    Route::get('/list', [WritingQuestionController::class, 'list'])->name('list');
    Route::get('/writing-question', [WritingQuestionController::class, 'writing_question'])->name('writing_question');
    Route::get('/writing-question-delete', [WritingQuestionController::class, 'writing_question_delete'])->name('writing_question_delete');
    Route::get('/writing-question-view', [WritingQuestionController::class, 'writing_question_view'])->name('writing_question_view');
    Route::get('/destroy', [WritingQuestionController::class, 'destroy'])->name('destroy');
    Route::post('/store', [WritingQuestionController::class, 'store'])->name('store');
    Route::post('/store-writing-question', [WritingQuestionController::class, 'store_writing_question'])->name('store_writing_question');
});



/**--------------Reading Modules---------------**/
Route::prefix('reading-module/')->middleware(['auth', 'role:admin'])->name('reading_module.')->group(function () {
    Route::get('/list', [ReadingController::class, 'list'])->name('list');
    Route::get('/destroy', [ReadingController::class, 'destroy'])->name('destroy');
    Route::post('/store', [ReadingController::class, 'store'])->name('store');
});

/**--------------Writing Modules---------------**/
Route::prefix('writing-module/')->middleware(['auth', 'role:admin,teacher'])->name('writing_module.')->group(function () {
    Route::get('/list', [WritingController::class, 'list'])->name('list');
    Route::get('/destroy', [WritingController::class, 'destroy'])->name('destroy');
    Route::post('/store', [WritingController::class, 'store'])->name('store');
});

/**--------------Exam Modules---------------**/
Route::prefix('exam-module/')->middleware(['auth', 'role:admin'])->name('exam_module.')->group(function () {
    Route::get('/list', [ExamModuleController::class, 'list'])->name('list');
    Route::get('/destroy', [ExamModuleController::class, 'destroy'])->name('destroy');
    Route::post('/store', [ExamModuleController::class, 'store'])->name('store');
});
/**--------------Batch Modules---------------**/
Route::prefix('batch-module/')->middleware(['auth', 'role:admin,teacher'])->name('batch_module.')->group(function () {
    Route::get('/list', [BatchController::class, 'list'])->name('list');
    Route::get('/destroy', [BatchController::class, 'destroy'])->name('destroy');
    Route::post('/store', [BatchController::class, 'store'])->name('store');
    Route::post('/batch-update', [BatchController::class, 'batch_update'])->name('batch_update');
});


// /**--------------Student Modules---------------**/
// Route::prefix('student-module/')->middleware('auth')->name('student_module.')->group(function () {
//     Route::get('/list', [TeacherController::class, 'list'])->name('list');
//     Route::get('/destroy', [TeacherController::class, 'destroy'])->name('destroy');
//     Route::post('/store', [TeacherController::class, 'store'])->name('store');
// });

Route::prefix('teacher/')->middleware(['auth', 'role:admin'])->name('teacher_module.')->group(function () {
    Route::get('/list',          [TeacherController::class, 'index'])->name('index');
    Route::post('/store',    [TeacherController::class, 'store'])->name('store');
    Route::put('/{id}',      [TeacherController::class, 'update'])->name('update');
    Route::delete('/{id}',   [TeacherController::class, 'destroy'])->name('destroy');
});
/**--------------Student Modules---------------**/
Route::prefix('student-module/')->middleware(['auth', 'role:admin,teacher'])->name('student_module.')->group(function () {
    Route::get('/list', [StudentController::class, 'list'])->name('list');
    Route::get('/student-list', [StudentController::class, 'student_list'])->name('student_list');
    Route::get('/destroy', [StudentController::class, 'destroy'])->name('destroy');
    Route::get('/exits', [StudentController::class, 'exits'])->name('exits');
    Route::post('/store', [StudentController::class, 'store'])->name('store');
});

Route::get('student-module/sample-csv', [StudentController::class, 'downloadSampleCsv'])->name('student_module.sample_csv')->middleware(['auth', 'role:admin,teacher']);
Route::post('student-module/import-csv', [StudentController::class, 'importCsv'])->name('student_module.import_csv')->middleware(['auth', 'role:admin,teacher']);
/**----------------- Public route student registration--------------------------------**/
Route::get('/hicu-homework-registration', [StudentController::class, 'hicu_homework_registration'])->name('hicu_homework_registration');
Route::post('/hicu-homework-registration-store', [StudentController::class, 'hicu_homework_registration_store'])->name('hicu_homework_registration_store');

/**-------------- Listening Answer---------------**/
Route::prefix('listening-answer-module/')->middleware(['auth', 'role:admin'])->name('listening_answer_module.')->group(function () {
    Route::get('/create', [ListeningAnswerController::class, 'create'])->name('create');
    // Route::get('/answer', [ListeningAnswerController::class, 'answer'])->name('answer');
    Route::get('/answer/{module_id}', [ListeningAnswerController::class, 'answer'])->name('answer');
    Route::post('/store', [ListeningAnswerController::class, 'store'])->name('store');

    Route::delete('/delete/{id}', [ListeningAnswerController::class, 'destroy'])->name('destroy');
    Route::get('/demo-csv', [ListeningAnswerController::class, 'demoCsv'])->name('demo_csv');
    Route::post('/import-csv', [ListeningAnswerController::class, 'importCsv'])->name('import_csv');
});

Route::prefix('reading-answer-module/')->middleware(['auth', 'role:admin'])->name('reading_answer_module.')->group(function () {
    Route::get('/create', [ReadingAnswerController::class, 'create'])->name('create');
    // Route::get('/answer', [ReadingAnswerController::class, 'answer'])->name('answer');
    Route::get('/answer/{module_id}', [ReadingAnswerController::class, 'answer'])->name('answer');
    Route::post('/store', [ReadingAnswerController::class, 'store'])->name('store');

    Route::delete('/delete/{id}', [ReadingAnswerController::class, 'destroy'])->name('destroy');
    Route::get('/demo-csv', [ReadingAnswerController::class, 'demoCsv'])->name('demo_csv');
    Route::post('/import-csv', [ReadingAnswerController::class, 'importCsv'])->name('import_csv');
});
