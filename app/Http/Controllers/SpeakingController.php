<?php

namespace App\Http\Controllers;

use App\Models\DayWiseModule;
use App\Models\SpeakingModule;
use App\Models\SpeakingQuestion;
use Illuminate\Http\Request;

class SpeakingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        // Return the view for the speaking module list
        $speaking_modules = SpeakingModule::orderBy('id', 'asc')->get();
        return view('SpeakingModule.speaking_module', compact('speaking_modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $data = new SpeakingModule();
        $data->name = $request->name;
        $data->save();

        return back()->with('success', 'Speaking Module created Successfully');
    }

    /**
     * Destroy a speaking module and return the view for the speaking module list.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        SpeakingModule::where('id', $request->id)->delete();
        return back()->with('success', 'Speaking Module Successfully Deleted');
    }

    public function speaking_question(Request $request)
    {
        $speaking_modules_question = SpeakingQuestion::orderBy('id', 'asc')->get();
        $day_wise_module = DayWiseModule::orderBy('id', 'asc')->get();
        $speaking_modules = SpeakingModule::orderBy('id', 'asc')->get();
        return view('SpeakingModuleQuestionAdd.speaking_module_question_add', compact('speaking_modules_question', 'day_wise_module', 'speaking_modules'));
    }

    public function store_speaking_question(Request $request)
    {
        $data = new SpeakingQuestion();
        $data->day_id = $request->day_id;
        $data->speaking_module_id = $request->speaking_module_id;
        $data->part1_questions = $request->part1_questions;
        $data->part2_questions = $request->part2_questions;
        $data->part3_questions = $request->part3_questions;
        $data->save();

        return back()->with('success', 'Speaking Module Question created Successfully');
    }

    public function speaking_question_view(Request $request)
    {
        $module = SpeakingQuestion::where('id', $request->id)->orderBy('id', 'asc')->first();
      
        return view('SpeakingModuleQuestionAdd.speaking_module_question_view', compact('module'));
    }

    public function speaking_question_delete(Request $request)
    {
        SpeakingQuestion::where('id', $request->id)->delete();
        return back()->with('success', 'Speaking Module Question Successfully Deleted');
    }
}
