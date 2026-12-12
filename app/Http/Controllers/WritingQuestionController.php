<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\DayWiseModule;
use App\Models\WrittingModule;
use App\Models\WrittingQuestion;
use App\Models\WrittingQuestionBatch;
use Illuminate\Http\Request;

class WritingQuestionController extends Controller
{
    public function list(Request $request)
    {
        $writing_question = WrittingQuestion::orderby('day_id', 'asc')->paginate(30);
        $batch = Batch::orderBy('id', 'DESC')->get();
        return view('WritingQuestion.writing_question_list', compact('writing_question', 'batch'));
    }

    public function writing_question(Request $request)
    {
        $batch = Batch::orderBy('id', 'DESC')->get();
        $days = DayWiseModule::orderBy('id', 'asc')->get();
        $writing_module = WrittingModule::where('writting_module_type_id', '2')->orderBy('id', 'asc')->get();
        return view('WritingQuestion.add_writing_question', compact('days', 'batch', 'writing_module'));
    }

    public function writing_question_delete(Request $request)
    {
        WrittingQuestion::where('id', $request->id)->delete();
        return back()->with('error', 'Writing Question Successfully Deleted');
    }

    public function writing_question_view(Request $request)
    {
        $question = WrittingQuestion::where('id', $request->id)->orderBy('id', 'asc')->first();
     
        return view('WritingQuestion.view_writing_question', compact('question'));
    }

    public function destroy(Request $request) {}

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'task1.title'        => 'nullable|string|max:255',
            'task1.time_note'    => 'nullable|string|max:255',
            'task1.instruction'  => 'required|string|min:10',
            'task1.give_reasons' => 'nullable|string|max:2000',
            'task1.word_req'     => 'nullable|string|max:100',
            'task1.images'       => 'nullable|array',
            'task1.images.*'     => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',

            'task2.title'        => 'required|string|max:255',
            'task2.time_note'    => 'nullable|string|max:255',
            'task2.topic_note'   => 'nullable|string|max:255',
            'task2.instruction'  => 'required|string|min:10',
            'task2.give_reasons' => 'nullable|string|max:2000',
            'task2.word_req'     => 'nullable|string|max:100',
            'task2.images'       => 'nullable|array',
            'task2.images.*'     => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ], [
            'task1.instruction.required' => 'Task 1 instruction text is required.',
            'task1.instruction.min'      => 'Task 1 instruction must be at least 10 characters.',
            'task2.title.required'       => 'Task 2 title is required.',
            'task2.instruction.required' => 'Task 2 instruction text is required.',
            'task2.instruction.min'      => 'Task 2 instruction must be at least 10 characters.',
        ]);

        // ── 2. Get plain input data ──────────────────────────────
        $task1Data = $request->input('task1', []);
        $task2Data = $request->input('task2', []);

        // ── 3. Upload Task 1 Images ──────────────────────────────
        //
        //  Laravel nested file inputs (task1[images][]) must be
        //  accessed via $request->file('task1') then key 'images',
        //  NOT via $request->hasFile('task1.images').
        //
        $task1Images = [];

        $task1FileGroup = $request->file('task1');          // array|null
        if (is_array($task1FileGroup) && !empty($task1FileGroup['images'])) {
            foreach ($task1FileGroup['images'] as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('writing/task1', 'public');
                    $task1Images[] = $path;
                }
            }
        }

        // ── 4. Upload Task 2 Images ──────────────────────────────
        $task2Images = [];

        $task2FileGroup = $request->file('task2');          // array|null
        if (is_array($task2FileGroup) && !empty($task2FileGroup['images'])) {
            foreach ($task2FileGroup['images'] as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('writing/task2', 'public');
                    $task2Images[] = $path;
                }
            }
        }

        // ── 5. Save to Database ──────────────────────────────────
        $writing_question_id =    WrittingQuestion::create([
            'day_id'            => $request->input('day_id'),
            'batch_id'          => $request->input('batch_id'),
            'writing_module_id' => $request->input('writing_module_id'),
            'task1_title'       => $task1Data['title']       ?? 'TASK 1',
            'task1_time_note'   => $task1Data['time_note']   ?? null,
            'task1_instruction' => $task1Data['instruction'],
            'task1_give_reasons' => $task1Data['give_reasons'] ?? null,
            'task1_word_req'    => $task1Data['word_req']    ?? null,
            'task1_images'      => json_encode($task1Images), // e.g. ["writing/task1/abc.jpg"]

            'task2_title'       => $task2Data['title'],
            'task2_time_note'   => $task2Data['time_note']   ?? null,
            'task2_give_reasons' => $task2Data['give_reasons'] ?? null,
            'task2_topic_note'  => $task2Data['topic_note']  ?? null,
            'task2_instruction' => $task2Data['instruction'],
            'task2_word_req'    => $task2Data['word_req']    ?? null,
            'task2_images'      => json_encode($task2Images),
        ]);
        // return redirect()
        //     ->route('writing.questions.index')
        //     ->with('success', 'Writing questions saved successfully!');
      
        return redirect()->back()->with('success', 'Writing questions saved successfully!');
    }

    public function store_writing_question(Request $request) {}
}
