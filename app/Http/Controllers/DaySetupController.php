<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\DayWiseAssignModule;
use App\Models\DayWiseModule;
use App\Models\ListeningModule;
use App\Models\ReadingModule;
use App\Models\Result;
use App\Models\SpeakingModule;
use App\Models\Teacher;
use App\Models\TeacherBatch;
use App\Models\WrittingModule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DaySetupController extends Controller
{
    // public function day_wise_assign_module(Request $request)
    // {
    //     $day_wise_assign_module = DayWiseAssignModule::join('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
    //         ->join('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
    //         ->join('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
    //         ->join('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
    //         ->join('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
    //         ->select('day_wise_assign_modules.*', 'day_wise_modules.day as day_name', 'speaking_modules.name as speaking_name', 'listening_modules.name as listening_name', 'reading_modules.name as reading_name', 'writting_modules.name as writing_name')
    //         ->orderBy('day_wise_assign_modules.id', 'ASC')
    //         ->get();
    //     $day = DayWiseModule::orderBy('id', 'ASC')->get();
    //     $listening_module = ListeningModule::orderBy('id', 'ASC')->get();
    //     $reading_module = ReadingModule::orderBy('id', 'ASC')->get();
    //     $writing_module = WrittingModule::orderBy('id', 'ASC')->get();
    //     $speaking_module = SpeakingModule::orderBy('id', 'ASC')->get();
    //     $batch = Batch::get();
    //     return view('day_wise_module_assign.day_wise_module_assign', compact('day_wise_assign_module', 'batch', 'day', 'speaking_module', 'listening_module', 'reading_module', 'writing_module'));
    // }
    // public function day_wise_assign_module(Request $request)
    // {
    //     $query = DayWiseAssignModule::leftJoin('batches', 'day_wise_assign_modules.batch_id', '=', 'batches.id')
    //         ->leftJoin('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
    //         ->leftJoin('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
    //         ->leftJoin('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
    //         ->leftJoin('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
    //         ->leftJoin('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
    //         ->select(
    //             'day_wise_assign_modules.*',
    //             'batches.name as batch_name',
    //             'day_wise_modules.day as day_name',
    //             'speaking_modules.name as speaking_name',
    //             'listening_modules.name as listening_name',
    //             'reading_modules.name as reading_name',
    //             'writting_modules.name as writing_name'
    //         );

    //     if ($request->filled('batch_id')) {
    //         $query->where('day_wise_assign_modules.batch_id', $request->batch_id);
    //     }

    //     $day_wise_assign_module = $query->orderBy('day_wise_assign_modules.day_id', 'Asc')
    //         ->get();


    //     $day              = DayWiseModule::orderBy('id', 'ASC')->get();
    //     $listening_module = ListeningModule::orderBy('id', 'ASC')->get();
    //     $reading_module   = ReadingModule::orderBy('id', 'ASC')->get();
    //     $writing_module   = WrittingModule::orderBy('id', 'ASC')->get();
    //     $speaking_module  = SpeakingModule::orderBy('id', 'ASC')->get();

    //     if (auth()->user()->role == 'teacher') {
    //         $user_id = auth()->user()->id;

    //         $teacher = Teacher::where('teacher_id', $user_id)->first();

    //         $batch_ids = $teacher
    //             ? TeacherBatch::where('teacher_id', $teacher->id)->pluck('batch_id')
    //             : collect();

    //         $batch = Batch::whereIn('id', $batch_ids)->orderBy('id', 'asc')->get();
    //     } else {
    //         $batch = Batch::orderBy('id', 'asc')->get();
    //     }

    //     return view('day_wise_module_assign.day_wise_module_assign', compact(
    //         'day_wise_assign_module',
    //         'batch',
    //         'day',
    //         'speaking_module',
    //         'listening_module',
    //         'reading_module',
    //         'writing_module'
    //     ));
    // }
    public function day_wise_assign_module(Request $request)
    {
        if (auth()->user()->role == 'teacher') {
            $user_id = auth()->user()->id;
            $teacher = Teacher::where('teacher_id', $user_id)->first();
            $batch_ids = $teacher
                ? TeacherBatch::where('teacher_id', $teacher->id)->pluck('batch_id')
                : collect();
            $batch = Batch::whereIn('id', $batch_ids)->orderBy('id', 'asc')->get();

            // teacher এর জন্য সবসময় একটা batch filter থাকবে — batch_id না দিলে প্রথম batch
            $activeBatchId = $request->filled('batch_id') ? $request->batch_id : optional($batch->first())->id;
        } else {
            $batch = Batch::orderBy('id', 'asc')->get();

            // admin এর জন্য "All Batch" default — batch_id দিলে তবেই filter হবে
            $activeBatchId = $request->filled('batch_id') ? $request->batch_id : null;
        }

        $query = DayWiseAssignModule::leftJoin('batches', 'day_wise_assign_modules.batch_id', '=', 'batches.id')
            ->leftJoin('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
            ->leftJoin('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
            ->leftJoin('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
            ->leftJoin('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
            ->leftJoin('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
            ->select(
                'day_wise_assign_modules.*',
                'batches.name as batch_name',
                'day_wise_modules.day as day_name',
                'speaking_modules.name as speaking_name',
                'listening_modules.name as listening_name',
                'reading_modules.name as reading_name',
                'writting_modules.name as writing_name'
            );

        if ($activeBatchId) {
            $query->where('day_wise_assign_modules.batch_id', $activeBatchId);
        }

        $day_wise_assign_module = $query->orderBy('day_wise_assign_modules.day_id', 'Asc')->get();

        $day              = DayWiseModule::orderBy('id', 'ASC')->get();
        $listening_module = ListeningModule::orderBy('id', 'ASC')->get();
        $reading_module   = ReadingModule::orderBy('id', 'ASC')->get();
        $writing_module   = WrittingModule::orderBy('id', 'ASC')->get();
        $speaking_module  = SpeakingModule::orderBy('id', 'ASC')->get();

        return view('day_wise_module_assign.day_wise_module_assign', compact(
            'day_wise_assign_module',
            'batch',
            'day',
            'speaking_module',
            'listening_module',
            'reading_module',
            'writing_module'
        ));
    }


    // public function show_day_wise_module(Request $request)
    // {
    //     $id   = $request->id;
    //     $user = auth()->user();

    //     // batch_id single বা JSON array — দুটোই handle
    //     $batchIds = $user->batch;
    //     if (is_string($batchIds)) {
    //         $decoded  = json_decode($batchIds, true);
    //         $batchIds = is_array($decoded) ? $decoded : [$batchIds];
    //     } elseif (!is_array($batchIds)) {
    //         $batchIds = [$batchIds];
    //     }
    //     $batchIds = array_filter($batchIds);

    //     // ── Guard: এই student এর batch এ এই day assign আছে কি না ──
    //     $assign = DayWiseAssignModule::where('day_id', $id)
    //         ->whereIn('batch_id', $batchIds)
    //         ->first();

    //     if (!$assign) {
    //         return redirect()->route('frontend.exam_module_others')
    //             ->with('error', 'This day is not assigned to your batch.');
    //     }

    //     if (!$assign->is_running) {
    //         $msg = match ($assign->time_status) {
    //             'upcoming' => 'This day will start on ' . $assign->start_time->format('d M Y, h:i A') . '.',
    //             'expired'  => 'The time has expired (' . $assign->end_time->format('d M Y, h:i A') . ').',
    //             default    => 'This day is currently closed.',
    //         };

    //         return redirect()->route('frontend.exam_module_others')->with('error', $msg);
    //     }

    //     // ── Module details ──
    //     $day_wise_assign_module = DayWiseAssignModule::where('day_wise_assign_modules.day_id', $assign->day_id)
    //         ->leftJoin('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
    //         ->leftJoin('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
    //         ->leftJoin('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
    //         ->leftJoin('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
    //         ->leftJoin('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
    //         ->select(
    //             'day_wise_assign_modules.*',
    //             'day_wise_modules.day as day_name',
    //             'speaking_modules.name as speaking_name',
    //             'listening_modules.name as listening_name',
    //             'reading_modules.name as reading_name',
    //             'writting_modules.name as writing_name'
    //         )
    //         ->first();

    //     $exits_check = DayWiseModule::where('id', $day_wise_assign_module->day_id)->first();

    //     return view('day_wise_module_assign.day_wise_show_module_details', compact('day_wise_assign_module', 'exits_check'));
    // }
    // public function show_day_wise_module_reading(Request $request)
    // {
    //     $id = $request->id;
    //     $user = auth()->user();
    //     $student_id = Auth::user()->id;

    //     // batch_id single বা JSON array — দুটোই handle
    //     $batchIds = $user->batch;
    //     if (is_string($batchIds)) {
    //         $decoded  = json_decode($batchIds, true);
    //         $batchIds = is_array($decoded) ? $decoded : [$batchIds];
    //     } elseif (!is_array($batchIds)) {
    //         $batchIds = [$batchIds];
    //     }
    //     $batchIds = array_filter($batchIds);

    //     // ── Guard: এই student এর batch এ এই day assign আছে কি না ──
    //     $assign = DayWiseAssignModule::where('day_id', $id)
    //         ->whereIn('batch_id', $batchIds)
    //         ->first();

    //     if (!$assign) {
    //         return redirect()->route('frontend.exam_module_others')
    //             ->with('error', 'This day is not assigned to your batch.');
    //     }

    //     if (!$assign->is_running) {
    //         $msg = match ($assign->time_status) {
    //             'upcoming' => 'This day will start on ' . $assign->start_time->format('d M Y, h:i A') . '.',
    //             'expired'  => 'The time has expired (' . $assign->end_time->format('d M Y, h:i A') . ').',
    //             default    => 'This day is currently closed.',
    //         };

    //         return redirect()->route('frontend.exam_module_others')->with('error', $msg);
    //     }
    //     $day_wise_assign_module = DayWiseAssignModule::where('day_wise_assign_modules.day_id', $assign->day_id)
    //         ->join('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
    //         ->join('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
    //         ->join('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
    //         ->join('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
    //         ->join('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
    //         ->select('day_wise_assign_modules.*', 'day_wise_modules.day as day_name', 'speaking_modules.name as speaking_name', 'listening_modules.name as listening_name', 'reading_modules.name as reading_name', 'writting_modules.name as writing_name')
    //         ->orderBy('day_wise_assign_modules.id', 'ASC')
    //         ->first();
    //     $exits_check = DayWiseModule::where('id', $day_wise_assign_module->day_id)->first();
    //     return view('day_wise_module_assign.day_wise_show_module_details_reading', compact('day_wise_assign_module', 'student_id', 'exits_check'));
    // }

    // public function show_day_wise_module_writing(Request $request)
    // {
    //     $id = $request->id;
    //     $user = auth()->user();
    //     $student_id = Auth::user()->id;

    //     // batch_id single বা JSON array — দুটোই handle
    //     $batchIds = $user->batch;
    //     if (is_string($batchIds)) {
    //         $decoded  = json_decode($batchIds, true);
    //         $batchIds = is_array($decoded) ? $decoded : [$batchIds];
    //     } elseif (!is_array($batchIds)) {
    //         $batchIds = [$batchIds];
    //     }
    //     $batchIds = array_filter($batchIds);

    //     // ── Guard: এই student এর batch এ এই day assign আছে কি না ──
    //     $assign = DayWiseAssignModule::where('day_id', $id)
    //         ->whereIn('batch_id', $batchIds)
    //         ->first();

    //     if (!$assign) {
    //         return redirect()->route('frontend.exam_module_others')
    //             ->with('error', 'This day is not assigned to your batch.');
    //     }

    //     if (!$assign->is_running) {
    //         $msg = match ($assign->time_status) {
    //             'upcoming' => 'This day will start on ' . $assign->start_time->format('d M Y, h:i A') . '.',
    //             'expired'  => 'The time has expired (' . $assign->end_time->format('d M Y, h:i A') . ').',
    //             default    => 'This day is currently closed.',
    //         };

    //         return redirect()->route('frontend.exam_module_others')->with('error', $msg);
    //     }
    //     $day_wise_assign_module = DayWiseAssignModule::where('day_wise_assign_modules.day_id', $assign->day_id)
    //         ->join('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
    //         ->join('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
    //         ->join('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
    //         ->join('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
    //         ->join('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
    //         ->select('day_wise_assign_modules.*', 'day_wise_modules.day as day_name', 'speaking_modules.name as speaking_name', 'listening_modules.name as listening_name', 'reading_modules.name as reading_name', 'writting_modules.name as writing_name')
    //         ->orderBy('day_wise_assign_modules.id', 'ASC')
    //         ->first();
    //     $exits_check = DayWiseModule::where('id', $day_wise_assign_module->day_id)->first();
    //     return view('day_wise_module_assign.day_wise_show_module_details_writing', compact('day_wise_assign_module', 'student_id', 'exits_check'));
    // }

    // public function show_day_wise_module_speaking(Request $request)
    // {
    //     $id = $request->id;
    //     $user = auth()->user();
    //     $student_id = Auth::user()->id;


    //     // batch_id single বা JSON array — দুটোই handle
    //     $batchIds = $user->batch;
    //     if (is_string($batchIds)) {
    //         $decoded  = json_decode($batchIds, true);
    //         $batchIds = is_array($decoded) ? $decoded : [$batchIds];
    //     } elseif (!is_array($batchIds)) {
    //         $batchIds = [$batchIds];
    //     }
    //     $batchIds = array_filter($batchIds);

    //     // ── Guard: এই student এর batch এ এই day assign আছে কি না ──
    //     $assign = DayWiseAssignModule::where('day_id', $id)
    //         ->whereIn('batch_id', $batchIds)
    //         ->first();

    //     if (!$assign) {
    //         return redirect()->route('frontend.exam_module_others')
    //             ->with('error', 'This day is not assigned to your batch.');
    //     }

    //     if (!$assign->is_running) {
    //         $msg = match ($assign->time_status) {
    //             'upcoming' => 'This day will start on ' . $assign->start_time->format('d M Y, h:i A') . '.',
    //             'expired'  => 'The time has expired (' . $assign->end_time->format('d M Y, h:i A') . ').',
    //             default    => 'This day is currently closed.',
    //         };

    //         return redirect()->route('frontend.exam_module_others')->with('error', $msg);
    //     }
    //     $day_wise_assign_module = DayWiseAssignModule::where('day_wise_assign_modules.day_id', $assign->day_id)
    //         ->join('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
    //         ->join('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
    //         ->join('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
    //         ->join('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
    //         ->join('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
    //         ->select('day_wise_assign_modules.*', 'day_wise_modules.day as day_name', 'speaking_modules.name as speaking_name', 'listening_modules.name as listening_name', 'reading_modules.name as reading_name', 'writting_modules.name as writing_name')
    //         ->orderBy('day_wise_assign_modules.id', 'ASC')
    //         ->first();


    //     $exits_check = DayWiseModule::where('id', $day_wise_assign_module->day_id)->first();
    //     return view('day_wise_module_assign.day_wise_show_module_details_speaking', compact('day_wise_assign_module', 'student_id', 'exits_check'));
    // }

    // public function show_day_wise_module_complete(Request $request)
    // {
    //     $day_id = $request->day_id;
    //     $user = auth()->user();

    //     // batch_id single বা JSON array — দুটোই handle
    //     $batchIds = $user->batch;
    //     if (is_string($batchIds)) {
    //         $decoded  = json_decode($batchIds, true);
    //         $batchIds = is_array($decoded) ? $decoded : [$batchIds];
    //     } elseif (!is_array($batchIds)) {
    //         $batchIds = [$batchIds];
    //     }
    //     $batchIds = array_filter($batchIds);

    //     // ── Guard: এই student এর batch এ এই day assign আছে কি না ──
    //     $assign = DayWiseAssignModule::where('day_id', $day_id)
    //         ->whereIn('batch_id', $batchIds)
    //         ->first();

    //     if (!$assign) {
    //         return redirect()->route('frontend.exam_module_others')
    //             ->with('error', 'This day is not assigned to your batch.');
    //     }

    //     if (!$assign->is_running) {
    //         $msg = match ($assign->time_status) {
    //             'upcoming' => 'This day will start on ' . $assign->start_time->format('d M Y, h:i A') . '.',
    //             'expired'  => 'The time has expired (' . $assign->end_time->format('d M Y, h:i A') . ').',
    //             default    => 'This day is currently closed.',
    //         };

    //         return redirect()->route('frontend.exam_module_others')->with('error', $msg);
    //     }

    //     $day_wise_assign_module = DayWiseAssignModule::where('day_wise_assign_modules.day_id', $assign->day_id)
    //         ->join('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
    //         ->join('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
    //         ->join('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
    //         ->join('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
    //         ->join('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
    //         ->select('day_wise_assign_modules.*', 'day_wise_modules.day as day_name', 'speaking_modules.name as speaking_name', 'listening_modules.name as listening_name', 'reading_modules.name as reading_name', 'writting_modules.name as writing_name')
    //         ->orderBy('day_wise_assign_modules.id', 'ASC')
    //         ->first();

    //     $exits_check = DayWiseModule::where('id', $day_wise_assign_module->day_id)->first();

    //     return view('day_wise_module_assign.day_wise_show_module_details_complete', compact('day_wise_assign_module', 'day_id', 'exits_check'));
    // }


public function show_day_wise_module(Request $request)
{
    $dayId     = $request->id ?? $request->day_id;
    $user      = auth()->user();
    $studentId = Auth::id();

    // ── batch_id single বা JSON array — দুটোই handle ──
    $batchIds = $user->batch;

    if (is_string($batchIds)) {
        $decoded  = json_decode($batchIds, true);
        $batchIds = is_array($decoded) ? $decoded : [$batchIds];
    } elseif (!is_array($batchIds)) {
        $batchIds = [$batchIds];
    }

    $batchIds = array_filter($batchIds);

    // ── Guard: এই student এর batch এ এই day assign আছে কি না ──
    $assign = DayWiseAssignModule::where('day_id', $dayId)
        ->whereIn('batch_id', $batchIds)
        ->first();

    if (!$assign) {
        return redirect()->route('frontend.exam_module_others')
            ->with('error', 'This day is not assigned to your batch.');
    }

    if (!$assign->is_running) {
        $msg = match ($assign->time_status) {
            'upcoming' => 'This day will start on ' . $assign->start_time->format('d M Y, h:i A') . '.',
            'expired'  => 'The time has expired (' . $assign->end_time->format('d M Y, h:i A') . ').',
            default    => 'This day is currently closed.',
        };

        return redirect()->route('frontend.exam_module_others')->with('error', $msg);
    }

    // ── Module details ──
    $day_wise_assign_module = DayWiseAssignModule::where('day_wise_assign_modules.day_id', $assign->day_id)
        ->leftJoin('day_wise_modules', 'day_wise_assign_modules.day_id', '=', 'day_wise_modules.id')
        ->leftJoin('listening_modules', 'day_wise_assign_modules.listening_module_id', '=', 'listening_modules.id')
        ->leftJoin('reading_modules', 'day_wise_assign_modules.reading_module_id', '=', 'reading_modules.id')
        ->leftJoin('writting_modules', 'day_wise_assign_modules.writing_module_id', '=', 'writting_modules.id')
        ->leftJoin('speaking_modules', 'day_wise_assign_modules.speaking_module_id', '=', 'speaking_modules.id')
        ->select(
            'day_wise_assign_modules.*',
            'day_wise_modules.day as day_name',
            'listening_modules.name as listening_name',
            'reading_modules.name as reading_name',
            'writting_modules.name as writing_name',
            'speaking_modules.name as speaking_name'
        )
        ->orderBy('day_wise_assign_modules.id', 'ASC')
        ->first();

    if (!$day_wise_assign_module) {
        return redirect()->route('frontend.exam_module_others')
            ->with('error', 'Module details not found for this day.');
    }

    /*
    |----------------------------------------------------------------------
    | Progress
    |----------------------------------------------------------------------
    | results টেবিলে এক student + এক day = এক row।
    | যে module submit হয়, তার *_id কলামে value বসে।
    | তাই কলাম খালি না থাকা মানেই ওই module complete।
    |
    | ⚠️ 'results' — আপনার টেবিলের আসল নাম হলে ঠিক আছে, নাহলে বদলান।
    */
    $row = DB::table('results')
        ->where('day_id', $assign->day_id)
        ->where('student_id', $studentId)
        ->first();

    $filled = function ($value) {
        return !is_null($value) && trim((string) $value) !== '' && $value != 0;
    };

    $progress = [
        'listening' => $row ? $filled($row->listening_id) : false,
        'reading'   => $row ? $filled($row->reading_id)   : false,
        'writing'   => $row ? $filled($row->writing_id)   : false,
        'speaking'  => $row ? $filled($row->speaking_id)  : false,
    ];

    $exits_check = DayWiseModule::where('id', $day_wise_assign_module->day_id)->first();

    return view('day_wise_module_assign.day_wise_show_module_details', [
        'day_wise_assign_module' => $day_wise_assign_module,
        'exits_check'            => $exits_check,
        'progress'               => $progress,
        'student_id'             => $studentId,
        'day_id'                 => $assign->day_id,
    ]);
}

/*
|--------------------------------------------------------------------------
| পুরনো route গুলো ভাঙবে না — সব একই পেজে
|--------------------------------------------------------------------------
*/
public function show_day_wise_module_reading(Request $request)
{
    return $this->show_day_wise_module($request);
}

public function show_day_wise_module_writing(Request $request)
{
    return $this->show_day_wise_module($request);
}

public function show_day_wise_module_speaking(Request $request)
{
    return $this->show_day_wise_module($request);
}

public function show_day_wise_module_complete(Request $request)
{
    return $this->show_day_wise_module($request);
}
    
    // public function day_wise_assign_module_store(Request $request)
    // {
    //     $data = new DayWiseAssignModule();
    //     $data->day_id = $request->day_id;
    //     $data->listening_module_id = $request->listening_module_id;
    //     $data->reading_module_id = $request->reading_module_id;
    //     $data->writing_module_id = $request->writing_module_id;
    //     $data->speaking_module_id = $request->speaking_module_id;
    //     $data->save();

    //     return back()->with('success', 'Day Wise Module Assigned Successfully');
    // }
    // public function day_wise_assign_module_destroy(Request $request)
    // {

    //     DayWiseAssignModule::where('id', $request->id)->delete();
    //     return back()->with('success', 'Day Wise Module Successfully Deleted');
    // }
    /** Add — আগের মতোই সব required */
    // public function day_wise_assign_module_store(Request $request)
    // {
    //     $request->validate([
    //         'batch_id'            => 'required',
    //         'day_id'              => 'required',
    //         'listening_module_id' => 'required',
    //         'reading_module_id'   => 'required',
    //         'writing_module_id'   => 'required',
    //         'speaking_module_id'  => 'required',
    //     ]);

    //     $exists = DayWiseAssignModule::where('batch_id', $request->batch_id)
    //         ->where('day_id', $request->day_id)
    //         ->exists();

    //     if ($exists) {
    //         return back()->with('error', 'এই batch এ এই day আগেই assign করা আছে।');
    //     }

    //     DayWiseAssignModule::create([
    //         'batch_id'            => $request->batch_id,
    //         'day_id'              => $request->day_id,
    //         'listening_module_id' => $request->listening_module_id,
    //         'reading_module_id'   => $request->reading_module_id,
    //         'writing_module_id'   => $request->writing_module_id,
    //         'speaking_module_id'  => $request->speaking_module_id,
    //         'start_time'          => Carbon::parse($request->start_time),
    //         'end_time'            => Carbon::parse($request->end_time),
    //         'status'              => 1,
    //     ]);

    //     return back()->with('success', 'Module assign সফল হয়েছে।');
    // }
    public function day_wise_assign_module_store(Request $request)
    {
        $request->validate([
            'day_id'              => 'required',
            'batch_id'            => 'required|array|min:1',
            'batch_id.*'          => 'required',
            'start_time'          => 'required|array',
            'end_time'            => 'required|array',
            'listening_module_id' => 'required',
            'reading_module_id'   => 'required',
            'writing_module_id'   => 'required',
            'speaking_module_id'  => 'required',
        ]);

        $created = 0;
        $skipped = [];
        $invalid = [];

        foreach ($request->batch_id as $batchId) {

            $start = $request->input("start_time.$batchId");
            $end   = $request->input("end_time.$batchId");

            if (!$start || !$end || Carbon::parse($end)->lte(Carbon::parse($start))) {
                $invalid[] = $batchId;
                continue;
            }

            $duplicate = DayWiseAssignModule::where('batch_id', $batchId)
                ->where('day_id', $request->day_id)
                ->exists();

            if ($duplicate) {
                $skipped[] = $batchId;
                continue;
            }

            DayWiseAssignModule::create([
                'batch_id'            => $batchId,
                'day_id'              => $request->day_id,
                'listening_module_id' => $request->listening_module_id,
                'reading_module_id'   => $request->reading_module_id,
                'writing_module_id'   => $request->writing_module_id,
                'speaking_module_id'  => $request->speaking_module_id,
                'start_time'          => Carbon::parse($start),
                'end_time'            => Carbon::parse($end),
                'status'              => 1,
            ]);

            $created++;
        }

        $msg = [];
        if ($created)        $msg[] = $created . ' টা batch assign হয়েছে';
        if (count($skipped)) $msg[] = count($skipped) . ' টা batch এ এই day আগেই ছিল';
        if (count($invalid)) $msg[] = count($invalid) . ' টা batch এর time ভুল (end time অবশ্যই start এর পরে হতে হবে)';

        if (!$created) {
            return back()->with('error', implode(', ', $msg) . '।');
        }

        return back()->with('success', implode(', ', $msg) . '।');
    }

    /** Update — শুধু batch + day + time required, module গুলো optional */
    public function day_wise_assign_module_update(Request $request, $id)
    {
        $request->validate([
            'batch_id'   => 'required',
            'day_id'     => 'required',
            'start_time' => 'required|date',
            'end_time'   => 'required|date|after:start_time',
        ]);

        $item = DayWiseAssignModule::findOrFail($id);

        $duplicate = DayWiseAssignModule::where('batch_id', $request->batch_id)
            ->where('day_id', $request->day_id)
            ->where('id', '!=', $item->id)
            ->exists();

        if ($duplicate) {
            return back()->with('error', 'এই batch এ এই day আগেই assign করা আছে।');
        }

        $item->update([
            'batch_id'            => $request->batch_id,
            'day_id'              => $request->day_id,
            'start_time'          => Carbon::parse($request->start_time),
            'end_time'            => Carbon::parse($request->end_time),
        ]);

        return back()->with('success', 'Update সফল হয়েছে।');
    }

    /** Emergency time extend */
    public function day_wise_assign_module_time_update(Request $request, $id)
    {
        $item = DayWiseAssignModule::findOrFail($id);

        if ($request->filled('extend_minutes')) {
            $base = $item->end_time && $item->end_time->isFuture()
                ? $item->end_time
                : Carbon::now();

            $item->end_time = $base->copy()->addMinutes((int) $request->extend_minutes);
        } else {
            $request->validate([
                'start_time' => 'required|date',
                'end_time'   => 'required|date|after:start_time',
            ]);

            $item->start_time = Carbon::parse($request->start_time);
            $item->end_time   = Carbon::parse($request->end_time);
        }

        $item->status = 1;
        $item->save();

        return back()->with('success', 'Time update হয়েছে — নতুন শেষ সময়: ' . $item->end_time->format('d M Y, h:i A'));
    }

    public function day_wise_assign_module_toggle($id)
    {
        $item = DayWiseAssignModule::findOrFail($id);
        $item->status = (int) $item->status === 1 ? 0 : 1;
        $item->save();

        return back()->with('success', 'Status update হয়েছে।');
    }

    public function day_wise_assign_module_destroy($id)
    {
        DayWiseAssignModule::findOrFail($id)->delete();

        return back()->with('success', 'Delete হয়েছে।');
    }
}
