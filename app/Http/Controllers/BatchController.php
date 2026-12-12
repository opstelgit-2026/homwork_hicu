<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\WrittingQuestion;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function list()
    {
        $batch_module = Batch::latest()->get();
        return view('StudentBatch.batch_module', compact('batch_module'));
    }

    public function destroy(Request $request)
    {
        Batch::where('id', $request->id)->delete();
        return back()->with('success', 'Batch Module Successfully Deleted');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $data = new Batch();
        $data->name = $request->name;
        $data->save();

        return back()->with('success', 'Batch Module created Successfully');
    }

    public function batch_update(Request $request)
    {
        $data = WrittingQuestion::where('id', $request->id)->first();
        $data->update([
            'batch_id' => $request->batch_id
        ]);
        return back()->with('success', 'Batch Updated Successfully');
    }
}
