<?php

namespace App\Http\Controllers;

use App\Models\DayWiseAssignModule;
use App\Models\DayWiseModule;
use App\Models\ExamModule;
use App\Models\ListeningModule;
use App\Models\ReadingModule;
use App\Models\Result;
use App\Models\User;
use App\Models\WrittingModule;
use App\Models\WrittingModuleType;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function exam_module()
    {
        if (auth()->user()->role == 'admin' || auth()->user()->role == 'teacher') {
            return redirect()->route('listening_module.list');
        } elseif (auth()->user()->role == 'student') {
            return redirect()->route('frontend.exam_module_others');
        } else {
            // $day = DayWiseModule::orderBy('id', 'asc')->get();

            // return view('frontend.exam_module', compact('day'));
            $user = auth()->user();

            // batch_id single বা JSON array — দুটোই handle
            $batchIds = $user->batch;
            if (is_string($batchIds)) {
                $decoded  = json_decode($batchIds, true);
                $batchIds = is_array($decoded) ? $decoded : [$batchIds];
            } elseif (!is_array($batchIds)) {
                $batchIds = [$batchIds];
            }
            $batchIds = array_filter($batchIds);

            $day = DayWiseModule::orderBy('id', 'asc')->get();

            $result = Result::where('student_id', $user->id)->get();

            $completedDayIds = Result::where('student_id', $user->id)
                ->whereNotNull('listening_id')
                ->whereNotNull('reading_id')
                ->whereNotNull('writing_id')
                ->whereNotNull('speaking_id')
                ->pluck('day_id')
                ->toArray();

            $assignments = DayWiseAssignModule::whereIn('batch_id', $batchIds)
                ->whereNotNull('start_time')
                ->whereNotNull('end_time')
                ->orderBy('id', 'ASC')
                ->get()
                ->keyBy('day_id');
              
            return view('frontend.exam_module', compact('day', 'result', 'completedDayIds', 'assignments'));
        }
    }
    
    // public function exam_module_others()
    // {
    //     $student_batch = User::where('id', auth()->user()->id)->first();
    //     $day = DayWiseModule::orderBy('id', 'asc')->get();
    //     $result = Result::where('student_id', auth()->user()->id)->get();
    //     // $completedDayIds = Result::where('student_id', auth()->user()->id)
    //     //     ->where('listening_id', '!=', null)
    //     //     ->where('reading_id', '!=', null)
    //     //     ->where('writing_id', '!=', null)
    //     //     ->where('speaking_id', '!=', null)
    //     //     ->pluck('day_id')
    //     //     ->toArray();

    //     $completedDayIds = Result::where('student_id', auth()->user()->id)
    //         ->whereNotNull('listening_id')
    //         ->whereNotNull('reading_id')
    //         ->whereNotNull('writing_id')
    //         ->whereNotNull('speaking_id')
    //         ->pluck('day_id')
    //         ->toArray();

    //     return view('frontend.exam_module', compact('day', 'result', 'completedDayIds'));
    // }



    public function exam_module_others()
    {
        $user = auth()->user();

        // batch_id single বা JSON array — দুটোই handle
        $batchIds = $user->batch;
        if (is_string($batchIds)) {
            $decoded  = json_decode($batchIds, true);
            $batchIds = is_array($decoded) ? $decoded : [$batchIds];
        } elseif (!is_array($batchIds)) {
            $batchIds = [$batchIds];
        }
        $batchIds = array_filter($batchIds);

        $day = DayWiseModule::orderBy('id', 'asc')->get();

        $result = Result::where('student_id', $user->id)->get();

        $completedDayIds = Result::where('student_id', $user->id)
            ->whereNotNull('listening_id')
            ->whereNotNull('reading_id')
            ->whereNotNull('writing_id')
            ->whereNotNull('speaking_id')
            ->pluck('day_id')
            ->toArray();

        $assignments = DayWiseAssignModule::whereIn('batch_id', $batchIds)
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            ->orderBy('id', 'ASC')
            ->get()
            ->keyBy('day_id');

        return view('frontend.exam_module', compact('day', 'result', 'completedDayIds', 'assignments'));
    }


    public function listening()
    {
        $listening_modules = ListeningModule::orderby('id', 'asc')->get();
        return view('frontend.listening_module', compact('listening_modules'));
    }

    public function reading()
    {
        $reading_modules = ReadingModule::orderby('id', 'asc')->get();
        return view('frontend.reading_module', compact('reading_modules'));
    }

    public function writing_type()
    {
        $writing_module_type = WrittingModuleType::orderBy('id', 'asc')->get();
        return view('frontend.writing_type', compact('writing_module_type'));
    }

    public function writing(Request $request)
    {
        $writing_modules = WrittingModule::where('writting_module_type_id', $request->id)->orderBy('id', 'asc')->get();
        return view('frontend.writing_module', compact('writing_modules'));
    }
}
