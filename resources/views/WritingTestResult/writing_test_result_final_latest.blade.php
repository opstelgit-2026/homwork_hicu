@extends('master.master')
@section('title')
    {{ __('Result: Writing') }}
@endsection

<style>
    * {
        box-sizing: border-box;
    }

    .wr-page {
        padding: 8px 4px 24px;
        font-family: var(--font-sans, 'DM Sans', Arial, sans-serif);
    }

    /* ── Actions ── */
    .wr-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 12px;
    }

    .wr-btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        color: #4a5bd4;
        border: 1px solid #d7dcfb;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .wr-btn-ghost:hover {
        background: #eef1ff;
    }

    /* ── Header ── */
    .wr-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        background: #dbeafe;
        color: #1d4ed8;
        padding: 3px 10px;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .wr-title {
        font-size: 30px;
        font-weight: 500;
        color: #1a1a2e;
        margin: 0 0 10px;
    }

    .wr-meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
    }

    .wr-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
    }

    .wr-meta-item strong {
        color: #1a1a2e;
        font-weight: 600;
    }

    .wr-meta-dot {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #d1d5db;
        display: inline-block;
    }

    /* ── Card ── */
    .wr-card {
        background: #fff;
        border: 1px solid #e9e9f2;
        border-radius: 14px;
        padding: 22px 24px;
        margin-bottom: 20px;
    }

    .wr-card-head {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 15px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 20px;
    }

    .wr-card-head svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke-width: 1.7;
    }

    /* ── Score boxes ── */
    .wr-score-row {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .wr-score {
        min-width: 150px;
    }

    .wr-score-label {
        font-size: 12.5px;
        color: #6b7280;
        margin-bottom: 7px;
    }

    .wr-score-box {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 11px 18px;
        text-align: center;
        font-size: 17px;
        font-weight: 600;
        color: #4a5bd4;
    }

    .wr-score-box.overall {
        background: #eef1ff;
        border-color: #d7dcfb;
    }

    .wr-score-box.blank {
        color: #9ca3af;
    }

    /* ── Notices ── */
    .wr-note {
        font-size: 12.5px;
        line-height: 1.7;
        color: #b45309;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 8px;
        padding: 11px 14px;
        margin-bottom: 14px;
    }

    .wr-note:last-of-type {
        margin-bottom: 20px;
    }

    .wr-note.danger {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .wr-note b {
        font-weight: 700;
    }

    /* ── Feedback boxes ── */
    .wr-fb-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    @media (max-width: 767px) {
        .wr-fb-grid {
            grid-template-columns: 1fr;
        }
    }

    .wr-fb-label {
        font-size: 12.5px;
        color: #6b7280;
        margin-bottom: 7px;
    }

    .wr-fb-box {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px 16px;
        font-size: 13.5px;
        line-height: 1.75;
        color: #374151;
        min-height: 90px;
        white-space: pre-wrap;
    }

    .wr-fb-box.empty {
        color: #9ca3af;
        font-style: italic;
    }

    /* ── Error summary badges ── */
    .wr-err-badge {
        display: inline-block;
        padding: 7px 16px;
        border-radius: 20px;
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        margin: 0 9px 9px 0;
        white-space: nowrap;
    }

    /* ── Task card ── */
    .wr-task-card {
        background: #fff;
        border: 1px solid #e9e9f2;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .wr-task-grid {
        display: grid;
        grid-template-columns: 110px 1fr 1fr;
    }

    @media (max-width: 991px) {
        .wr-task-grid {
            grid-template-columns: 1fr;
        }

        .wr-task-q {
            border-right: none !important;
            border-bottom: 1px solid #eceaf3;
        }

        .wr-task-tag {
            padding-bottom: 0 !important;
        }
    }

    .wr-task-tag {
        padding: 24px 0 24px 24px;
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
    }

    .wr-task-q {
        padding: 24px 26px;
        border-right: 1px solid #eceaf3;
    }

    .wr-task-a {
        padding: 24px 26px;
    }

    /* ── Question content ── */
    .wr-q-title {
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.65;
        color: #111827;
        margin-bottom: 14px;
    }

    .wr-q-text {
        font-size: 14px;
        color: #374151;
        line-height: 1.7;
    }

    .wr-q-text p {
        margin: 0 0 10px;
    }

    .wr-q-req {
        font-size: 14px;
        color: #374151;
        margin-top: 4px;
    }

    .wr-q-req b {
        color: #111827;
    }

    .wr-img-wrap {
        margin-top: 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .wr-img-wrap img {
        display: block;
        width: 100%;
    }

    /* ── Answer + highlights ── */
    .wr-answer {
        font-size: 15px;
        color: #111827;
        line-height: 2.2;
    }

    .wr-answer mark.ann {
        cursor: help;
        padding: 2px 4px;
        border-radius: 3px;
        color: #fff;
    }

    .wr-total {
        margin-top: 20px;
        padding-top: 14px;
        border-top: 1px solid #eceaf3;
        font-size: 14px;
        font-weight: 700;
        color: #111827;
    }

    /* ── Why each mark was given ── */
    .wr-why {
        margin-top: 18px;
    }

    .wr-why-head {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .wr-why-item {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        padding: 8px 0;
        border-bottom: 1px solid #f3f4f6;
        font-size: 13px;
        line-height: 1.6;
    }

    .wr-why-item:last-child {
        border-bottom: none;
    }

    .wr-why-dot {
        flex-shrink: 0;
        width: 11px;
        height: 11px;
        border-radius: 3px;
        margin-top: 5px;
    }

    .wr-why-body {
        flex: 1;
    }

    .wr-why-text {
        font-weight: 600;
        color: #111827;
    }

    .wr-why-fix {
        color: #047857;
        font-weight: 600;
    }

    .wr-why-reason {
        color: #4b5563;
    }

    .wr-why-code {
        color: #9ca3af;
        font-size: 11.5px;
    }

    .wr-why-missing {
        display: inline-block;
        font-size: 10.5px;
        color: #9ca3af;
        border: 1px dashed #e5e7eb;
        border-radius: 4px;
        padding: 0 5px;
        margin-left: 5px;
    }

    /* ── Chart audit (Task 1) ── */
    .wr-chk {
        margin-top: 18px;
    }

    .wr-chk-row {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        padding: 9px 0;
        border-bottom: 1px solid #f3f4f6;
        font-size: 13px;
        line-height: 1.65;
    }

    .wr-chk-row:last-child {
        border-bottom: none;
    }

    .wr-chk-tag {
        flex-shrink: 0;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        padding: 2px 7px;
        border-radius: 4px;
        margin-top: 2px;
    }

    .wr-chk-tag.matches {
        background: #d1fae5;
        color: #065f46;
    }

    .wr-chk-tag.wrong {
        background: #fee2e2;
        color: #991b1b;
    }

    .wr-chk-tag.unclear {
        background: #fef3c7;
        color: #92400e;
    }

    .wr-chk-claim {
        color: #111827;
        font-weight: 600;
    }

    .wr-chk-says {
        color: #4b5563;
    }

    .wr-ovw {
        margin-top: 16px;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.7;
    }

    .wr-ovw.ok {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .wr-ovw.bad {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    /* ── Not-marked explanation inside a task ── */
    .wr-unmarked {
        font-size: 12.5px;
        line-height: 1.75;
        color: #6b7280;
        background: #f9fafb;
        border: 1px dashed #e5e7eb;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 16px;
    }

    /* ── Empty ── */
    .wr-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        gap: 10px;
    }

    .wr-empty-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .wr-empty-icon svg {
        width: 18px;
        height: 18px;
        stroke: #9ca3af;
        fill: none;
        stroke-width: 1.5;
    }

    .wr-empty-label {
        font-size: 13px;
        color: #9ca3af;
    }

    /* ── Teacher form ── */
    .wr-field {
        margin-bottom: 15px;
    }

    .wr-field label {
        display: block;
        font-size: 12.5px;
        color: #6b7280;
        margin-bottom: 6px;
    }

    .wr-field input,
    .wr-field textarea {
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13.5px;
        color: #1a1a2e;
        outline: none;
    }

    .wr-field input {
        max-width: 180px;
    }

    .wr-field input[readonly] {
        background: #f3f4f6;
        color: #4a5bd4;
        font-weight: 700;
    }

    .wr-field input:focus,
    .wr-field textarea:focus {
        border-color: #4a5bd4;
        box-shadow: 0 0 0 3px rgba(74, 91, 212, .1);
    }

    .wr-prefill {
        font-size: 11.5px;
        color: #9ca3af;
        margin-top: 5px;
        line-height: 1.5;
    }

    .wr-hint {
        font-size: 12px;
        color: #9ca3af;
        margin: -8px 0 14px;
    }

    .wr-btn {
        background: #4a5bd4;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 24px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
    }

    .wr-btn:hover {
        background: #3d4cba;
    }

    .wr-ok {
        background: #edf7f3;
        color: #1e7a50;
        border: 1px solid #9fe1cb;
        border-radius: 9px;
        padding: 12px 16px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    /* ── Print / Save as PDF: the result sheet only ── */
    @media print {
        @page {
            size: A4;
            margin: 12mm 10mm;
        }

        /* Strip the admin chrome so the sheet starts at the result itself. */
        body * {
            visibility: hidden;
        }

        .wr-page,
        .wr-page * {
            visibility: visible;
        }

        .wr-page {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0 !important;
        }

        .wr-no-print {
            display: none !important;
        }

        /* Keep the highlight colours — browsers drop backgrounds otherwise. */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .wr-card,
        .wr-task-card {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .wr-task-card {
            border-color: #ddd;
        }

        .wr-why-item,
        .wr-chk-row {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        /* Two columns stay side by side on A4. */
        .wr-task-grid {
            grid-template-columns: 90px 1fr 1fr !important;
        }

        .wr-fb-grid {
            grid-template-columns: 1fr 1fr !important;
        }

        .wr-answer {
            font-size: 13px;
            line-height: 1.95;
        }

        .wr-title {
            font-size: 24px;
        }
    }
</style>

@section('content')

    @php
        /* ---------- helpers ---------- */

        $decode = function ($v) {
            if (is_array($v)) {
                return $v;
            }
            $d = json_decode((string) $v, true);
            return is_array($d) ? $d : [];
        };

        /**
         * Highlights the script and returns the matching "why" list alongside it.
         * Marks carry colour only — no numbering — and the list below follows the
         * same reading order, so each entry is easy to find in the text.
         * The essay is escaped first, so the HTML is safe to print with {!! !!}.
         */
        $markScript = function ($essay, array $feedback) {
            $essay = (string) $essay;
            $anns = (array) ($feedback['annotations'] ?? []);

            if (trim($essay) === '') {
                return ['html' => '', 'notes' => []];
            }

            if (!count($anns)) {
                return ['html' => nl2br(e($essay)), 'notes' => []];
            }

            // Longest spans first so a phrase is never cut in half by a word mark.
            usort(
                $anns,
                fn($a, $b) => mb_strlen((string) ($b['text'] ?? '')) <=> mb_strlen((string) ($a['text'] ?? '')),
            );

            $ranges = [];

            foreach ($anns as $a) {
                if (empty($a['matched']) || empty($a['text'])) {
                    continue;
                }

                $needle = (string) $a['text'];
                $len = mb_strlen($needle);
                $offset = 0;

                while (($pos = mb_stripos($essay, $needle, $offset)) !== false) {
                    $clash = false;

                    foreach ($ranges as $r) {
                        if ($pos < $r['start'] + $r['len'] && $r['start'] < $pos + $len) {
                            $clash = true;
                            break;
                        }
                    }

                    if (!$clash) {
                        $ranges[] = ['start' => $pos, 'len' => $len, 'note' => $a];
                        break;
                    }

                    $offset = $pos + 1;
                }
            }

            usort($ranges, fn($a, $b) => $a['start'] <=> $b['start']);

            $html = '';
            $cursor = 0;
            $notes = [];

            foreach ($ranges as $r) {
                if ($r['start'] > $cursor) {
                    $html .= e(mb_substr($essay, $cursor, $r['start'] - $cursor));
                }

                $note = $r['note'];

                $tip =
                    ($note['meaning'] ?? ($note['code'] ?? '')) .
                    (!empty($note['comment']) ? ' — ' . $note['comment'] : '');

                $html .=
                    '<mark class="ann" style="background:' .
                    e($note['color'] ?? '#c58a8a') .
                    '"' .
                    ' title="' .
                    e($tip) .
                    '">' .
                    e(mb_substr($essay, $r['start'], $r['len'])) .
                    '</mark>';

                $note['in_text'] = true;
                $notes[] = $note;

                $cursor = $r['start'] + $r['len'];
            }

            // Marks the examiner gave that could not be located word-for-word in
            // the script still get listed, just without a highlight in the text.
            foreach ($anns as $a) {
                if (!empty($a['matched']) || empty($a['text'])) {
                    continue;
                }

                $a['in_text'] = false;
                $notes[] = $a;
            }

            return ['html' => nl2br($html . e(mb_substr($essay, $cursor))), 'notes' => $notes];
        };

        /* ---------- data ---------- */

        $test = $writing_test_list ?? null;
        $q = $writing_question_list ?? null;

        $t1 = $decode($test->part_one_feedback ?? null);
        $t2 = $decode($test->part_two_feedback ?? null);

        $error_summary = $error_summary ?? ['categories' => [], 'good_points' => 0, 'total' => 0];
        $categories = $categories ?? [];
        $student_id = $student_id ?? ($test->student_id ?? null);
        $day_name = $day_name ?? null;

        $student = $student_id ? DB::table('users')->where('id', $student_id)->first() : null;
        $checker = $test && $test->teacher_id ? DB::table('users')->where('id', $test->teacher_id)->first() : null;
        $student_batch = $student ? DB::table('batches')->where('id', $student->batch)->first() : null;

        // day_wise_modules rows are time slots (Morning, Afternoon…), and the
        // label column differs between installs, so fall back to the raw day_id.
        $day_label = $day_name->name ?? ($day_name->day_name ?? ($day_name->title ?? ($test->day_id ?? '—')));

        // Teacher's marking lives in the legacy `feedback` longtext as JSON, since
// the table has no per-task teacher columns. Plain text written before
// this change still shows up as the Task 1 comment.
$raw_fb = $test->feedback ?? null;
$tfb = json_decode((string) $raw_fb, true);

if (!is_array($tfb)) {
    $tfb = ['task1' => (string) $raw_fb, 'task2' => '', 't1_band' => null, 't2_band' => null];
}

$tfb['task1'] = (string) ($tfb['task1'] ?? '');
$tfb['task2'] = (string) ($tfb['task2'] ?? '');
$tfb['t1_band'] = $tfb['t1_band'] ?? null;
$tfb['t2_band'] = $tfb['t2_band'] ?? null;

// Teacher's band wins; the automatic band is the fallback.
        $t1_band = $tfb['t1_band'] ?? ($test->part_one_band ?? null);
        $t2_band = $tfb['t2_band'] ?? ($test->part_two_band ?? null);
        $ov_band = $test->teachers_overall_brand ?? ($test->overall_band ?? null);

        $m1 = $markScript($test->part_one_attempted ?? '', $t1);
        $m2 = $markScript($test->part_two_attempted ?? '', $t2);

        $t1imgs = $q ? $decode($q->task1_images) : [];
        $t2imgs = $q ? $decode($q->task2_images) : [];

        // Task 1 chart audit.
        $chart_checks = (array) ($t1['chart_check'] ?? []);
        $overview_ok = $t1['overview_ok'] ?? null;
        $overview_txt = trim((string) ($t1['overview_note'] ?? ''));
        $has_chart = $t1['has_chart'] ?? null;
        $chart_read = $t1['chart_read'] ?? null;

        // Relevance verdicts, shown as a plain sentence rather than a refusal.
        $rel_labels = [
            'partly_off_topic' => 'This answer only partly addresses the question.',
            'off_topic' => 'This answer is off-topic — it does not address the question that was set.',
            'not_assessable' => 'This answer could not be read as a real response to the question.',
        ];

        $rel1 = $t1['relevance'] ?? 'on_topic';
        $rel2 = $t2['relevance'] ?? 'on_topic';

        $status = $test->ai_status ?? null;

        $band_note = null;

        if ($ov_band === null) {
            $band_note =
                $status === 'skipped'
                    ? 'No band yet — nothing was submitted for this test.'
                    : 'No band yet — the automatic marking did not finish, so no score was produced. This is not a zero. The teacher can enter the bands below.';
        }

        /**
         * When a task carries no marks at all, say plainly why rather than leaving
         * a blank pane that reads like a zero.
         */
        $whyUnmarked = function ($essay, array $feedback, int $taskNum) use ($status) {
            if (trim((string) $essay) === '') {
                return null; // the "No answer submitted" block already covers this
            }

            if (count($feedback['annotations'] ?? [])) {
                return null; // it was marked
            }

            if (!count($feedback)) {
                return in_array($status, ['partial', 'failed'], true)
                    ? "Task {$taskNum} was not marked. The automatic marker did not return a result for this task — most often because the service timed out or was rate-limited. That is why there are no highlights and no Task {$taskNum} band; it is not a zero. The answer itself is saved in full and the teacher can mark it below."
                    : "Task {$taskNum} has not been marked yet, so there are no highlights and no Task {$taskNum} band. This is not a zero — the answer is saved in full and the teacher can mark it below.";
            }

            // A scored payload with an empty annotation list — genuinely clean.
            return "Task {$taskNum} was marked and no individual errors were found, so there are no highlights. The band scores above still apply.";
        };

        $t1_why = $whyUnmarked($test->part_one_attempted ?? '', $t1, 1);
        $t2_why = $whyUnmarked($test->part_two_attempted ?? '', $t2, 2);
    @endphp

    <div class="pc-container">
        <div class="pc-content">

            <div class="page-header wr-no-print">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                                <li class="breadcrumb-item" aria-current="page">Writing Result</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wr-page">

                @if (session('success'))
                    <div class="wr-ok wr-no-print">{{ session('success') }}</div>
                @endif

                <div class="wr-actions wr-no-print">
                    <a class="wr-btn-ghost" target="_blank"
                        href="{{ route('writing_test.writing_result_print', [
                            'day_id' => $test->day_id,
                            'student_id' => $student_id,
                            'writing_id' => $test->test_id,
                        ]) }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        Download PDF
                    </a>
                </div>
                {{-- ══════════ HEADER ══════════ --}}
                <div class="wr-badge">Writing Result</div>
                <h1 class="wr-title">{{ $student->name ?? '—' }}</h1>

                <div class="wr-meta-row">
                    @if (!empty($student->email))
                        <span class="wr-meta-item">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                <path d="M22 6l-10 7L2 6" />
                            </svg>
                            {{ $student->email }}
                        </span>
                        <span class="wr-meta-dot"></span>
                    @endif

                    <span class="wr-meta-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <strong>{{ $test ? \Carbon\Carbon::parse($test->created_at)->format('M d, Y') : '—' }}</strong>
                    </span>
                    
                    <span class="wr-meta-dot"></span>
                    <span class="wr-meta-item">Batch: <strong>{{ $student_batch ? $student_batch->name : '—' }}</strong></span>

                    <span class="wr-meta-dot"></span>
                    <span class="wr-meta-item">Day: <strong>{{ $day_label }}</strong></span>

                    {{-- <span class="wr-meta-dot"></span>
                    <span class="wr-meta-item">Module: <strong>{{ $test->module_name ?? '—' }}</strong></span> --}}

                    <span class="wr-meta-dot"></span>
                    <span class="wr-meta-item">Type: <strong>{{ $test->module_type_name ?? '—' }}</strong></span>

                    <span class="wr-meta-dot"></span>
                    <span class="wr-meta-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        Checked by: <strong>{{ $checker->name ?? 'Not yet checked' }}</strong>
                    </span>
                </div>

                {{-- ══════════ SCORE & FEEDBACK ══════════ --}}
                <div class="wr-card">
                    <div class="wr-card-head">
                        <svg viewBox="0 0 24 24" stroke="#4a5bd4">
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                        Score &amp; Feedback
                    </div>

                    <div class="wr-score-row">
                        <div class="wr-score">
                            <div class="wr-score-label">Task 1 Score</div>
                            <div class="wr-score-box {{ $t1_band === null ? 'blank' : '' }}">{{ $t1_band ?? '—' }}</div>
                        </div>
                        <div class="wr-score">
                            <div class="wr-score-label">Task 2 Score</div>
                            <div class="wr-score-box {{ $t2_band === null ? 'blank' : '' }}">{{ $t2_band ?? '—' }}</div>
                        </div>
                        <div class="wr-score">
                            <div class="wr-score-label">Overall Band</div>
                            <div class="wr-score-box overall {{ $ov_band === null ? 'blank' : '' }}">{{ $ov_band ?? '—' }}
                            </div>
                        </div>
                    </div>

                    @if ($band_note)
                        <div class="wr-note">{{ $band_note }}</div>
                    @endif

                    @foreach ([1 => $rel1, 2 => $rel2] as $tno => $rel)
                        @if (isset($rel_labels[$rel]))
                            <div class="wr-note danger">
                                <b>Task {{ $tno }}:</b> {{ $rel_labels[$rel] }}
                                {{ $tno === 1 ? $t1['relevance_note'] ?? '' : $t2['relevance_note'] ?? '' }}
                                It has still been marked in full below, and the Task Achievement score reflects this.
                            </div>
                        @endif
                    @endforeach

                    <div class="wr-fb-grid">
                        <div>
                            <div class="wr-fb-label">Task 1 — Teacher Feedback</div>
                            <div class="wr-fb-box {{ trim($tfb['task1']) === '' ? 'empty' : '' }}">
                                {{ trim($tfb['task1']) !== '' ? $tfb['task1'] : 'Not yet reviewed by the teacher.' }}</div>
                        </div>
                        <div>
                            <div class="wr-fb-label">Task 2 — Teacher Feedback</div>
                            <div class="wr-fb-box {{ trim($tfb['task2']) === '' ? 'empty' : '' }}">
                                {{ trim($tfb['task2']) !== '' ? $tfb['task2'] : 'Not yet reviewed by the teacher.' }}</div>
                        </div>
                    </div>
                </div>

                {{-- ══════════ ERROR SUMMARY ══════════ --}}
                @if (($error_summary['total'] ?? 0) > 0)
                    <div class="wr-card">
                        <div class="wr-card-head">
                            <svg viewBox="0 0 24 24" stroke="#f59e0b">
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                <line x1="12" y1="9" x2="12" y2="13" />
                                <line x1="12" y1="17" x2="12.01" y2="17" />
                            </svg>
                            Error Summary
                        </div>

                        <div>
                            @foreach ($error_summary['categories'] as $cat)
                                <span class="wr-err-badge" style="background: {{ $cat['color'] }};">
                                    {{ $cat['label'] }}: {{ $cat['count'] }}
                                </span>
                            @endforeach

                            @if (($error_summary['good_points'] ?? 0) > 0 && isset($categories['good']))
                                <span class="wr-err-badge"
                                    style="background: {{ $categories['good']['color'] }}; color:#0f3b2b;">
                                    {{ $categories['good']['label'] }}: {{ $error_summary['good_points'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- ══════════ TASK 1 ══════════ --}}
                <div class="wr-task-card">
                    <div class="wr-task-grid">

                        <div class="wr-task-tag">Task 1</div>

                        <div class="wr-task-q">
                            @if ($q)
                                <div class="wr-q-title">{!! nl2br(e($q->task1_instruction ?? '')) !!}</div>
                                @if ($q->task1_give_reasons)
                                    <div class="wr-q-text">
                                        <p>{{ $q->task1_give_reasons }}</p>
                                    </div>
                                @endif
                                <div class="wr-q-req">{!! str_replace(
                                    '150 words',
                                    '<b>150 words</b>',
                                    e($q->task1_word_req ?? 'You should write at least 150 words.'),
                                ) !!}</div>

                                @foreach ($t1imgs as $img)
                                    @if (file_exists(public_path('writing/task1/' . basename($img))))
                                        <div class="wr-img-wrap">
                                            <img src="{{ asset('/public/writing/task1/' . basename($img)) }}"
                                                alt="Task 1 image">
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="wr-q-text">
                                    <p>Question not available.</p>
                                </div>
                            @endif
                        </div>

                        <div class="wr-task-a">
                            @if (!empty($test->part_one_attempted))
                                @if ($t1_why)
                                    <div class="wr-unmarked">{{ $t1_why }}</div>
                                @endif

                                <div class="wr-answer">{!! $m1['html'] !!}</div>

                                <div class="wr-total">Total Words: {{ $test->part_one_word_count ?? 0 }}</div>

                                @if ($has_chart && $chart_read === false)
                                    <div class="wr-unmarked">
                                        The chart image could not be read, so the figures in this answer were not checked
                                        against it.
                                        The language marking below is complete; the Task Achievement score reflects
                                        structure and coverage only.
                                    </div>
                                @endif

                                {{-- @if (count($chart_checks))
                                    <div class="wr-chk">
                                        <div class="wr-why-head">Figures checked against the chart</div>
                                        @foreach ($chart_checks as $c)
                                            <div class="wr-chk-row">
                                                <span class="wr-chk-tag {{ $c['verdict'] }}">
                                                    {{ $c['verdict'] === 'matches' ? 'correct' : ($c['verdict'] === 'wrong' ? 'wrong' : 'unclear') }}
                                                </span>
                                                <div>
                                                    <span class="wr-chk-claim">{{ $c['claim'] }}</span>
                                                    @if ($c['chart'] !== '')
                                                        <br><span class="wr-chk-says">Chart shows:
                                                            {{ $c['chart'] }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif --}}

                                {{-- @if ($overview_txt !== '')
                                    <div class="wr-ovw {{ $overview_ok ? 'ok' : 'bad' }}">
                                        <strong>{{ $overview_ok ? 'Overview present' : 'Overview missing or weak' }}
                                            —</strong>
                                        {{ $overview_txt }}
                                    </div>
                                @endif --}}

                                {{-- @if (count($m1['notes']))
                                <div class="wr-why">
                                    <div class="wr-why-head">Why these were marked</div>
                                    @foreach ($m1['notes'] as $note)
                                        <div class="wr-why-item">
                                            <span class="wr-why-dot" style="background: {{ $note['color'] ?? '#c58a8a' }}"></span>
                                            <div class="wr-why-body">
                                                <span class="wr-why-text">{{ $note['text'] }}</span>
                                                @if (!empty($note['correction']))
                                                    → <span class="wr-why-fix">{{ $note['correction'] }}</span>
                                                @endif
                                                @if (empty($note['in_text']))
                                                    <span class="wr-why-missing">not found in the script</span>
                                                @endif
                                                <br>
                                                <span class="wr-why-reason">{{ $note['comment'] ?: ($note['meaning'] ?? '') }}</span>
                                                <span class="wr-why-code">· {{ $note['meaning'] ?? $note['code'] }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="wr-empty">
                                <div class="wr-empty-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                                    </svg>
                                </div>
                                <span class="wr-empty-label">No answer submitted</span>
                            </div> --}}
                            @endif
                        </div>

                    </div>
                </div>

                {{-- ══════════ TASK 2 ══════════ --}}
                <div class="wr-task-card">
                    <div class="wr-task-grid">

                        <div class="wr-task-tag">Task 2</div>

                        <div class="wr-task-q">
                            @if ($q)
                                @if ($q->task2_topic_note)
                                    <div class="wr-q-title">{!! nl2br(e($q->task2_topic_note)) !!}</div>
                                @endif
                                <div class="wr-q-title">{!! nl2br(e($q->task2_instruction ?? '')) !!}</div>
                                @if ($q->task2_give_reasons)
                                    <div class="wr-q-text">
                                        <p>{{ $q->task2_give_reasons }}</p>
                                    </div>
                                @endif
                                <div class="wr-q-req">{!! str_replace(
                                    '250 words',
                                    '<b>250 words</b>',
                                    e($q->task2_word_req ?? 'You should write at least 250 words.'),
                                ) !!}</div>

                                @foreach ($t2imgs as $img)
                                    @if (file_exists(public_path('writing/task2/' . basename($img))))
                                        <div class="wr-img-wrap">
                                            <img src="{{ asset('/public/writing/task2/' . basename($img)) }}"
                                                alt="Task 2 image">
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="wr-q-text">
                                    <p>Question not available.</p>
                                </div>
                            @endif
                        </div>

                        <div class="wr-task-a">
                            @if (!empty($test->part_two_attempted))
                                @if ($t2_why)
                                    <div class="wr-unmarked">{{ $t2_why }}</div>
                                @endif

                                <div class="wr-answer">{!! $m2['html'] !!}</div>

                                <div class="wr-total">Total Words: {{ $test->part_two_word_count ?? 0 }}</div>

                                {{-- @if (count($m2['notes']))
                                <div class="wr-why">
                                    <div class="wr-why-head">Why these were marked</div>
                                    @foreach ($m2['notes'] as $note)
                                        <div class="wr-why-item">
                                            <span class="wr-why-dot" style="background: {{ $note['color'] ?? '#c58a8a' }}"></span>
                                            <div class="wr-why-body">
                                                <span class="wr-why-text">{{ $note['text'] }}</span>
                                                @if (!empty($note['correction']))
                                                    → <span class="wr-why-fix">{{ $note['correction'] }}</span>
                                                @endif
                                                @if (empty($note['in_text']))
                                                    <span class="wr-why-missing">not found in the script</span>
                                                @endif
                                                <br>
                                                <span class="wr-why-reason">{{ $note['comment'] ?: ($note['meaning'] ?? '') }}</span>
                                                <span class="wr-why-code">· {{ $note['meaning'] ?? $note['code'] }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="wr-empty">
                                <div class="wr-empty-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                                    </svg>
                                </div>
                                <span class="wr-empty-label">No answer submitted</span>
                            </div> --}}
                            @endif
                        </div>

                    </div>
                </div>

                {{-- ══════════ TEACHER'S MARKING ══════════ --}}
                <div class="wr-card wr-no-print">
                    <div class="wr-card-head">Teacher's Marking</div>

                    <form action="{{ route('WritingTest.writing_test_feedback') }}" method="POST">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student_id }}">
                        <input type="hidden" name="day_id" value="{{ $test->day_id }}">
                        <input type="hidden" name="writing_id" value="{{ $test->test_id }}">

                        <div class="wr-fb-grid">
                            <div class="wr-field">
                                <label>Task 1 band</label>
                                <input type="number" step="0.5" min="0" max="9" id="t1_band"
                                    name="t1_band" value="{{ $tfb['t1_band'] ?? $test->part_one_band }}">
                                @if ($tfb['t1_band'] === null && $test->part_one_band !== null)
                                    <div class="wr-prefill">Pre-filled from the automatic marking — change it if you
                                        disagree.</div>
                                @endif
                            </div>
                            <div class="wr-field">
                                <label>Task 2 band</label>
                                <input type="number" step="0.5" min="0" max="9" id="t2_band"
                                    name="t2_band" value="{{ $tfb['t2_band'] ?? $test->part_two_band }}">
                                @if ($tfb['t2_band'] === null && $test->part_two_band !== null)
                                    <div class="wr-prefill">Pre-filled from the automatic marking — change it if you
                                        disagree.</div>
                                @endif
                            </div>
                        </div>

                        <div class="wr-field">
                            <label>Overall band (calculated)</label>
                            <input type="number" step="0.5" min="0" max="9" id="overall_band"
                                name="overall_band" value="{{ $test->teachers_overall_brand ?? $test->overall_band }}"
                                readonly>
                        </div>
                        <div class="wr-hint">Task 2 counts double: overall = (Task 1 + 2 × Task 2) ÷ 3, rounded to the
                            nearest half band. It updates as you change the task bands.</div>

                        <div class="wr-fb-grid">
                            <div class="wr-field">
                                <label>Task 1 — feedback</label>
                                <textarea name="task1_feedback" rows="7">{{ $tfb['task1'] }}</textarea>
                            </div>
                            <div class="wr-field">
                                <label>Task 2 — feedback</label>
                                <textarea name="task2_feedback" rows="7">{{ $tfb['task2'] }}</textarea>
                            </div>
                        </div>

                        <button type="submit" class="wr-btn">Save Marking</button>
                    </form>
                </div>

            </div>{{-- /wr-page --}}

        </div>
    </div>

    <script>
        /* Overall band follows the two task bands as the teacher types, and is
               computed once on load so a pre-filled pair is never left out of step.
               The server recomputes it the same way on save, so the read-only field
               can never be posted with a stale value. */
        (function() {
            var t1 = document.getElementById('t1_band');
            var t2 = document.getElementById('t2_band');
            var ov = document.getElementById('overall_band');

            if (!t1 || !t2 || !ov) return;

            function half(n) {
                return Math.round(n * 2) / 2;
            }

            function refresh() {
                var a = parseFloat(t1.value);
                var b = parseFloat(t2.value);
                var hasA = !isNaN(a),
                    hasB = !isNaN(b);

                if (!hasA && !hasB) {
                    ov.value = '';
                    return;
                }
                if (!hasA) {
                    ov.value = half(b).toFixed(1);
                    return;
                }
                if (!hasB) {
                    ov.value = half(a).toFixed(1);
                    return;
                }

                ov.value = half((a + 2 * b) / 3).toFixed(1);
            }

            t1.addEventListener('input', refresh);
            t2.addEventListener('input', refresh);

            refresh();
        })();
    </script>

    <script>
        /* The browser uses document.title as the default PDF filename, so swap it
               for the student's name while the print dialog is open, then put it back. */
        (function() {
            var original = document.title;
            var pdfName = @json(($student->name ?? 'Writing Result') . ' — Writing Result');

            window.addEventListener('beforeprint', function() {
                document.title = pdfName;
            });
            window.addEventListener('afterprint', function() {
                document.title = original;
            });
        })();
    </script>
@endsection
