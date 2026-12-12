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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WritingTestController extends Controller
{
    /* ===================== Groq settings ===================== */

 

    protected const GROQ_ENDPOINT    = 'https://api.groq.com/openai/v1/chat/completions';
    protected const GROQ_TEMPERATURE = 0.1;
    protected const GROQ_TOKEN_SAVER = true;

    protected const GROQ_MODELS = [
        'openai/gpt-oss-120b',
        'openai/gpt-oss-20b',
    ];

    protected const GROQ_MIN_WORDS = 1;

    /** Retry শুধু ১ বার */
    protected const GROQ_MAX_ATTEMPTS = 1;

    protected const GROQ_MAX_BACKOFF = 3;

    /** Output budget */
    protected const GROQ_MAX_TOKENS = 4500;

    /** HTTP timeouts — submit fast রাখতে ছোট */
    protected const GROQ_CONNECT_TIMEOUT = 4;
    protected const GROQ_TIMEOUT         = 45;

    protected const EVALUATE_TASK1 = true;


    /* ===================== marking taxonomy ===================== */

    protected const CODE_CATEGORY = [
        'TA' => 'ta_tr', 'TR' => 'ta_tr', '?M' => 'ta_tr',
        'CC' => 'cc', '//' => 'cc',
        'LR' => 'lr', 'WW' => 'lr', 'W.F.' => 'lr',
        '++' => 'good',
        'GRA' => 'gra', 'GA' => 'gra', 'SS' => 'gra', 'S/P' => 'gra',
        'W.O' => 'gra', 'T' => 'gra', '^' => 'gra',
        'SP' => 'basic', 'P' => 'basic', '[]' => 'basic',
    ];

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
        $batch_id            = $this->batchIds(Auth::user()->batch ?? null);

        if (empty($batch_id)) {
            return redirect()->back()->with('error', 'No batch assigned to this user.');
        }

        $question = $this->resolveQuestion($writing_module_id, $day_assign_module_day_id, $batch_id);

        if (! $question) {
            return redirect()->back()->with('error', 'No question found for your batch.');
        }

        return view('Academic.writing_test_testing', compact(
            'question', 'writing_module_id', 'student_id',
            'writing_type_module', 'day_assign_module_day_id'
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

        $writing_question_list = $this->resolveQuestion($writing_id, $day_id, $batch_id, true);

        $day_name = DayWiseModule::where('id', $day_id)->first();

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

        $half = fn($n) => round($n * 2) / 2;

        $t1_band = $request->filled('t1_band') ? (float) $request->t1_band : null;
        $t2_band = $request->filled('t2_band') ? (float) $request->t2_band : null;

        if ($t1_band !== null && $t2_band !== null) {
            $overall = $half(($t1_band + 2 * $t2_band) / 3);
        } elseif ($t1_band !== null) {
            $overall = $half($t1_band);
        } elseif ($t2_band !== null) {
            $overall = $half($t2_band);
        } else {
            $overall = null;
        }

        $cats = self::CATEGORIES;

        $cleanMarks = function ($json) use ($cats) {
            $rows = json_decode((string) $json, true);
            if (!is_array($rows)) return [];

            $out = [];
            foreach ($rows as $r) {
                if (!is_array($r)) continue;

                $text = trim((string) ($r['text'] ?? ''));
                if ($text === '') continue;

                $code = (string) ($r['code'] ?? '');
                if (!isset($cats[$code])) continue;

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

                if (count($out) >= 300) break;
            }

            return $out;
        };

        $old     = json_decode((string) $test->feedback, true);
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


    /* ===================== submit — FAST + BACKGROUND ===================== */

    public function writing_test_store(Request $request)
    {
        $student_id = Auth::user()->id;
        $day_id     = $request->day_id;
        $data       = User::where('id', $student_id)->first();

        DayWiseModule::where('id', $request->day_id)->update(['writing' => 1]);

        /* ---- 1. Save answers instantly ---- */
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
                'ai_status'           => 'pending',
                'ai_evaluated_at'     => null,
            ]
        );

        Result::updateOrCreate(
            [
                'day_id'     => $request->day_id,
                'student_id' => $student_id,
                'batch_id'   => $data->batch,
            ],
            ['writing_id' => $request->test_id]
        );

        /* ---- 2. Response পাঠানোর পরে background-এ AI চলবে ---- */
        $this->runInBackground(
            $test->id,
            $request->test_id,
            $request->day_id,
            $this->batchIds($data->batch ?? null),
            $request->part_one_attempted,
            $request->part_two_attempted
        );

        /* ---- 3. Instant redirect ---- */
        return redirect()
            ->route('day_wise_module.show_day_wise_module_speaking', [
                'id'         => $day_id,
                'student_id' => $student_id,
            ])
            ->with('success', 'Writing test Successfully submitted.');
    }

    /**
     * Response ক্লায়েন্টকে পাঠিয়ে দেওয়ার পরে AI evaluation চালাবে।
     * PHP-এর fastcgi_finish_request() ব্যবহার করে (php-fpm-এ সবচেয়ে ভালো কাজ করে),
     * অথবা register_shutdown_function fallback।
     *
     * কোনো Queue লাগবে না, কোনো worker চালু রাখতে হবে না।
     */
    protected function runInBackground(
        int $testId,
        $moduleId,
        $dayId,
        array $batchIds,
        ?string $part1,
        ?string $part2
    ): void {
        // Response ক্লায়েন্টকে পাঠিয়ে দাও, তারপর AI শুরু করো
        if (function_exists('fastcgi_finish_request')) {
            // PHP-FPM: response flush করে দেয়
            fastcgi_finish_request();
        }

        // Shutdown-এ AI চলবে — response এর timeout আর ধরবে না
        register_shutdown_function(function () use ($testId, $moduleId, $dayId, $batchIds, $part1, $part2) {
            // নিজের PHP process আলাদা রাখতে ignore_user_abort
            @ignore_user_abort(true);
            @set_time_limit(0);
            @ini_set('memory_limit', '512M');

            try {
                $test = WritingTest::find($testId);

                if (! $test) {
                    Log::warning('Background AI: test not found', ['id' => $testId]);
                    return;
                }

                if ($test->ai_status === 'ok' && ! empty($test->part_one_feedback)) {
                    return;
                }

                $controller = app(\App\Http\Controllers\WritingTestController::class);

                $evaluation = $controller->evaluateAndFlatten(
                    $moduleId,
                    $dayId,
                    $batchIds,
                    $part1,
                    $part2
                );

                // DB connection refresh — long-running process-এ stale connection এড়াতে
                DB::reconnect();

                WritingTest::where('id', $testId)->update($evaluation);

                Log::info('Background AI: completed', [
                    'test_id' => $testId,
                    'status'  => $evaluation['ai_status'] ?? 'unknown',
                ]);
            } catch (\Throwable $e) {
                Log::error('Background AI: exception', [
                    'test_id' => $testId,
                    'error'   => $e->getMessage(),
                ]);

                try {
                    WritingTest::where('id', $testId)->update([
                        'ai_status'       => 'failed',
                        'ai_evaluated_at' => now(),
                    ]);
                } catch (\Throwable $inner) {
                    Log::error('Background AI: failed to update status', [
                        'error' => $inner->getMessage(),
                    ]);
                }
            }
        });
    }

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
            $this->taskPromptText($question, $taskNum)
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


    /* ===================== evaluation — PARALLEL ===================== */

    /**
     * দুই task একসাথে (parallel) পাঠায় — সময় প্রায় অর্ধেক।
     */
    public function evaluateAndFlatten($testId, $dayId, array $batchIds, ?string $part1, ?string $part2): array
    {
        $question = $this->resolveQuestion($testId, $dayId, $batchIds, true);

        if (! $question) {
            return ['ai_status' => 'skipped', 'ai_evaluated_at' => now()];
        }

        $prompt1 = $this->taskPromptText($question, 1);
        $prompt2 = $this->taskPromptText($question, 2);

        // দুই task একসাথে পাঠাও
        [$t1, $t2] = $this->groqEvaluateParallel($part1, $part2, $prompt1, $prompt2);

        foreach ([&$t1, &$t2] as &$ref) {
            if (is_array($ref)) {
                $ref['has_chart']     = false;
                $ref['chart_read']    = false;
                $ref['chart_check']   = $ref['chart_check']   ?? [];
                $ref['overview_ok']   = $ref['overview_ok']   ?? false;
                $ref['overview_note'] = $ref['overview_note'] ?? '';
            }
        }
        unset($ref);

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
     * দুই task-কে parallel-এ Groq-এ পাঠায়।
     * Task 1 fail হলে Task 2-এর ফলাফল রাখা হয়; শুধু fail হওয়া task-এ fallback চলে।
     */
    protected function groqEvaluateParallel(?string $essay1, ?string $essay2, string $prompt1, string $prompt2): array
    {
        $essay1 = trim((string) $essay1);
        $essay2 = trim((string) $essay2);

        $results = [null, null];   // index 0 = Task1, index 1 = Task2

        // Cache check
        $cacheKeys = [];
        foreach ([1 => $essay1, 2 => $essay2] as $num => $essay) {
            if ($essay === '' || ! $this->isGradeable($essay)) {
                continue;
            }
            $prompt = $num === 1 ? $prompt1 : $prompt2;
            $cacheKeys[$num] = 'ielts_fb:v12:' . md5(implode('|', [
                self::GROQ_MODELS[0], $num,
                self::GROQ_TOKEN_SAVER ? 'saver' : 'full',
                $prompt, $essay,
            ]));
        }

        // Cache hit থাকলে সেটা নাও
        $pending = [];   // [num => [essay, prompt]]
        foreach ($cacheKeys as $num => $key) {
            $cached = Cache::get($key);
            if (is_array($cached) && $this->isWellFormed($cached)) {
                $results[$num - 1] = $cached;
            } else {
                $pending[$num] = [
                    'essay'  => $num === 1 ? $essay1 : $essay2,
                    'prompt' => $num === 1 ? $prompt1 : $prompt2,
                ];
            }
        }

        if (empty($pending)) {
            return $results;
        }

        // Parallel HTTP call — শুধু pending task গুলো
        $model = self::GROQ_MODELS[0];
        $apiKey = $this->nextGroqKey();

        if ($apiKey === '') {
            Log::error('No Groq API key available');
            return $results;
        }

        $payloads = [];
        foreach ($pending as $num => $item) {
            $payloads[$num] = $this->buildPayload($model, $num, $item['essay'], $item['prompt']);
        }

        try {
            $responses = Http::pool(function ($pool) use ($payloads, $apiKey) {
                $requests = [];
                foreach ($payloads as $num => $payload) {
                    $requests[$num] = $pool->as("t{$num}")
                        ->withToken($apiKey)
                        ->acceptJson()
                        ->connectTimeout(self::GROQ_CONNECT_TIMEOUT)
                        ->timeout(self::GROQ_TIMEOUT)
                        ->post(self::GROQ_ENDPOINT, $payload);
                }
                return $requests;
            });
        } catch (\Throwable $e) {
            Log::warning('Groq parallel call failed', ['error' => $e->getMessage()]);
            $responses = [];
        }

        // প্রতিটি response parse করো
        foreach ($pending as $num => $item) {
            $key = "t{$num}";
            $response = $responses[$key] ?? null;

            $decoded = null;

            if ($response && ! $response->failed()) {
                $raw = trim(str_replace(['```json', '```'], '', (string) $response->json('choices.0.message.content')));
                if ($raw !== '') {
                    $maybe = json_decode($raw, true);
                    if (is_array($maybe)) {
                        $decoded = $maybe;
                    }
                }
            } else {
                Log::warning('Groq parallel response failed', [
                    'task'   => $num,
                    'model'  => $model,
                    'status' => $response ? $response->status() : 'no-response',
                ]);
            }

            $candidate = $this->normalizeResult($decoded, $item['essay']);

            if ($this->isWellFormed($candidate)) {
                $candidate['model_used'] = $model;
                $candidate['has_chart']  = false;
                $candidate['chart_read'] = false;

                $results[$num - 1] = $candidate;

                if (isset($cacheKeys[$num])) {
                    Cache::put($cacheKeys[$num], $candidate, now()->addDay());
                }
            }
        }

        // যে task গুলো fail হয়েছে, সেগুলো fallback model দিয়ে sequential retry
        foreach ([1, 2] as $num) {
            if ($results[$num - 1] !== null) {
                continue;
            }

            $essay  = $num === 1 ? $essay1 : $essay2;
            $prompt = $num === 1 ? $prompt1 : $prompt2;

            if ($essay === '' || ! $this->isGradeable($essay)) {
                continue;
            }

            // Fallback chain (২য় model)
            foreach (array_slice(self::GROQ_MODELS, 1) as $fallbackModel) {
                $attempt = $this->groqAttempt($fallbackModel, $num, $essay, $prompt);

                if ($this->isWellFormed($attempt)) {
                    $attempt['model_used'] = $fallbackModel;
                    $attempt['has_chart']  = false;
                    $attempt['chart_read'] = false;
                    $results[$num - 1] = $attempt;
                    break;
                }
            }
        }

        return $results;
    }

    protected function buildPayload(string $model, int $taskNum, string $essay, string $prompt): array
    {
        $userText  = "IELTS Writing Task {$taskNum}.\nTask prompt:\n{$prompt}";
        $userText .= "\n\nStudent Essay:\n{$essay}";

        $payload = [
            'model'                 => $model,
            'max_completion_tokens' => self::GROQ_MAX_TOKENS,
            'temperature'           => self::GROQ_TEMPERATURE,
            'response_format'       => ['type' => 'json_object'],
            'messages'              => [
                ['role' => 'system', 'content' => $this->groqSystemPrompt($taskNum)],
                ['role' => 'user',   'content' => $userText],
            ],
        ];

        if (str_contains($model, 'gpt-oss')) {
            $payload['reasoning_effort'] = 'low';
        }
        if (str_contains($model, 'qwen')) {
            $payload['reasoning_effort'] = 'none';
        }

        return $payload;
    }

    protected function groqEvaluate(int $taskNum, ?string $essay, string $taskPrompt = ''): ?array
    {
        $essay = trim((string) $essay);

        if ($essay === '' || ! $this->isGradeable($essay)) {
            return null;
        }

        foreach (self::GROQ_MODELS as $model) {
            $result = $this->groqAttempt($model, $taskNum, $essay, $taskPrompt);

            if ($this->isWellFormed($result)) {
                $result['has_chart']     = false;
                $result['chart_read']    = false;
                $result['chart_check']   = $result['chart_check']   ?? [];
                $result['overview_ok']   = $result['overview_ok']   ?? false;
                $result['overview_note'] = $result['overview_note'] ?? '';
                $result['model_used']    = $model;

                return $result;
            }
        }

        return null;
    }

    protected function groqAttempt(string $model, int $taskNum, string $essay, string $taskPrompt): ?array
    {
        $cacheKey = 'ielts_fb:v12:' . md5(implode('|', [
            $model, $taskNum,
            self::GROQ_TOKEN_SAVER ? 'saver' : 'full',
            $taskPrompt, $essay,
        ]));

        $cached = Cache::get($cacheKey);

        if (is_array($cached) && $this->isWellFormed($cached)) {
            return $cached;
        }

        for ($attempt = 1; $attempt <= self::GROQ_MAX_ATTEMPTS; $attempt++) {
            [$raw, $retryAfter] = $this->groqRequest($model, $taskNum, $essay, $taskPrompt);

            if ($retryAfter !== null) {
                $wait = min(max($retryAfter, 1), self::GROQ_MAX_BACKOFF);
                Log::warning('Groq 429 — waiting before retry', [
                    'model' => $model, 'task' => $taskNum,
                    'attempt' => $attempt, 'wait_s' => $wait,
                ]);
                sleep($wait);
                continue;
            }

            $candidate = $this->normalizeResult($raw, $essay);

            if ($this->isWellFormed($candidate)) {
                Cache::put($cacheKey, $candidate, now()->addDay());
                return $candidate;
            }

            if ($attempt < self::GROQ_MAX_ATTEMPTS) {
                sleep(1);
            }
        }

        return null;
    }

    protected function isWellFormed(?array $result): bool
    {
        if (! is_array($result)) return false;

        foreach (['ta', 'cc', 'lr', 'gra'] as $key) {
            if (! isset($result[$key]['score']) || ! is_numeric($result[$key]['score'])) {
                return false;
            }
        }

        return isset($result['annotations']) && is_array($result['annotations']);
    }

    protected function groqRequest(string $model, int $taskNum, string $essay, string $taskPrompt): array
    {
        $apiKey = $this->nextGroqKey();

        if ($apiKey === '') {
            Log::error('No Groq API key available');
            return [null, null];
        }

        $payload = $this->buildPayload($model, $taskNum, $essay, $taskPrompt);

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(self::GROQ_CONNECT_TIMEOUT)
                ->timeout(self::GROQ_TIMEOUT)
                ->post(self::GROQ_ENDPOINT, $payload);
        } catch (\Throwable $e) {
            Log::warning('Groq HTTP call failed', [
                'model' => $model, 'task' => $taskNum, 'error' => $e->getMessage(),
            ]);
            return [null, null];
        }

        if ($response->status() === 429) {
            $retryAfter = (int) ($response->header('retry-after') ?: 5);
            return [null, max($retryAfter, 1)];
        }

        if ($response->failed()) {
            Log::warning('Groq API error', [
                'model' => $model, 'task' => $taskNum,
                'status' => $response->status(),
                'body' => $response->json('error.message') ?? substr($response->body(), 0, 300),
            ]);
            return [null, null];
        }

        $raw = trim(str_replace(['```json', '```'], '', (string) $response->json('choices.0.message.content')));

        if ($raw === '') {
            return [null, null];
        }

        $decoded = json_decode($raw, true);

        if (! is_array($decoded)) {
            return [null, null];
        }

        return [$decoded, null];
    }


    /* ===================== API key rotation ===================== */

    protected function nextGroqKey(): string
    {
        $keys = $this->groqKeys();

        if (empty($keys)) return '';
        if (count($keys) === 1) return $keys[0];

        $index = (int) Cache::get('groq_key_index', 0);
        $key   = $keys[$index % count($keys)];

        Cache::put('groq_key_index', ($index + 1) % count($keys), now()->addDay());

        return $key;
    }

    protected function groqKeys(): array
    {
        $raw = env('GROQ_API_KEYS');

        if (is_string($raw) && trim($raw) !== '') {
            $parts = array_map('trim', explode(',', $raw));
            $parts = array_values(array_filter($parts, fn($k) => $k !== ''));
            if (! empty($parts)) return $parts;
        }

        $single = env('GROQ_API_KEY') ?: self::GROQ_API_KEY;

        return $single ? [$single] : [];
    }


    /* ===================== annotation handling ===================== */

    protected function normalizeResult(?array $result, string $essay): ?array
    {
        if (! is_array($result)) return null;

        unset($result['invalid'], $result['reason']);

        $clean = [];
        $seen  = [];

        foreach ((array) ($result['annotations'] ?? []) as $item) {
            if (! is_array($item)) continue;

            $text = trim((string) ($item['text'] ?? ''));
            $code = $this->normalizeCode((string) ($item['code'] ?? ''));

            if ($text === '' || $code === null) continue;

            $fingerprint = mb_strtolower($text) . '|' . $code;
            if (isset($seen[$fingerprint])) continue;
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
                'matched'    => $this->essayContains($essay, $text),
            ];
        }

        $result['annotations']  = $clean;
        $result['error_counts'] = $this->countErrors($clean);

        $relevance = strtolower(trim((string) ($result['relevance'] ?? 'on_topic')));
        $result['relevance'] = in_array($relevance, ['on_topic', 'partly_off_topic', 'off_topic', 'not_assessable'], true)
            ? $relevance : 'on_topic';

        $result['relevance_note'] = trim((string) ($result['relevance_note'] ?? ''));

        $checks = [];
        foreach ((array) ($result['chart_check'] ?? []) as $c) {
            if (! is_array($c) || trim((string) ($c['claim'] ?? '')) === '') continue;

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

        $result['lr']['misspellings'] = array_values(array_map(
            fn($a) => ['wrong' => $a['text'], 'correct' => $a['correction']],
            array_filter($clean, fn($a) => in_array($a['code'], ['SP', 'WW', 'W.F.'], true))
        ));

        $result['gra']['grammatical_errors'] = array_values(array_map(
            fn($a) => ['error' => $a['text'], 'fix' => $a['correction'], 'rule_violated' => $a['meaning']],
            array_filter($clean, fn($a) => $a['category'] === 'gra')
        ));

        $criteria = [];
        foreach (['ta', 'cc', 'lr', 'gra'] as $key) {
            $score = $result[$key]['score'] ?? null;
            if (is_numeric($score) && $score >= 1 && $score <= 9) $criteria[] = (float) $score;
        }

        $result['overall'] = count($criteria) === 4
            ? $this->roundBand(array_sum($criteria) / 4)
            : null;

        return $result;
    }

    protected function normalizeCode(string $code): ?string
    {
        $raw = strtoupper(trim($code));
        if ($raw === '') return null;
        if (isset(self::CODE_CATEGORY[$raw])) return $raw;

        $compact = str_replace([' ', '.'], '', $raw);

        $aliases = [
            'TA' => 'TA', 'TR' => 'TR', '?M' => '?M', 'M?' => '?M',
            'CC' => 'CC', '//' => '//', 'NP' => '//',
            'LR' => 'LR', 'WW' => 'WW', 'WF' => 'W.F.', '++' => '++',
            'GRA' => 'GRA', 'GA' => 'GA', 'SS' => 'SS',
            'S/P' => 'S/P', 'SP/' => 'S/P',
            'WO' => 'W.O', 'W/O' => 'W.O', 'T' => 'T', '^' => '^',
            'SP' => 'SP', 'P' => 'P', '[]' => '[]',
        ];

        return $aliases[$compact] ?? null;
    }

    protected function countErrors(array $annotations): array
    {
        $counts = ['gra' => 0, 'basic' => 0, 'ta_tr' => 0, 'cc' => 0, 'lr' => 0, 'good' => 0];
        foreach ($annotations as $a) {
            $key = $a['category'] ?? null;
            if ($key && isset($counts[$key])) $counts[$key]++;
        }
        return $counts;
    }

    protected function buildErrorSummary(?array $t1, ?array $t2): array
    {
        $totals = ['gra' => 0, 'basic' => 0, 'ta_tr' => 0, 'cc' => 0, 'lr' => 0, 'good' => 0];

        foreach ([$t1, $t2] as $feedback) {
            if (! is_array($feedback)) continue;

            $counts = $feedback['error_counts'] ?? $this->countErrors((array) ($feedback['annotations'] ?? []));

            foreach ($totals as $key => $value) {
                $totals[$key] = $value + (int) ($counts[$key] ?? 0);
            }
        }

        $summary = [];
        foreach (self::CATEGORIES as $key => $meta) {
            if ($key === 'good') continue;
            $summary[] = [
                'key' => $key, 'label' => $meta['label'],
                'color' => $meta['color'], 'count' => $totals[$key],
            ];
        }

        usort($summary, fn($a, $b) => $b['count'] <=> $a['count']);

        return [
            'categories'  => $summary,
            'good_points' => $totals['good'],
            'total'       => array_sum(array_column($summary, 'count')),
        ];
    }

    protected function readErrorSummary($test): array
    {
        if (! $test) return $this->buildErrorSummary(null, null);

        return $this->buildErrorSummary(
            $this->asArray($test->part_one_feedback ?? null),
            $this->asArray($test->part_two_feedback ?? null)
        );
    }

    protected function asArray($value): ?array
    {
        if (is_array($value)) return $value;

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : null;
        }

        return null;
    }

    protected function essayContains(string $essay, string $needle): bool
    {
        if ($needle === '') return false;
        return mb_stripos($essay, $needle) !== false;
    }


    /* ===================== helpers ===================== */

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

            if ($question) return $question;

            return $allowFallback ? $base()->first() : null;
        }

        return $allowFallback ? $base()->first() : null;
    }

    protected function isGradeable(string $essay): bool
    {
        if ($essay === '') return false;

        $words = preg_split('/\s+/u', $essay, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        return count($words) >= self::GROQ_MIN_WORDS;
    }

    protected function band(?array $feedback, string $key): ?float
    {
        if (! $feedback) return null;

        $value = $key === 'overall'
            ? ($feedback['overall'] ?? null)
            : ($feedback[$key]['score'] ?? null);

        if (! is_numeric($value)) return null;

        $value = (float) $value;

        return ($value >= 0 && $value <= 9) ? $value : null;
    }

    protected function overallBand(?float $t1, ?float $t2): ?float
    {
        if ($t1 === null && $t2 === null) return null;
        if ($t1 === null) return $this->roundBand((float) $t2);
        if ($t2 === null) return $this->roundBand((float) $t1);

        return $this->roundBand(($t1 + 2 * $t2) / 3);
    }

    protected function roundBand(float $average): float
    {
        return round($average * 2) / 2;
    }

    protected function aiStatus(?array $t1, ?array $t2, ?string $part1, ?string $part2): string
    {
        $graded = (int) (bool) $t1 + (int) (bool) $t2;

        if ($graded === 2) return 'ok';
        if ($graded === 1) return 'partial';

        $attempted = trim((string) $part1) !== '' || trim((string) $part2) !== '';

        return $attempted ? 'failed' : 'skipped';
    }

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

    protected function groqSystemPrompt(int $taskNum = 2): string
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
TA Task 1: deduct 0.5-1.0 for a missing overview, misreported data, or missing key comparisons. Single-year static percentages described as "increased", "decreased" or "dropped" is a task error (code TA), not a grammar error. TA Task 2: deduct 0.5-1.0 for an ambiguous or inconsistent position, or arguments listed without extension or examples. Under-length answers lose TA/TR marks.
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

        $head = <<<'TXT'

{
  "relevance": "on_topic",
  "relevance_note": "One plain sentence: how far the answer addresses the question, and what was not answered.",
  "ta": { "score": 0.0, "feedback": "Critical assessment of task fulfilment; if the answer is off-topic or under length, say so directly here.",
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

        $tail = <<<'TXT'

  "improve": [ "specific actionable tip 1 tied to their actual mistakes", "specific actionable tip 2", "specific actionable tip 3" ],
  "summary": "One direct, realistic sentence defining the candidate's operational tier."
}
TXT;

        return $rules . "\n" . $head . $tail;
    }

    public function writing_result_print(Request $request)
    {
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

        $batch_id   = $this->batchIds(User::where('id', $student_id)->value('batch'));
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

        $batch_id   = $this->batchIds(User::where('id', $student_id)->value('batch'));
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