<?php

namespace App\Http\Controllers;

use App\Models\DayWiseAssignModule;
use App\Models\DayWiseModule;
use App\Models\Result;
use App\Models\User;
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
    protected const GROQ_VISION_MODEL = 'qwen/qwen3.6-27b';     // only Groq model taking images
    protected const GROQ_TEMPERATURE  = 0.1;
    protected const GROQ_TOKEN_SAVER  = true;                   // false = include the Band 9 rewrite
    protected const GROQ_MIN_WORDS    = 40;                     // below this, skip the API call

    /** Max attempts per task before giving up. A malformed short response
     *  (the {"invalid":false} shortcut with no scores) or a failed call both
     *  count as a miss and trigger a retry. */
    protected const GROQ_MAX_ATTEMPTS = 3;

    /** Both tasks must be evaluated before submission is considered complete. */
    protected const EVALUATE_TASK1 = true;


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

    public function writing_test_result(Request $request)
    {
        $writing_test_list = WritingTest::where('writing_tests.day_id', $request->day_id)
            ->where('writing_tests.test_id', $request->test_id)
            ->where('writing_tests.student_id', $request->student_id)
            ->join('writting_modules', 'writting_modules.id', '=', 'writing_tests.test_id')
            ->join('writting_module_types', 'writting_module_types.id', '=', 'writing_tests.test_type_id')
            ->select('writing_tests.*', 'writting_modules.name as module_name', 'writting_module_types.name as module_type_name')
            ->first();

        $writing_question_list = WrittingQuestion::where('day_id', $request->day_id)
            ->where('writing_module_id', $request->test_id)
            ->first();

        return view('WritingTestResult.writing_test_result', [
            'writing_test_list'     => $writing_test_list,
            'student_id'            => $request->student_id,
            'writing_question_list' => $writing_question_list,
        ]);
    }

    /** Teacher's manual feedback — writes the legacy `feedback` column only. */
    public function writing_test_feedback(Request $request)
    {
        WritingTest::where('student_id', $request->student_id)
            ->where('day_id', $request->day_id)
            ->where('test_id', $request->writing_id)
            ->update(
                [
                    'feedback' => $request->feedback,
                    'teacher_id' => auth()->user()->id,
                    'teachers_overall_brand' => $request->overall_band,
                    'feedback_date' => Carbon::now()
                ]
            );

        return redirect()->back()->with('success', 'Feedback submitted successfully!');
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

        /* ---- 2. Evaluate BOTH tasks. This blocks until both are graded (or
                  all retries exhausted) — the student's loading overlay stays
                  up the whole time. Submission is only considered successful
                  once both feedbacks are in. ---- */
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

            if ($evaluation['ai_status'] !== 'ok') {
                // Essay text is already safely saved above — nothing is lost.
                // Only the AI grading did not complete for both parts, so we
                // tell the student to submit again rather than silently
                // marking this as a finished, fully-graded attempt.
                return redirect()
                    ->back()
                    ->with('error', 'Your writing is not relevant to the given topic. Please rewrite your answer focusing on the question. Also, the system could not evaluate both parts of your test. Your answers are saved—please click ‘Finish Test');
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
     * Route: POST WritingTest.ai_feedback
     *
     * Task 1 stays blocked here too, so the button and the auto-submit path
     * behave the same way while EVALUATE_TASK1 is off.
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
            $this->batchIds(Auth::user()->batch ?? null)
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
                'error' => 'AI feedback is temporarily unavailable, or your answer is under ' . self::GROQ_MIN_WORDS . ' words. Please try again shortly.',
            ], 503);
        }

        return response()->json(['ok' => true, 'data' => $result]);
    }


    /* ===================== evaluation ===================== */

    /**
     * Evaluates both tasks and returns a flat column => value array ready for
     * $test->update(). Both must succeed (or be genuinely invalid) for
     * ai_status to come back 'ok' — the caller treats anything else as an
     * incomplete submission and asks the student to retry.
     */
    protected function evaluateAndFlatten($testId, $dayId, array $batchIds, ?string $part1, ?string $part2): array
    {
        // The essay prompt and the graph image live on WrittingQuestion,
        // NOT on WrittingModule — the module row only carries name/type.
        $question = $this->resolveQuestion($testId, $dayId, $batchIds);

        if (! $question) {
            return ['ai_status' => 'skipped', 'ai_evaluated_at' => now()];
        }

        $t1 = self::EVALUATE_TASK1
            ? $this->groqEvaluate(1, $part1, $this->taskPromptText($question, 1), $this->taskImagePath($question, 1))
            : null;

        $t2 = $this->groqEvaluate(2, $part2, $this->taskPromptText($question, 2), $this->taskImagePath($question, 2));

        // A model can return {"invalid": true, "reason": "..."} — worth storing
        // as feedback, but it carries no band scores.
        $t1Scored = $t1 && empty($t1['invalid']) ? $t1 : null;
        $t2Scored = $t2 && empty($t2['invalid']) ? $t2 : null;

        $band1 = $this->band($t1Scored, 'overall');
        $band2 = $this->band($t2Scored, 'overall');

        return [
            'part_one_feedback' => $t1,
            'part_two_feedback' => $t2,

            'part_one_band'     => $band1,
            'part_two_band'     => $band2,
            'overall_band'      => $this->overallBand($band1, $band2),

            'part_one_ta'       => $this->band($t1Scored, 'ta'),
            'part_one_cc'       => $this->band($t1Scored, 'cc'),
            'part_one_lr'       => $this->band($t1Scored, 'lr'),
            'part_one_gra'      => $this->band($t1Scored, 'gra'),

            'part_two_ta'       => $this->band($t2Scored, 'ta'),
            'part_two_cc'       => $this->band($t2Scored, 'cc'),
            'part_two_lr'       => $this->band($t2Scored, 'lr'),
            'part_two_gra'      => $this->band($t2Scored, 'gra'),

            'ai_status'         => $this->aiStatus($t1, $t2, $part1, $part2),
            'ai_evaluated_at'   => now(),
        ];
    }

    /**
     * One Groq call for one task. Returns the decoded feedback array, or null
     * when skipped (too short / no key) or when the API failed.
     * Cached 24h on the essay text so the button + submit share one call.
     */
    protected function groqEvaluate(int $taskNum, ?string $essay, string $taskPrompt = '', ?string $imagePath = null): ?array
    {
        $apiKey = $this->groqKey();
        $essay  = trim((string) $essay);

        if ($apiKey === '' || ! $this->isGradeable($essay)) {
            return null;
        }

        $image = $this->encodeImage($imagePath);
        $model = $image ? self::GROQ_VISION_MODEL : self::GROQ_TEXT_MODEL;

        $cacheKey = 'ielts_fb:' . md5(implode('|', [
            $model,
            $taskNum,
            self::GROQ_TOKEN_SAVER ? 'saver' : 'full',
            $taskPrompt,
            $essay,
            $image ? md5($image) : 'noimg',
        ]));

        $cached = Cache::get($cacheKey);

        // Only trust a cached result if it's a properly-scored (or genuinely
        // invalid) response — never reuse a cached malformed shortcut.
        if (is_array($cached) && $this->isWellFormed($cached)) {
            return $cached;
        }

        $result = null;

        for ($attempt = 1; $attempt <= self::GROQ_MAX_ATTEMPTS; $attempt++) {
            $result = $this->groqRequest($apiKey, $model, $taskNum, $essay, $taskPrompt, $image);

            if ($this->isWellFormed($result)) {
                break;
            }

            Log::warning('Groq attempt did not return a well-formed result, retrying', [
                'task'    => $taskNum,
                'attempt' => $attempt,
                'result'  => $result,
            ]);

            $result = null;

            if ($attempt < self::GROQ_MAX_ATTEMPTS) {
                usleep(500000); // brief pause before retrying
            }
        }

        // Only cache a well-formed result — a failed or malformed call should
        // be retried next time, not remembered.
        if (is_array($result)) {
            Cache::put($cacheKey, $result, now()->addDay());
        }

        return $result;
    }

    /**
     * A well-formed Groq result is either a genuine {"invalid": true, "reason": ...}
     * verdict, or a fully scored object containing "overall" and all four
     * criteria. Anything else — including the malformed {"invalid": false}
     * shortcut some models return instead of scoring — is rejected so it
     * gets retried instead of silently stored.
     */
    protected function isWellFormed(?array $result): bool
    {
        if (! is_array($result)) {
            return false;
        }

        if (! empty($result['invalid'])) {
            return isset($result['reason']);
        }

        foreach (['overall', 'ta', 'cc', 'lr', 'gra'] as $key) {
            if (! isset($result[$key])) {
                return false;
            }
        }

        return true;
    }

    protected function groqRequest(string $apiKey, string $model, int $taskNum, string $essay, string $taskPrompt, ?string $image): ?array
    {
        $userText = "IELTS Writing Task {$taskNum}.\nTask prompt:\n{$taskPrompt}\n\nStudent Essay:\n{$essay}";

        if ($image) {
            $userText .= "\n\nA chart/graph/table image is attached. Cross-check the essay's data claims against it.";
            $userContent = [
                ['type' => 'text',      'text' => $userText],
                ['type' => 'image_url', 'image_url' => ['url' => $image]],
            ];
        } else {
            $userContent = $userText;
        }

        $payload = [
            'model'                 => $model,
            'max_completion_tokens' => self::GROQ_TOKEN_SAVER ? 2400 : 3500,
            'temperature'           => self::GROQ_TEMPERATURE,
            'response_format'       => ['type' => 'json_object'],
            'messages'              => [
                ['role' => 'system', 'content' => $this->groqSystemPrompt()],
                ['role' => 'user',   'content' => $userContent],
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


    /* ===================== helpers ===================== */

    protected function groqKey(): string
    {
        // env() returns null once config is cached, so the constant is the
        // guaranteed fallback.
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
     * Finds the question the student actually saw. Batch-filtered first; falls
     * back to the unfiltered row so grading never silently skips.
     */
    /**
     * Finds the question for a given module + day, restricted to the user's batch.
     *
     * $allowFallback = true drops the batch filter when nothing matches. Used
     * only for grading an already-submitted script, so a batch change after
     * submission does not leave the student without feedback. Display never
     * uses it — an unmatched batch must show nothing.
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

        // No batch at all → nothing, unless grading explicitly allows it.
        return $allowFallback ? $base()->first() : null;
    }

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

        // Groq rejects base64 payloads over roughly 4MB.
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

    /**
     * Pulls one score out of a feedback payload.
     * $key is 'overall' (top level) or a criterion key: ta / cc / lr / gra.
     */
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
     * While Task 1 evaluation is disabled, $t1 is always null here, so
     * overall_band simply equals Task 2's band. Re-enabling EVALUATE_TASK1
     * restores the full weighted formula automatically.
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

    /** ok = both graded, partial = one graded, skipped = nothing to grade. */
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
     * Compressed grading prompt (~600 tokens instead of ~1400). This is re-sent
     * on every request, so its size directly controls free-tier daily volume.
     */
    protected function groqSystemPrompt(): string
    {
        $rules = <<<'TXT'
You are a strict certified IELTS Writing Examiner (British Council / IDP, 15+ years). Assess uncompromisingly, from evidence in the text. Never inflate scores. No superficial praise.

VALIDITY CHECK FIRST. Mark INVALID if: gibberish or random keystrokes; not written in English; a verbatim copy of the prompt; or under 40 words. If invalid, return ONLY: {"invalid": true, "reason": "..."}

If the essay is VALID, you must NEVER return a short object like {"invalid": false, ...}. Do not output the word "invalid" at all when the essay is valid. Instead go straight to producing the FULL scored JSON object shown below, with all four criteria (ta, cc, lr, gra) fully scored and every field filled in. A valid essay always gets the complete object — never a short confirmation message.

BAND CALIBRATION
9.0 flawless control, fully extended ideas, natural cohesion.
8.0-8.5 sophisticated accurate vocabulary, complex structures, occasional un-systematic slips.
7.0-7.5 frequent error-free complex sentences, clear paragraphing, some collocation or transition flaws.
6.0-6.5 mix of simple and complex forms, clear overall, noticeable errors, basic or repetitive vocabulary.
5.5 and below frequent breakdowns, unclear structure, severe vocabulary limits, major omissions.
Score all four criteria independently. Identical scores across all four must be justified by the text.

AUDIT RULES
TA Task 1: if a chart/graph/table image is attached, check every data claim against the image. Deduct 0.5-1.0 for a missing overview, misreported or fabricated data, or missing key comparisons. TA Task 2: deduct 0.5-1.0 for an ambiguous or inconsistent position, or arguments listed without extension or examples.
CC: cap at 6.5 if linking is formulaic (Firstly / Secondly / Furthermore / In conclusion) or paragraph boundaries are illogical.
LR: isolate spelling typos, awkward word choices, wrong collocations. Band 8.0+ needs vocabulary that is both sophisticated AND natural.
GRA: judge error-free sentence density. Frequent article, preposition, tense or punctuation errors force GRA below 7.0.

SCORING: overall = (TA+CC+LR+GRA)/4, then round: .25 up to .5; .75 up to the next whole band; otherwise nearest .0 or .5.

OUTPUT: Return ONE valid JSON object and nothing else. No markdown fences, no reasoning, no extra text. If the essay is valid, this means the FULL object with overall/ta/cc/lr/gra/overall_review/improve/summary — never the short {"invalid": false} form.
TXT;

        $head = <<<'TXT'

{
  "overall": 0.0,
  "ta": { "score": 0.0, "feedback": "Critical assessment of task fulfilment citing precise data or arguments; if an image was attached, state explicitly whether the essay's data claims match it.",
    "key_points": [ { "sentence": "exact sentence from the student's text", "status": "valid", "comment": "how it advances or fails the task, cross-checked against the image if provided" } ] },
  "cc": { "score": 0.0, "feedback": "Critique of progression, pacing and paragraphing.",
    "linking_issues": "quote the repetitive or mechanical cohesive devices, or exactly: 'No significant linking issues found.'" },
  "lr": { "score": 0.0, "feedback": "Vocabulary range, precision, register, natural expression.",
    "misspellings": [ { "wrong": "typo or wrong word-form", "correct": "corrected spelling or collocation" } ] },
  "gra": { "score": 0.0, "feedback": "Structural variation and error-free sentence density.",
    "grammatical_errors": [ { "error": "exact flawed phrase from the text", "fix": "corrected version", "rule_violated": "category, e.g. Subject-Verb Agreement" } ] },
  "overall_review": "Examiner's review, 5-8 sentences, quoting strings from the essay; name systemic weaknesses and strengths.",
TXT;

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
}