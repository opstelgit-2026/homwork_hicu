<?php

namespace App\Http\Controllers;

use App\Models\DayWiseAssignModule;
use App\Models\DayWiseModule;
use App\Models\Result;
use App\Models\User;
use App\Models\Batch;
use App\Models\WritingTest;
use App\Models\WrittingModule;
use App\Models\WrittingQuestion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WritingTestController extends Controller
{
    /* ===================== Groq settings ===================== */

    /** Real key belongs in .env as GROQ_API_KEY. This constant is the fallback. */
 
    protected const GROQ_ENDPOINT     = 'https://api.groq.com/openai/v1/chat/completions';
    protected const GROQ_TEXT_MODEL   = 'openai/gpt-oss-20b';   // best free-tier headroom
    protected const GROQ_VISION_MODEL = 'qwen/qwen3.8-27b';     // only Groq model taking images
    protected const GROQ_TEMPERATURE  = 0.1;
    protected const GROQ_TOKEN_SAVER  = true;                   // false = include the Band 9 rewrite

    /** Only a completely empty box is skipped. Anything the student actually
     *  typed gets marked — a short or off-topic script is scored low and told
     *  why, never bounced back as "invalid". */
    protected const GROQ_MIN_WORDS    = 1;

    /** Max attempts per model before giving up on it. */
    protected const GROQ_MAX_ATTEMPTS = 3;

    /** Task 1 charts are read in a separate, small vision call: an image plus
     *  a 30-annotation response overruns the vision model's budget and comes
     *  back truncated, which used to leave Task 1 with no marks at all. */
    protected const GROQ_CHART_TOKENS = 900;

    /** Both tasks must be evaluated before submission is considered complete. */
    protected const EVALUATE_TASK1 = true;


    /* ===================== marking taxonomy ===================== */

    /**
     * Teacher marking codes → category bucket. Mirrors the printed result
     * sheet exactly, so an AI-marked script and a hand-marked script produce
     * the same five-category Error Summary.
     */
    protected const CODE_CATEGORY = [
        'TA'   => 'ta_tr',
        'TR'  => 'ta_tr',
        '?M'  => 'ta_tr',
        'CC'   => 'cc',
        '//'  => 'cc',
        'LR'   => 'lr',
        'WW'  => 'lr',
        'W.F.' => 'lr',
        '++'   => 'good',
        'GRA'  => 'gra',
        'GA'  => 'gra',
        'SS'  => 'gra',
        'S/P'  => 'gra',
        'W.O' => 'gra',
        'T'   => 'gra',
        '^' => 'gra',
        'SP'   => 'basic',
        'P'   => 'basic',
        '[]'  => 'basic',
    ];

    /**
     * Plain-English meaning of each code, shown next to every highlight so the
     * student can see WHY a word was marked without knowing the shorthand.
     */
    protected const CODE_MEANING = [
        'TA'   => 'Task Achievement — does not answer the question',
        'TR'   => 'Task Response — does not answer the question',
        '?M'   => 'Meaning is not clear',
        'CC'   => 'Cohesion & Coherence — linking or flow problem',
        '//'   => 'A new paragraph should start here',
        'LR'   => 'Weak or imprecise vocabulary',
        'WW'   => 'Wrong word',
        'W.F.' => 'Wrong word form',
        '++'   => 'Good word or sentence',
        'GRA'  => 'Grammatical range problem',
        'GA'   => 'Grammatical accuracy',
        'SS'   => 'Sentence structure',
        'S/P'  => 'Singular / plural mistake',
        'W.O'  => 'Wrong word order',
        'T'    => 'Wrong tense',
        '^'    => 'Something is missing (article, preposition or verb)',
        'SP'   => 'Spelling mistake',
        'P'    => 'Punctuation mistake',
        '[]'   => 'This word is not necessary',
    ];

    /** Display label + highlight colour per category (same palette as the sheet). */
    protected const CATEGORIES = [
        'gra'   => ['label' => 'Grammatical Range & Accuracy',     'color' => '#c58a8a'],
        'basic' => ['label' => 'Basic Writing Mistakes',           'color' => '#f5843c'],
        'ta_tr' => ['label' => 'Task Achievement / Task Response', 'color' => '#f5d020'],
        'cc'    => ['label' => 'Cohesion & Coherence',             'color' => '#74c832'],
        'lr'    => ['label' => 'Lexical Resource',                 'color' => '#3ba9e0'],
        'good'  => ['label' => 'Good Word / Sentence',             'color' => '#9fe1cb'],
    ];


    /* ===================== pages ===================== */

    public function writing_test(Request $request)
    {
        $student_id               = $request->student_id;
        $day_assign_module_day_id = $request->day_id;

        $day_assign_module = DayWiseAssignModule::where('day_id', $request->day_id)->first();

        if (! $day_assign_module) {
            return redirect()->back()->with('error', 'No module assigned for this day.');
        }

        $writing_module_id = $day_assign_module->writing_module_id;
        $writing_module    = WrittingModule::where('id', $writing_module_id)->first();

        if (! $writing_module) {
            return redirect()->back()->with('error', 'Writing module not found.');
        }

        $writing_type_module = $writing_module->writting_module_type_id;

        // Batch is mandatory for everyone — no admin bypass.
        $batch_id = $this->batchIds(Auth::user()->batch ?? null);


        if (empty($batch_id)) {
            return redirect()->back()->with('error', 'No batch assigned to this user.');
        }

        // Strict: only a question matching the user's batch is shown.
        $question = $this->resolveQuestion($writing_module_id, $day_assign_module_day_id, $batch_id);


        if (! $question) {
            return redirect()->back()->with('error', 'No question found for your batch.');
        }

        return view('Academic.writing_test_testing', compact(
            'question',
            'writing_module_id',
            'student_id',
            'writing_type_module',
            'day_assign_module_day_id'
        ));
    }

    public function all_writing_modules_test()
    {
        $writing_test_list = WritingTest::join('writting_modules', 'writting_modules.id', '=', 'writing_tests.test_id')
            ->join('writting_module_types', 'writting_module_types.id', '=', 'writing_tests.test_type_id')
            ->select('writing_tests.*', 'writting_modules.name as module_name', 'writting_module_types.name as module_type_name')
            ->get();

        return view('WritingTestResult.writing_test_list', compact('writing_test_list'));
    }

    /**
     * Writing result page. Accepts either `writing_id` or `test_id` for the
     * module, so both the old and new links keep working.
     */
    public function writing_test_result(Request $request)
    {
        $day_id     = $request->day_id;
        $student_id = $request->student_id;
        $writing_id = $request->writing_id ?? $request->test_id;

        $writing_test_list = WritingTest::where('writing_tests.day_id', $day_id)
            ->where('writing_tests.test_id', $writing_id)
            ->where('writing_tests.student_id', $student_id)
            ->join('writting_modules', 'writting_modules.id', '=', 'writing_tests.test_id')
            ->join('writting_module_types', 'writting_module_types.id', '=', 'writing_tests.test_type_id')
            ->select('writing_tests.*', 'writting_modules.name as module_name', 'writting_module_types.name as module_type_name')
            ->first();

        $batch_id = $this->batchIds(User::where('id', $student_id)->value('batch'));

        // allowFallback = true: display of an already-submitted script must not
        // break because the student moved to another batch.
        $writing_question_list = $this->resolveQuestion($writing_id, $day_id, $batch_id, true);

        $day_name = DayWiseModule::where('id', $day_id)->first();

        // Error Summary badges, exactly as on the printed sheet — derived from
        // the stored feedback JSON, so no extra column is needed.
        $error_summary = $this->readErrorSummary($writing_test_list);

        return view('WritingTestResult.writing_test_result', [
            'writing_test_list'     => $writing_test_list,
            'writing_question_list' => $writing_question_list,
            'error_summary'         => $error_summary,
            'categories'            => self::CATEGORIES,
            'day_name'              => $day_name,
            'day_id'                => $day_id,
            'student_id'            => $student_id,
            'writing_id'            => $writing_id,
        ]);
    }

    /**
     * Teacher's marking. The table has only one `feedback` column and one
     * overall band column, so both task comments and both task bands are
     * stored together in `feedback` as JSON:
     * {"task1": "...", "task2": "...", "t1_band": 5.5, "t2_band": 4.5}
     *
     * The overall band is recomputed server-side from the two task bands
     * (Task 2 counts double) so it can never drift from what the teacher
     * entered, whatever the browser posted.
     */
    // public function writing_test_feedback(Request $request)
    // {
    //     $validated = $request->validate([
    //         'student_id'     => 'required',
    //         'day_id'         => 'required',
    //         'writing_id'     => 'required',
    //         't1_band'        => 'nullable|numeric|min:0|max:9',
    //         't2_band'        => 'nullable|numeric|min:0|max:9',
    //         'overall_band'   => 'nullable|numeric|min:0|max:9',
    //         'task1_feedback' => 'nullable|string|max:20000',
    //         'task2_feedback' => 'nullable|string|max:20000',
    //     ]);

    //     $t1 = isset($validated['t1_band']) && $validated['t1_band'] !== null ? (float) $validated['t1_band'] : null;
    //     $t2 = isset($validated['t2_band']) && $validated['t2_band'] !== null ? (float) $validated['t2_band'] : null;

    //     $payload = [
    //         'task1'   => (string) ($validated['task1_feedback'] ?? ''),
    //         'task2'   => (string) ($validated['task2_feedback'] ?? ''),
    //         't1_band' => $t1,
    //         't2_band' => $t2,
    //     ];

    //     // Derived from the task bands whenever at least one is given;
    //     // otherwise whatever the teacher typed by hand.
    //     $overall = $this->overallBand($t1, $t2);

    //     if ($overall === null && isset($validated['overall_band']) && $validated['overall_band'] !== null) {
    //         $overall = $this->roundBand((float) $validated['overall_band']);
    //     }

    //     WritingTest::where('student_id', $validated['student_id'])
    //         ->where('day_id', $validated['day_id'])
    //         ->where('test_id', $validated['writing_id'])
    //         ->update([
    //             'feedback'               => json_encode($payload, JSON_UNESCAPED_UNICODE),
    //             'teacher_id'             => auth()->user()->id,
    //             'teachers_overall_brand' => $overall,
    //             'feedback_date'          => Carbon::now(),
    //         ]);

    //     return redirect()->back()->with('success', 'Marking saved successfully!');
    // }
    public function writing_test_feedback(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'day_id'     => 'required',
            'writing_id' => 'required',
            't1_band'    => 'nullable|numeric|min:0|max:9',
            't2_band'    => 'nullable|numeric|min:0|max:9',
        ]);

        $student_id = $request->student_id;
        $day_id     = $request->day_id;
        $writing_id = $request->writing_id;

        $test = WritingTest::where('student_id', $student_id)
            ->where('day_id', $day_id)
            ->where('test_id', $writing_id)
            ->first();

        if (!$test) {
            return back()->with('success', 'Test not found.');
        }

        $half = function ($n) {
            return round($n * 2) / 2;
        };

        $t1_band = $request->filled('t1_band') ? (float) $request->t1_band : null;
        $t2_band = $request->filled('t2_band') ? (float) $request->t2_band : null;

        // Overall is always recomputed here, so a stale read-only field can never
        // be posted. Task 2 counts double.
        if ($t1_band !== null && $t2_band !== null) {
            $overall = $half(($t1_band + 2 * $t2_band) / 3);
        } elseif ($t1_band !== null) {
            $overall = $half($t1_band);
        } elseif ($t2_band !== null) {
            $overall = $half($t2_band);
        } else {
            $overall = null;
        }

        // Teacher's highlights arrive as JSON from the marking panel. Everything is
        // rebuilt from the category list, so nothing user-supplied reaches the view
        // as colour or label.
        $cats = self::CATEGORIES;

        $cleanMarks = function ($json) use ($cats) {
            $rows = json_decode((string) $json, true);

            if (!is_array($rows)) {
                return [];
            }

            $out = [];

            foreach ($rows as $r) {
                if (!is_array($r)) {
                    continue;
                }

                $text = trim((string) ($r['text'] ?? ''));

                if ($text === '') {
                    continue;
                }

                $code = (string) ($r['code'] ?? '');

                if (!isset($cats[$code])) {
                    continue;
                }

                $out[] = [
                    'text'       => mb_substr($text, 0, 400),
                    'code'       => $code,
                    'meaning'    => $cats[$code]['label'] ?? $code,
                    'color'      => $cats[$code]['color'] ?? '#c58a8a',
                    'correction' => mb_substr(trim((string) ($r['correction'] ?? '')), 0, 200),
                    'comment'    => mb_substr(trim((string) ($r['comment'] ?? '')), 0, 500),
                    'matched'    => true,
                    'by'         => ($r['by'] ?? '') === 'ai' ? 'ai' : 'teacher',
                ];

                if (count($out) >= 300) {
                    break;
                }
            }

            return $out;
        };

        // Keep any other keys that were already in the legacy JSON.
        $old = json_decode((string) $test->feedback, true);
        $payload = is_array($old) ? $old : [];

        $payload['task1']          = (string) $request->task1_feedback;
        $payload['task2']          = (string) $request->task2_feedback;
        $payload['t1_band']        = $t1_band;
        $payload['t2_band']        = $t2_band;
        $payload['t1_annotations'] = $cleanMarks($request->t1_marks);
        $payload['t2_annotations'] = $cleanMarks($request->t2_marks);
        $payload['marked_at']      = now()->toDateTimeString();

        WritingTest::where('student_id', $student_id)
            ->where('day_id', $day_id)
            ->where('test_id', $writing_id)
            ->update([
                'feedback'               => json_encode($payload, JSON_UNESCAPED_UNICODE),
                'teachers_overall_brand' => $overall,
                'teacher_id'             => auth()->id(),
            ]);

        return back()->with('success', 'Marking saved.');
    }


    /* ===================== submit + AI ===================== */

    public function writing_test_store(Request $request)
    {
        $student_id = Auth::user()->id;
        $day_id     = $request->day_id;
        $data       = User::where('id', $student_id)->first();

        DayWiseModule::where('id', $request->day_id)->update([
            'writing' => 1
        ]);

        /* ---- 1. Save answers first. A slow or failed AI call must never
                  cost the student their submission. ---- */
        $test = WritingTest::updateOrCreate(
            [
                'student_id'   => $student_id,
                'day_id'       => $request->day_id,
                'test_id'      => $request->test_id,
                'test_type_id' => $request->writing_module_type_id,
            ],
            [
                'part_one_attempted'  => $request->part_one_attempted,
                'part_two_attempted'  => $request->part_two_attempted,
                'part_one_word_count' => $request->part_one_word_count,
                'part_two_word_count' => $request->part_two_word_count,
            ]
        );

        Result::updateOrCreate(
            [
                'day_id'     => $request->day_id,
                'student_id' => $student_id,
                'batch_id'   => $data->batch,
            ],
            [
                'writing_id' => $request->test_id
            ]
        );

        /* ---- 2. Mark whatever the student wrote. An off-topic or short
                  script is marked and scored low with the reason recorded —
                  it is never handed back to the student as "not relevant".
                  Only a real technical failure asks for a retry. ---- */
        @set_time_limit(280);

        try {
            $evaluation = $this->evaluateAndFlatten(
                $request->test_id,
                $request->day_id,
                $this->batchIds($data->batch ?? null),
                $request->part_one_attempted,
                $request->part_two_attempted
            );

            $test->update($evaluation);

            if ($evaluation['ai_status'] === 'failed') {
                return redirect()
                    ->back()
                    ->with('error', 'The evaluation service did not respond. Your answers are saved — please click Finish Test again to retry.');
            }
        } catch (\Throwable $e) {
            Log::error('IELTS auto-feedback failed', [
                'writing_test_id' => $test->id,
                'error'           => $e->getMessage(),
            ]);
            $test->update(['ai_status' => 'failed', 'ai_evaluated_at' => now()]);

            return redirect()
                ->back()
                ->with('error', 'Evaluation failed. Your answers were saved — please click Finish Test again to retry evaluation.');
        }

        return redirect()
            ->route('day_wise_module.show_day_wise_module_speaking', [
                'id'         => $day_id,
                'student_id' => $student_id,
            ])
            ->with('success', 'Writing test submitted successfully!');
    }

    /**
     * Live "Get AI Feedback" button. Shares the same 24h cache as the submit
     * path, so clicking it does not cost an extra Groq call.
     */
    public function ai_feedback(Request $request)
    {
        $validated = $request->validate([
            'task_num' => 'required|integer|in:1,2',
            'test_id'  => 'required',
            'day_id'   => 'required',
            'essay'    => 'required|string|max:20000',
        ]);

        $taskNum = (int) $validated['task_num'];

        $question = $this->resolveQuestion(
            $validated['test_id'],
            $validated['day_id'],
            $this->batchIds(Auth::user()->batch ?? null),
            true
        );

        if (! $question) {
            return response()->json(['ok' => false, 'error' => 'Question not found.'], 404);
        }

        $result = $this->groqEvaluate(
            $taskNum,
            $validated['essay'],
            $this->taskPromptText($question, $taskNum),
            $this->taskImagePath($question, $taskNum)
        );

        if (! $result) {
            return response()->json([
                'ok'    => false,
                'error' => 'AI feedback is temporarily unavailable. Please try again shortly.',
            ], 503);
        }

        return response()->json([
            'ok'      => true,
            'data'    => $result,
            'summary' => $this->buildErrorSummary(
                $taskNum === 1 ? $result : null,
                $taskNum === 2 ? $result : null
            ),
        ]);
    }


    /* ===================== evaluation ===================== */

    /**
     * Evaluates both tasks and returns a flat column => value array ready for
     * $test->update(). Only real writing_tests columns go in here.
     */
    protected function evaluateAndFlatten($testId, $dayId, array $batchIds, ?string $part1, ?string $part2): array
    {
        // The essay prompt and the graph image live on WrittingQuestion,
        // NOT on WrittingModule — the module row only carries name/type.
        $question = $this->resolveQuestion($testId, $dayId, $batchIds, true);

        if (! $question) {
            return ['ai_status' => 'skipped', 'ai_evaluated_at' => now()];
        }

        $t1 = self::EVALUATE_TASK1
            ? $this->groqEvaluate(1, $part1, $this->taskPromptText($question, 1), $this->taskImagePath($question, 1))
            : null;

        $t2 = $this->groqEvaluate(2, $part2, $this->taskPromptText($question, 2), $this->taskImagePath($question, 2));

        $band1 = $this->band($t1, 'overall');
        $band2 = $this->band($t2, 'overall');

        return [
            'part_one_feedback' => $t1,
            'part_two_feedback' => $t2,

            'part_one_band'     => $band1,
            'part_two_band'     => $band2,
            'overall_band'      => $this->overallBand($band1, $band2),

            'part_one_ta'       => $this->band($t1, 'ta'),
            'part_one_cc'       => $this->band($t1, 'cc'),
            'part_one_lr'       => $this->band($t1, 'lr'),
            'part_one_gra'      => $this->band($t1, 'gra'),

            'part_two_ta'       => $this->band($t2, 'ta'),
            'part_two_cc'       => $this->band($t2, 'cc'),
            'part_two_lr'       => $this->band($t2, 'lr'),
            'part_two_gra'      => $this->band($t2, 'gra'),

            'ai_status'         => $this->aiStatus($t1, $t2, $part1, $part2),
            'ai_evaluated_at'   => now(),
        ];
    }

    /**
     * One task, marked.
     *
     * A task with a chart goes through two calls: the vision model describes
     * the chart in plain text (a small, reliable request), then the text model
     * marks the script with that description in hand. Sending the image and
     * asking for 20-35 annotations in one call overruns the vision model's
     * token budget and the JSON comes back truncated — which is why Task 1
     * used to end up with no marks at all.
     */
    protected function groqEvaluate(int $taskNum, ?string $essay, string $taskPrompt = '', ?string $imagePath = null): ?array
    {
        $apiKey = $this->groqKey();
        $essay  = trim((string) $essay);

        if ($apiKey === '' || ! $this->isGradeable($essay)) {
            return null;
        }

        $image     = $this->encodeImage($imagePath);
        $chartText = $image ? $this->describeChart($apiKey, $image) : null;

        $result = $this->groqAttempt($apiKey, self::GROQ_TEXT_MODEL, $taskNum, $essay, $taskPrompt, $chartText);

        if ($result) {
            // Recorded so the result page can say whether the data claims were
            // actually checked against the chart or not.
            $result['has_chart']  = $image !== null;
            $result['chart_read'] = $chartText !== null;
        }

        return $result;
    }

    /**
     * Reads the chart/graph image and returns its figures as plain text.
     * Null when the vision model could not read it — marking then continues
     * without the data cross-check, and the page says so.
     */
    protected function describeChart(string $apiKey, string $image): ?string
    {
        $cacheKey = 'ielts_chart:v1:' . md5($image);

        $cached = Cache::get($cacheKey);

        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $instruction = "Read this IELTS Writing Task 1 chart. List every label with its exact figure, "
            . "state the chart type, the time period covered, the largest and smallest values, and the "
            . "single most important overall trend or comparison. Plain text only, no commentary, under 200 words.";

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(15)
                ->timeout(90)
                ->post(self::GROQ_ENDPOINT, [
                    'model'                 => self::GROQ_VISION_MODEL,
                    'max_completion_tokens' => self::GROQ_CHART_TOKENS,
                    'temperature'           => 0,
                    'reasoning_effort'      => 'none',
                    'messages'              => [[
                        'role'    => 'user',
                        'content' => [
                            ['type' => 'text',      'text' => $instruction],
                            ['type' => 'image_url', 'image_url' => ['url' => $image]],
                        ],
                    ]],
                ]);
        } catch (\Throwable $e) {
            Log::warning('Chart read failed', ['error' => $e->getMessage()]);
            return null;
        }

        if ($response->failed()) {
            Log::warning('Chart read API error', [
                'status' => $response->status(),
                'body'   => $response->json('error.message') ?? substr($response->body(), 0, 300),
            ]);
            return null;
        }

        $text = trim((string) $response->json('choices.0.message.content'));

        if ($text === '') {
            Log::warning('Chart read returned empty content');
            return null;
        }

        Cache::put($cacheKey, $text, now()->addWeek());

        return $text;
    }

    /** Retry loop against the text model. Cached 24h on the essay text. */
    protected function groqAttempt(string $apiKey, string $model, int $taskNum, string $essay, string $taskPrompt, ?string $chartText): ?array
    {
        // v6 = two-step chart reading.
        $cacheKey = 'ielts_fb:v6:' . md5(implode('|', [
            $model,
            $taskNum,
            self::GROQ_TOKEN_SAVER ? 'saver' : 'full',
            $taskPrompt,
            $essay,
            $chartText ? md5($chartText) : 'nochart',
        ]));

        $cached = Cache::get($cacheKey);

        if (is_array($cached) && $this->isWellFormed($cached)) {
            return $cached;
        }

        $result = null;

        for ($attempt = 1; $attempt <= self::GROQ_MAX_ATTEMPTS; $attempt++) {
            $raw       = $this->groqRequest($apiKey, $model, $taskNum, $essay, $taskPrompt, $chartText);
            $candidate = $this->normalizeResult($raw, $essay);

            if ($this->isWellFormed($candidate)) {
                $result = $candidate;
                break;
            }

            Log::warning('Groq attempt did not return a marked result, retrying', [
                'task'    => $taskNum,
                'model'   => $model,
                'attempt' => $attempt,
                'result'  => $raw,
            ]);

            $result = null;

            if ($attempt < self::GROQ_MAX_ATTEMPTS) {
                usleep(500000);
            }
        }

        if (is_array($result)) {
            Cache::put($cacheKey, $result, now()->addDay());
        }

        return $result;
    }

    /**
     * A well-formed result carries all four criterion scores and an
     * annotations array. "overall" is not checked — it is computed here, never
     * taken from the model.
     */
    protected function isWellFormed(?array $result): bool
    {
        if (! is_array($result)) {
            return false;
        }

        foreach (['ta', 'cc', 'lr', 'gra'] as $key) {
            if (! isset($result[$key]['score']) || ! is_numeric($result[$key]['score'])) {
                return false;
            }
        }

        return isset($result['annotations']) && is_array($result['annotations']);
    }

    protected function groqRequest(string $apiKey, string $model, int $taskNum, string $essay, string $taskPrompt, ?string $chartText): ?array
    {
        $userText = "IELTS Writing Task {$taskNum}.\nTask prompt:\n{$taskPrompt}";

        if ($chartText) {
            $userText .= "\n\nWhat the attached chart actually shows (read from the image):\n{$chartText}"
                . "\n\nCheck every figure and comparison in the essay against this chart data.";
        }

        $userText .= "\n\nStudent Essay:\n{$essay}";

        $payload = [
            'model'                 => $model,
            'max_completion_tokens' => self::GROQ_TOKEN_SAVER ? 5000 : 7000,
            'temperature'           => self::GROQ_TEMPERATURE,
            'response_format'       => ['type' => 'json_object'],
            'messages'              => [
                ['role' => 'system', 'content' => $this->groqSystemPrompt($taskNum, $chartText !== null)],
                ['role' => 'user',   'content' => $userText],
            ],
        ];

        // Both families are reasoning models. Keep thinking short/off, otherwise
        // the reasoning eats the token budget and the JSON comes back truncated.
        if (str_contains($model, 'gpt-oss')) {
            $payload['reasoning_effort'] = 'low';
        }
        if (str_contains($model, 'qwen')) {
            $payload['reasoning_effort'] = 'none';
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(15)
                ->timeout(180)
                ->post(self::GROQ_ENDPOINT, $payload);
        } catch (\Throwable $e) {
            Log::warning('Groq call failed', ['task' => $taskNum, 'error' => $e->getMessage()]);
            return null;
        }

        if ($response->status() === 429) {
            Log::warning('Groq rate limit hit', [
                'task'        => $taskNum,
                'retry_after' => $response->header('retry-after'),
            ]);
            return null;
        }

        if ($response->failed()) {
            Log::warning('Groq API error', [
                'task'   => $taskNum,
                'model'  => $model,
                'status' => $response->status(),
                'body'   => $response->json('error.message') ?? substr($response->body(), 0, 500),
            ]);
            return null;
        }

        $raw = trim(str_replace(['```json', '```'], '', (string) $response->json('choices.0.message.content')));

        if ($raw === '') {
            Log::warning('Groq returned empty content', ['task' => $taskNum, 'model' => $model]);
            return null;
        }

        $decoded = json_decode($raw, true);

        if (! is_array($decoded)) {
            Log::warning('Groq returned non-JSON content', ['task' => $taskNum, 'snippet' => substr($raw, 0, 300)]);
            return null;
        }

        return $decoded;
    }


    /* ===================== annotation handling ===================== */

    /**
     * Cleans a raw model response: canonicalises every marking code, attaches
     * the plain-English meaning, verifies the marked text really exists in the
     * essay (so the page can highlight it), keeps the relevance verdict and
     * the Task 1 chart audit, and recomputes the band.
     */
    protected function normalizeResult(?array $result, string $essay): ?array
    {
        if (! is_array($result)) {
            return null;
        }

        // A model that still tries the old refusal shortcut is treated as a
        // miss so the retry loop asks it to mark the script instead.
        unset($result['invalid'], $result['reason']);

        $clean = [];
        $seen  = [];

        foreach ((array) ($result['annotations'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $text = trim((string) ($item['text'] ?? ''));
            $code = $this->normalizeCode((string) ($item['code'] ?? ''));

            if ($text === '' || $code === null) {
                continue;
            }

            // Same span marked with the same code twice → keep one.
            $fingerprint = mb_strtolower($text) . '|' . $code;

            if (isset($seen[$fingerprint])) {
                continue;
            }

            $seen[$fingerprint] = true;

            $category = self::CODE_CATEGORY[$code];

            $clean[] = [
                'text'       => $text,
                'code'       => $code,
                'meaning'    => self::CODE_MEANING[$code] ?? $code,
                'category'   => $category,
                'label'      => self::CATEGORIES[$category]['label'],
                'color'      => self::CATEGORIES[$category]['color'],
                'correction' => trim((string) ($item['correction'] ?? '')),
                'comment'    => trim((string) ($item['comment'] ?? '')),
                // false => the model quoted something not literally in the
                // essay, so the page lists it instead of highlighting it.
                'matched'    => $this->essayContains($essay, $text),
            ];
        }

        $result['annotations']  = $clean;
        $result['error_counts'] = $this->countErrors($clean);

        // Relevance verdict — an off-topic script is still fully marked, but
        // the page needs to say plainly that it was off-topic.
        $relevance = strtolower(trim((string) ($result['relevance'] ?? 'on_topic')));

        $result['relevance'] = in_array($relevance, ['on_topic', 'partly_off_topic', 'off_topic', 'not_assessable'], true)
            ? $relevance
            : 'on_topic';

        $result['relevance_note'] = trim((string) ($result['relevance_note'] ?? ''));

        // Task 1 data audit: each claim the student made, checked against what
        // the chart actually shows.
        $checks = [];

        foreach ((array) ($result['chart_check'] ?? []) as $c) {
            if (! is_array($c) || trim((string) ($c['claim'] ?? '')) === '') {
                continue;
            }

            $verdict = strtolower(trim((string) ($c['verdict'] ?? 'unclear')));

            $checks[] = [
                'claim'   => trim((string) $c['claim']),
                'verdict' => in_array($verdict, ['matches', 'wrong', 'unclear'], true) ? $verdict : 'unclear',
                'chart'   => trim((string) ($c['chart_says'] ?? '')),
            ];
        }

        $result['chart_check']   = $checks;
        $result['overview_ok']   = ! empty($result['overview_ok']);
        $result['overview_note'] = trim((string) ($result['overview_note'] ?? ''));

        // Legacy shapes the older result blades still read.
        $result['lr']['misspellings'] = array_values(array_map(
            fn($a) => ['wrong' => $a['text'], 'correct' => $a['correction']],
            array_filter($clean, fn($a) => in_array($a['code'], ['SP', 'WW', 'W.F.'], true))
        ));

        $result['gra']['grammatical_errors'] = array_values(array_map(
            fn($a) => [
                'error'         => $a['text'],
                'fix'           => $a['correction'],
                'rule_violated' => $a['meaning'],
            ],
            array_filter($clean, fn($a) => $a['category'] === 'gra')
        ));

        // The JSON template carries 0.0 placeholders and weaker models echo
        // them, so the band is never taken from the model — it is recomputed
        // here from the four criterion scores.
        $criteria = [];

        foreach (['ta', 'cc', 'lr', 'gra'] as $key) {
            $score = $result[$key]['score'] ?? null;

            if (is_numeric($score) && $score >= 1 && $score <= 9) {
                $criteria[] = (float) $score;
            }
        }

        $result['overall'] = count($criteria) === 4
            ? $this->roundBand(array_sum($criteria) / 4)
            : null;

        return $result;
    }

    /** Maps any model spelling of a marking code to its canonical form. */
    protected function normalizeCode(string $code): ?string
    {
        $raw = strtoupper(trim($code));

        if ($raw === '') {
            return null;
        }

        if (isset(self::CODE_CATEGORY[$raw])) {
            return $raw;
        }

        $compact = str_replace([' ', '.'], '', $raw);

        $aliases = [
            'TA' => 'TA',
            'TR' => 'TR',
            '?M' => '?M',
            'M?' => '?M',
            'CC' => 'CC',
            '//' => '//',
            'NP' => '//',
            'LR' => 'LR',
            'WW' => 'WW',
            'WF' => 'W.F.',
            '++' => '++',
            'GRA' => 'GRA',
            'GA' => 'GA',
            'SS' => 'SS',
            'S/P' => 'S/P',
            'SP/' => 'S/P',
            'WO' => 'W.O',
            'W/O' => 'W.O',
            'T' => 'T',
            '^' => '^',
            'SP' => 'SP',
            'P' => 'P',
            '[]' => '[]',
        ];

        return $aliases[$compact] ?? null;
    }

    /** Per-category error counts. '++' is positive and kept separately. */
    protected function countErrors(array $annotations): array
    {
        $counts = ['gra' => 0, 'basic' => 0, 'ta_tr' => 0, 'cc' => 0, 'lr' => 0, 'good' => 0];

        foreach ($annotations as $a) {
            $key = $a['category'] ?? null;

            if ($key && isset($counts[$key])) {
                $counts[$key]++;
            }
        }

        return $counts;
    }

    /**
     * Merged Error Summary badge row (both tasks), highest count first — the
     * same ordering as the printed result sheet.
     */
    protected function buildErrorSummary(?array $t1, ?array $t2): array
    {
        $totals = ['gra' => 0, 'basic' => 0, 'ta_tr' => 0, 'cc' => 0, 'lr' => 0, 'good' => 0];

        foreach ([$t1, $t2] as $feedback) {
            if (! is_array($feedback)) {
                continue;
            }

            $counts = $feedback['error_counts'] ?? $this->countErrors((array) ($feedback['annotations'] ?? []));

            foreach ($totals as $key => $value) {
                $totals[$key] = $value + (int) ($counts[$key] ?? 0);
            }
        }

        $summary = [];

        foreach (self::CATEGORIES as $key => $meta) {
            if ($key === 'good') {
                continue;
            }

            $summary[] = [
                'key'   => $key,
                'label' => $meta['label'],
                'color' => $meta['color'],
                'count' => $totals[$key],
            ];
        }

        usort($summary, fn($a, $b) => $b['count'] <=> $a['count']);

        return [
            'categories'  => $summary,
            'good_points' => $totals['good'],
            'total'       => array_sum(array_column($summary, 'count')),
        ];
    }

    /**
     * Error Summary is derived data, not a stored column — it is rebuilt from
     * the two feedback payloads every time the result page loads.
     */
    protected function readErrorSummary($test): array
    {
        if (! $test) {
            return $this->buildErrorSummary(null, null);
        }

        return $this->buildErrorSummary(
            $this->asArray($test->part_one_feedback ?? null),
            $this->asArray($test->part_two_feedback ?? null)
        );
    }

    protected function asArray($value): ?array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : null;
        }

        return null;
    }

    protected function essayContains(string $essay, string $needle): bool
    {
        if ($needle === '') {
            return false;
        }

        return mb_stripos($essay, $needle) !== false;
    }


    /* ===================== helpers ===================== */

    protected function groqKey(): string
    {
        return (string) (env('GROQ_API_KEY') ?: self::GROQ_API_KEY);
    }

    /** Normalises User::$batch (json array, single id, or null) to an array. */
    protected function batchIds($batch): array
    {
        if (is_array($batch)) {
            return array_values(array_filter($batch, fn($b) => $b !== null && $b !== ''));
        }

        if (is_string($batch) && str_starts_with(trim($batch), '[')) {
            $decoded = json_decode($batch, true);
            return is_array($decoded) ? array_values(array_filter($decoded)) : [];
        }

        return ($batch === null || $batch === '') ? [] : [$batch];
    }

    /**
     * Finds the question for a module + day, restricted to the user's batch.
     * $allowFallback drops the batch filter when nothing matches — used for
     * marking and for displaying an already-submitted script.
     */
    protected function resolveQuestion($writingModuleId, $dayId, array $batchIds = [], bool $allowFallback = false)
    {
        $base = fn() => WrittingQuestion::where('day_id', $dayId)
            ->where('writing_module_id', $writingModuleId);

        if (! empty($batchIds)) {
            $question = $base()
                ->where(function ($q) use ($batchIds) {
                    foreach ($batchIds as $bid) {
                        $q->orWhereJsonContains('batch_id', (string) $bid);
                    }
                })
                ->first();

            if ($question) {
                return $question;
            }

            return $allowFallback ? $base()->first() : null;
        }

        return $allowFallback ? $base()->first() : null;
    }

    /** Anything the student typed is marked. Only an empty box is skipped. */
    protected function isGradeable(string $essay): bool
    {
        if ($essay === '') {
            return false;
        }

        $words = preg_split('/\s+/u', $essay, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return count($words) >= self::GROQ_MIN_WORDS;
    }

    /** Reads a local image and returns it as a base64 data URL, or null. */
    protected function encodeImage(?string $path): ?string
    {
        if (! $path || ! is_file($path) || ! is_readable($path)) {
            return null;
        }

        if (filesize($path) > 4 * 1024 * 1024) {
            Log::info('Skipping task image, larger than 4MB', ['path' => $path]);
            return null;
        }

        $mime = @mime_content_type($path) ?: 'image/png';

        if (! str_starts_with($mime, 'image/')) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($path));
    }

    /** Pulls one score out of a feedback payload. */
    protected function band(?array $feedback, string $key): ?float
    {
        if (! $feedback) {
            return null;
        }

        $value = $key === 'overall'
            ? ($feedback['overall'] ?? null)
            : ($feedback[$key]['score'] ?? null);

        if (! is_numeric($value)) {
            return null;
        }

        $value = (float) $value;

        return ($value >= 0 && $value <= 9) ? $value : null;
    }

    /**
     * Official IELTS Writing weighting: Task 2 counts double Task 1.
     * overall = (Task1 + 2 x Task2) / 3, rounded to the nearest half band.
     */
    protected function overallBand(?float $t1, ?float $t2): ?float
    {
        if ($t1 === null && $t2 === null) {
            return null;
        }
        if ($t1 === null) {
            return $this->roundBand((float) $t2);
        }
        if ($t2 === null) {
            return $this->roundBand((float) $t1);
        }

        return $this->roundBand(($t1 + 2 * $t2) / 3);
    }

    /** IELTS half-band rounding: .25 -> .5, .75 -> next whole band. */
    protected function roundBand(float $average): float
    {
        return round($average * 2) / 2;
    }

    /**
     * ok = both marked, partial = one marked (the other box was empty),
     * failed = the student wrote something but nothing came back,
     * skipped = nothing was written at all.
     */
    protected function aiStatus(?array $t1, ?array $t2, ?string $part1, ?string $part2): string
    {
        $graded = (int) (bool) $t1 + (int) (bool) $t2;

        if ($graded === 2) {
            return 'ok';
        }
        if ($graded === 1) {
            return 'partial';
        }

        $attempted = trim((string) $part1) !== '' || trim((string) $part2) !== '';

        return $attempted ? 'failed' : 'skipped';
    }

    /** Rebuilds the on-screen question text so the examiner sees the same prompt. */
    protected function taskPromptText($question, int $taskNum): string
    {
        $fields = $taskNum === 1
            ? ['task1_title', 'task1_time_note', 'task1_instruction', 'task1_give_reasons', 'task1_word_req']
            : ['task2_title', 'task2_time_note', 'task2_topic_note', 'task2_instruction', 'task2_give_reasons', 'task2_word_req'];

        return collect($fields)
            ->map(fn($f) => trim((string) ($question->{$f} ?? '')))
            ->filter()
            ->implode("\n");
    }

    /** Absolute path of the first existing graph/chart image for the task. */
    protected function taskImagePath($question, int $taskNum): ?string
    {
        $raw    = $question->{"task{$taskNum}_images"} ?? null;
        $images = is_array($raw) ? $raw : (json_decode((string) $raw, true) ?: []);

        foreach ($images as $img) {
            $path = public_path("writing/task{$taskNum}/" . basename((string) $img));

            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }


    /**
     * Marking prompt. The examiner ALWAYS marks the script — an off-topic or
     * weak answer is marked, scored low, and the reason recorded, never
     * returned as a refusal. Every mark carries its own explanation.
     *
     * With a chart, two extra blocks are added: a claim-by-claim data audit
     * and an explicit overview verdict.
     */
    protected function groqSystemPrompt(int $taskNum = 2, bool $hasChart = false): string
    {
        $rules = <<<'TXT'
You are a strict certified IELTS Writing Examiner (British Council / IDP, 15+ years). Assess uncompromisingly, from evidence in the text. Never inflate scores. No superficial praise.

NEVER REFUSE TO MARK. Whatever the candidate submitted, you mark it — exactly as a real examiner does in the exam hall. There is no "invalid", no "cannot assess", no request to rewrite. Do not output the word "invalid". Always return the FULL marked JSON object below, with all four criteria scored and the annotations array filled.

Every criterion score must be between 1.0 and 9.0. Never score 0. A nonsense script is 1.0, not 0.

RELEVANCE. Judge how far the answer addresses the prompt and put the verdict in "relevance":
"on_topic"         — answers the question.
"partly_off_topic" — touches the topic but drifts or misses part of the task.
"off_topic"        — writes about something else.
"not_assessable"   — gibberish, random keystrokes, not English, or a copy of the prompt.
Whatever the verdict, YOU STILL MARK THE SCRIPT LINE BY LINE and still score all four criteria. Off-topic → TA/TR 1.0-3.0. Not assessable → 1.0 across all four. Put one plain sentence in "relevance_note" saying exactly what is off-topic and which part of the question was not answered. Never tell the candidate to resubmit.

BAND CALIBRATION
9.0 flawless control, fully extended ideas, natural cohesion.
8.0-8.5 sophisticated accurate vocabulary, complex structures, occasional un-systematic slips.
7.0-7.5 frequent error-free complex sentences, clear paragraphing, some collocation or transition flaws.
6.0-6.5 mix of simple and complex forms, clear overall, noticeable errors, basic or repetitive vocabulary.
5.5 and below frequent breakdowns, unclear structure, severe vocabulary limits, major omissions.
Score all four criteria independently. Identical scores across all four must be justified by the text.

AUDIT RULES
TA Task 1: deduct 0.5-1.0 for a missing overview, misreported or fabricated data, or missing key comparisons. Single-year static percentages described as "increased", "decreased" or "dropped" is a task error (code TA), not a grammar error. TA Task 2: deduct 0.5-1.0 for an ambiguous or inconsistent position, or arguments listed without extension or examples. Under-length answers lose TA/TR marks.
CC: cap at 6.5 if linking is formulaic (Firstly / Secondly / Furthermore / In conclusion) or paragraph boundaries are illogical.
LR: isolate spelling typos, awkward word choices, wrong collocations. Band 8.0+ needs vocabulary that is both sophisticated AND natural.
GRA: judge error-free sentence density. Frequent article, preposition, tense or punctuation errors force GRA below 7.0.

ERROR ANNOTATION — MANDATORY, THIS IS THE MOST IMPORTANT PART
Mark the script the way an examiner marks it on paper. Every single mistake becomes one object in "annotations". An empty annotations array on anything below Band 8 is a marking failure.
"text" must be copied CHARACTER-FOR-CHARACTER from the student's essay and must be SHORT — one word or a few words, never a whole sentence or paragraph. Never invent, correct or re-spell the text you quote; copy the student's own wrong spelling exactly as written.
Use ONLY these codes:
TA = task achievement failure (Task 1) | TR = task response failure (Task 2) | ?M = meaning is not clear
CC = cohesion/coherence problem | // = new paragraph needed here
LR = weak or imprecise vocabulary | WW = wrong word | W.F. = wrong form | ++ = good word or sentence (positive, not a mistake)
GRA = grammatical range problem | GA = grammatical accuracy | SS = sentence structure | S/P = singular/plural | W.O = wrong word order | T = wrong tense | ^ = something is missing (article, preposition, verb)
SP = spelling | P = punctuation | [] = this word is not necessary
Pick the single most precise code for each mistake: a misspelling is SP (not GA), a plural error is S/P (not GA), a missing article is ^ (not GA), a tense slip is T (not GA). Mark an off-topic sentence with TA or TR.
"correction" = the corrected word or phrase (use "" for TA/TR/CC/?M/'//'/++ where no rewrite applies).
"comment" = A SHORT PLAIN-ENGLISH REASON THE STUDENT CAN UNDERSTAND, maximum 10 words, explaining WHY this is wrong — not the code name. Good: "past tense needed, the chart shows last year". Bad: "tense error". Every annotation must have a real comment; never leave it empty and never repeat the code as the comment.
Be exhaustive, one object per occurrence, no grouping and no summarising. A weak Band 4-5 script normally yields 20-35 annotations. Add 1-3 "++" annotations only where the writing is genuinely good.

OUTPUT: Return ONE valid JSON object and nothing else. No markdown fences, no reasoning, no extra text. Do not include an "overall" field — the four criterion scores are what matter.
TXT;

        if ($taskNum === 1 && $hasChart) {
            $rules .= "\n\nCHART AUDIT — REQUIRED FOR THIS TASK\n"
                . "The chart data is given to you above in plain text. Take EVERY figure, percentage, "
                . "comparison and trend the student wrote and check it against that data. Put one object "
                . "in \"chart_check\" for each claim: \"claim\" quotes the student's own words, \"verdict\" "
                . "is \"matches\", \"wrong\" or \"unclear\", and \"chart_says\" states what the chart "
                . "actually shows for that figure. Every wrong figure must ALSO appear as an annotation with code TA.\n"
                . "Then judge the OVERVIEW. A Task 1 answer must state the main overall trend or the biggest "
                . "comparison, not just list numbers. Set \"overview_ok\" true or false and write one sentence "
                . "in \"overview_note\" saying what the overview does say, or what it should have said. "
                . "A missing overview costs 0.5-1.0 on TA.";
        }

        $head = <<<'TXT'

{
  "relevance": "on_topic",
  "relevance_note": "One plain sentence: how far the answer addresses the question, and what was not answered.",
  "ta": { "score": 0.0, "feedback": "Critical assessment of task fulfilment citing precise data or arguments; if the answer is off-topic or under length, say so directly here.",
    "key_points": [ { "sentence": "exact sentence from the student's text", "status": "valid", "comment": "how it advances or fails the task" } ] },
  "cc": { "score": 0.0, "feedback": "Critique of progression, pacing and paragraphing.",
    "linking_issues": "quote the repetitive or mechanical cohesive devices, or exactly: 'No significant linking issues found.'" },
  "lr": { "score": 0.0, "feedback": "Vocabulary range, precision, register, natural expression." },
  "gra": { "score": 0.0, "feedback": "Structural variation and error-free sentence density." },
  "annotations": [
    { "text": "exact span copied from the student's essay", "code": "SP", "correction": "corrected form", "comment": "plain reason the student can understand" }
  ],
  "overall_review": "Examiner's review, 5-8 sentences, quoting strings from the essay; name systemic weaknesses and strengths. If the script is off-topic, under length or barely readable, explain that here as the reason for the band.",
TXT;

        if ($taskNum === 1 && $hasChart) {
            $head = rtrim($head) . "\n"
                . '  "chart_check": [ { "claim": "the student\'s exact words", "verdict": "wrong", "chart_says": "what the chart really shows" } ],' . "\n"
                . '  "overview_ok": false,' . "\n"
                . '  "overview_note": "One sentence on the overview: what it says, or what it should have said.",';
        }

        $optimized = <<<'TXT'

  "optimized_composition": "Band 8.5/9.0 rewrite of the essay: fix all grammar, smooth the cohesion, deepen the vocabulary, but keep the student's own thesis, facts and arguments.",
TXT;

        $tail = <<<'TXT'

  "improve": [ "specific actionable tip 1 tied to their actual mistakes", "specific actionable tip 2", "specific actionable tip 3" ],
  "summary": "One direct, realistic sentence defining the candidate's operational tier."
}
TXT;

        return $rules . "\n" . $head . (self::GROQ_TOKEN_SAVER ? '' : $optimized) . $tail;
    }

    public function writing_result_print(Request $request)
    {
        /**
         * Printable version of the result sheet: a standalone page with no admin
         * chrome, which opens the browser's print dialog on load. Printing the
         * main page directly is unreliable — the master layout's CSS and the
         * sidebar fight the print stylesheet — so the sheet gets its own route
         * instead of a PDF package.
         */

        $day_id     = $request->day_id;
        $student_id = $request->student_id;
        $writing_id = $request->writing_id ?? $request->test_id;

        $test = WritingTest::where('writing_tests.day_id', $day_id)
            ->where('writing_tests.test_id', $writing_id)
            ->where('writing_tests.student_id', $student_id)
            ->join('writting_modules', 'writting_modules.id', '=', 'writing_tests.test_id')
            ->join('writting_module_types', 'writting_module_types.id', '=', 'writing_tests.test_type_id')
            ->select('writing_tests.*', 'writting_modules.name as module_name', 'writting_module_types.name as module_type_name')
            ->first();

        if (! $test) {
            return redirect()->back()->with('error', 'No writing submission found for this student and day.');
        }

        $batch_id = $this->batchIds(User::where('id', $student_id)->value('batch'));

        $batch_name = Batch::whereIn('id', $batch_id)->pluck('id')->implode(', ');
        return view('WritingTestResult.writing_test_result_print', [
            'test'          => $test,
            'question'      => $this->resolveQuestion($writing_id, $day_id, $batch_id, true),
            'student'       => User::find($student_id),
            'checker'       => $test->teacher_id ? User::find($test->teacher_id) : null,
            'day_name'      => DayWiseModule::where('id', $day_id)->first(),
            'error_summary' => $this->readErrorSummary($test),
            'student_batch' => $batch_name ? Batch::where('id', $batch_name)->first() : null,
            'categories'    => self::CATEGORIES,
        ]);
    }

    public function student_writing_result_print(Request $request)
    {

        /**
         * Printable version of the result sheet: a standalone page with no admin
         * chrome, which opens the browser's print dialog on load. Printing the
         * main page directly is unreliable — the master layout's CSS and the
         * sidebar fight the print stylesheet — so the sheet gets its own route
         * instead of a PDF package.
         */

        $day_id     = $request->day_id;
        $student_id = $request->student_id;
        $writing_id = $request->writing_id ?? $request->test_id;

        $test = WritingTest::where('writing_tests.day_id', $day_id)
            ->where('writing_tests.test_id', $writing_id)
            ->where('writing_tests.student_id', $student_id)
            ->join('writting_modules', 'writting_modules.id', '=', 'writing_tests.test_id')
            ->join('writting_module_types', 'writting_module_types.id', '=', 'writing_tests.test_type_id')
            ->select('writing_tests.*', 'writting_modules.name as module_name', 'writting_module_types.name as module_type_name')
            ->first();

        if (! $test) {
            return redirect()->back()->with('error', 'No writing submission found for this student and day.');
        }

        $batch_id = $this->batchIds(User::where('id', $student_id)->value('batch'));

        $batch_name = Batch::whereIn('id', $batch_id)->pluck('id')->implode(', ');
        return view('WritingTestResult.student_writing_test_result_print', [
            'test'          => $test,
            'question'      => $this->resolveQuestion($writing_id, $day_id, $batch_id, true),
            'student'       => User::find($student_id),
            'checker'       => $test->teacher_id ? User::find($test->teacher_id) : null,
            'day_name'      => DayWiseModule::where('id', $day_id)->first(),
            'error_summary' => $this->readErrorSummary($test),
            'student_batch' => $batch_name ? Batch::where('id', $batch_name)->first() : null,
            'categories'    => self::CATEGORIES,
        ]);
    }
}
