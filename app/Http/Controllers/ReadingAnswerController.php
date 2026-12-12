<?php

namespace App\Http\Controllers;

use App\Models\ReadingAnswer;
use App\Models\ReadingModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReadingAnswerController extends Controller
{
    const MAX_QUESTIONS = 40;

    public function create(Request $request)
    {
        $reading_module = ReadingModule::orderBy('id', 'asc')->get();
        return view('ReadingAnswer.reading_answer', compact('reading_module'));
    }

    public function answer($module_id)
    {
        $answers = ReadingAnswer::where('reading_module_id', $module_id)
            ->orderByRaw('CAST(question_serial_no AS UNSIGNED) ASC')
            ->get();

        return response()->json($answers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'module_id' => 'required',
            'answers'   => 'required|array|max:' . self::MAX_QUESTIONS,
            'answers.*' => 'nullable|string|max:255',
        ], [
            'answers.max' => 'Maximum ' . self::MAX_QUESTIONS . ' questions are allowed.',
        ]);

        DB::transaction(function () use ($request) {

            ReadingAnswer::where('reading_module_id', $request->module_id)->delete();

            $serial = 1;

            foreach ($request->answers as $answer) {
                $answer = trim((string) $answer);
                if ($answer !== '') {
                    if ($serial > self::MAX_QUESTIONS) {
                        break;
                    }
                    ReadingAnswer::create([
                        'reading_module_id'  => $request->module_id,
                        'question_serial_no' => $serial,
                        'answer'             => $answer,
                    ]);
                    $serial++;
                }
            }
        });

        return response()->json(['status' => true, 'message' => 'Reading Answers saved!']);
    }

    /**
     * Delete a single saved answer and re-number the rest.
     */
    public function destroy($id)
    {
        $answer = ReadingAnswer::findOrFail($id);
        $moduleId = $answer->reading_module_id;
        $answer->delete();

        $rows = ReadingAnswer::where('reading_module_id', $moduleId)
            ->orderByRaw('CAST(question_serial_no AS UNSIGNED) ASC')
            ->get();

        $serial = 1;
        foreach ($rows as $row) {
            $row->update(['question_serial_no' => $serial]);
            $serial++;
        }

        return response()->json(['status' => true, 'message' => 'Answer deleted!']);
    }

    /**
     * Download demo CSV (no package used).
     */
    /**
     * Download demo CSV (no package used) — 40 rows.
     */
    /**
     * Download demo CSV (no package used) — 40 rows, answer column empty.
     */
    public function demoCsv()
    {
        $filename = 'reading_answers_demo.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma'              => 'no-cache',
            'Expires'             => '0',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['question_serial_no', 'answer']);

            for ($i = 1; $i <= self::MAX_QUESTIONS; $i++) {
                fputcsv($out, [$i, '']);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import CSV -> returns parsed answers as JSON (not saved yet).
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return response()->json(['status' => false, 'message' => 'Could not read the file.'], 422);
        }

        $answers = [];
        $rowIndex = 0;

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $rowIndex++;

            if ($rowIndex === 1 && isset($row[0])) {
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
            }

            if ($row === [null] || count(array_filter($row, fn($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            if ($rowIndex === 1 && stripos(trim((string) $row[0]), 'question') !== false) {
                continue;
            }

            $answer = count($row) >= 2 ? trim((string) $row[1]) : trim((string) $row[0]);

            if ($answer === '') {
                continue;
            }

            $answers[] = mb_substr($answer, 0, 255);

            if (count($answers) >= self::MAX_QUESTIONS) {
                break;
            }
        }

        fclose($handle);

        if (empty($answers)) {
            return response()->json(['status' => false, 'message' => 'No valid rows found in the CSV.'], 422);
        }

        return response()->json([
            'status'  => true,
            'message' => count($answers) . ' answers imported. Review and press Save All.',
            'answers' => $answers,
        ]);
    }
}
