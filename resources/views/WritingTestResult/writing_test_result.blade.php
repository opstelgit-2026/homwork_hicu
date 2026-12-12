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

    .wr-err-empty {
        font-size: 13px;
        color: #9ca3af;
        font-style: italic;
    }

    .wr-err-hint {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 4px;
        line-height: 1.6;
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

    /* ── Answer + highlights ──
       No outline on hover or while open: a ring around a coloured span on a
       busy script reads as damage rather than focus. A small lift in brightness
       is enough to say "this responds to the pointer". */
    .wr-answer {
        font-size: 15px;
        color: #111827;
        line-height: 2.2;
    }

    .wr-answer mark.ann {
        cursor: pointer;
        padding: 2px 4px;
        border-radius: 3px;
        color: #fff;
        transition: filter .12s ease;
    }

    .wr-answer mark.ann:hover,
    .wr-answer mark.ann.active {
        filter: brightness(1.12) saturate(1.15);
    }

    .wr-total {
        margin-top: 20px;
        padding-top: 14px;
        border-top: 1px solid #eceaf3;
        font-size: 14px;
        font-weight: 700;
        color: #111827;
    }

    .wr-select-hint {
        margin-top: 14px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12px;
        color: #6b7280;
        line-height: 1.6;
        border: 1px dashed #d7dcfb;
        background: #fbfcff;
        border-radius: 8px;
        padding: 10px 12px;
    }

    .wr-select-hint svg {
        flex-shrink: 0;
        width: 14px;
        height: 14px;
        margin-top: 2px;
        stroke: #4a5bd4;
        fill: none;
        stroke-width: 1.8;
    }

    /* ── Hover card on a highlight ──
       Opening the full modal on hover would be unusable: the pointer has to
       travel to reach any button, and the modal would close on the way. This
       floats beside the mark instead and survives the trip, because it counts
       as part of the same hover region. */
    .wr-pop {
        position: absolute;
        z-index: 1060;
        width: 268px;
        background: #fff;
        border: 1px solid #e9e9f2;
        border-radius: 12px;
        box-shadow: 0 10px 34px rgba(17, 24, 39, .16);
        padding: 12px 13px 11px;
        font-family: var(--font-sans, 'DM Sans', Arial, sans-serif);
        opacity: 0;
        transform: translateY(4px);
        pointer-events: none;
        transition: opacity .12s ease, transform .12s ease;
    }

    .wr-pop.show {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    .wr-pop-cat {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        padding: 3px 10px;
        border-radius: 20px;
        margin-bottom: 8px;
    }

    .wr-pop-text {
        font-size: 13px;
        font-weight: 600;
        color: #111827;
        line-height: 1.5;
        word-break: break-word;
    }

    .wr-pop-fix {
        font-size: 12.5px;
        color: #047857;
        font-weight: 600;
        margin-top: 3px;
        word-break: break-word;
    }

    .wr-pop-cmt {
        font-size: 12.5px;
        color: #4b5563;
        line-height: 1.6;
        margin-top: 6px;
        word-break: break-word;
    }

    .wr-pop-by {
        font-size: 11px;
        color: #9ca3af;
        margin-top: 6px;
    }

    .wr-pop-foot {
        display: flex;
        gap: 7px;
        margin-top: 11px;
        padding-top: 10px;
        border-top: 1px solid #f3f4f6;
    }

    .wr-pop-foot button {
        flex: 1;
    }

    /* ── Marks the marker quoted but that are not in the script ── */
    .wr-orphan {
        margin-top: 14px;
    }

    .wr-orphan-head {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: #6b7280;
        margin-bottom: 8px;
    }

    .wr-orphan-item {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        padding: 8px 0;
        border-bottom: 1px solid #f3f4f6;
        font-size: 12.5px;
        line-height: 1.6;
    }

    .wr-orphan-item:last-child {
        border-bottom: none;
    }

    .wr-orphan-dot {
        flex-shrink: 0;
        width: 11px;
        height: 11px;
        border-radius: 3px;
        margin-top: 4px;
    }

    .wr-orphan-body {
        flex: 1;
        word-break: break-word;
        color: #374151;
    }

    .wr-orphan-body b {
        color: #111827;
    }

    .wr-orphan-btns {
        display: flex;
        gap: 6px;
        flex-shrink: 0;
    }

    /* ── Modal ── */
    .wr-modal {
        position: fixed;
        inset: 0;
        z-index: 1080;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(17, 24, 39, .5);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
    }

    .wr-modal.open {
        display: flex;
        animation: wr-fade .14s ease;
    }

    @keyframes wr-fade {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .wr-modal-box {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-width: 460px;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        box-shadow: 0 20px 60px rgba(17, 24, 39, .3);
        animation: wr-rise .16s ease;
    }

    @keyframes wr-rise {
        from {
            transform: translateY(12px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .wr-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 18px 20px 14px;
        border-bottom: 1px solid #f3f4f6;
    }

    .wr-modal-title {
        font-size: 15.5px;
        font-weight: 600;
        color: #1a1a2e;
    }

    .wr-modal-sub {
        font-size: 11.5px;
        color: #9ca3af;
        margin-top: 2px;
    }

    .wr-modal-x {
        border: none;
        background: #f3f4f6;
        border-radius: 8px;
        width: 28px;
        height: 28px;
        font-size: 18px;
        line-height: 1;
        color: #6b7280;
        cursor: pointer;
        flex-shrink: 0;
    }

    .wr-modal-x:hover {
        background: #e5e7eb;
        color: #1a1a2e;
    }

    .wr-modal-body {
        padding: 16px 20px;
        overflow-y: auto;
    }

    .wr-quote {
        font-size: 14px;
        line-height: 1.7;
        color: #111827;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-left: 3px solid #4a5bd4;
        border-radius: 8px;
        padding: 11px 13px;
        margin-bottom: 16px;
        max-height: 130px;
        overflow-y: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .wr-modal-field {
        margin-bottom: 13px;
    }

    .wr-modal-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 6px;
    }

    .wr-cat-wrap {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .wr-cat-swatch {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid rgba(17, 24, 39, .08);
    }

    .wr-modal-field select,
    .wr-modal-field input {
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 9px 11px;
        font-size: 13.5px;
        color: #1a1a2e;
        background: #fff;
        outline: none;
    }

    .wr-modal-field select:focus,
    .wr-modal-field input:focus {
        border-color: #4a5bd4;
        box-shadow: 0 0 0 3px rgba(74, 91, 212, .1);
    }

    .wr-modal-by {
        font-size: 11.5px;
        color: #9ca3af;
        margin-top: 10px;
    }

    .wr-modal-foot {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 14px 20px 18px;
        border-top: 1px solid #f3f4f6;
    }

    .wr-modal-foot .wr-spacer {
        flex: 1;
    }

    /* ── Buttons ── */
    .wr-btn {
        background: #4a5bd4;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 22px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
    }

    .wr-btn:hover {
        background: #3d4cba;
    }

    .wr-btn-light {
        background: #fff;
        color: #4b5563;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 9px 18px;
        font-size: 13.5px;
        cursor: pointer;
    }

    .wr-btn-light:hover {
        background: #f9fafb;
    }

    .wr-btn-danger {
        background: #fff;
        color: #b91c1c;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
    }

    .wr-btn-danger:hover {
        background: #fef2f2;
    }

    .wr-btn-xs {
        padding: 5px 12px;
        font-size: 12px;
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

        .wr-no-print,
        .wr-modal,
        .wr-pop {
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

        .wr-answer mark.ann,
        .wr-answer mark.ann.active {
            filter: none !important;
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
         * Highlights the script.
         *
         * Every mark carries an id of its own, written into the tag here and
         * shipped to the browser on the same object — so hovering or clicking a
         * highlight finds its entry directly. Matching by text instead would pick
         * the wrong entry the moment the same word is marked twice.
         *
         * The essay is escaped first, so the HTML is safe to print with {!! !!}.
         */
        $markScript = function ($essay, array $anns) {
            $essay = (string) $essay;

            if (trim($essay) === '') {
                return ['html' => '', 'placed' => []];
            }

            if (!count($anns)) {
                return ['html' => nl2br(e($essay)), 'placed' => []];
            }

            // Longest spans first so a phrase is never cut in half by a word mark.
            $ordered = $anns;

            usort(
                $ordered,
                fn($a, $b) => mb_strlen((string) ($b['text'] ?? '')) <=> mb_strlen((string) ($a['text'] ?? '')),
            );

            $ranges = [];
            $placed = [];

            foreach ($ordered as $a) {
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
                        $placed[$a['_mid']] = true;
                        break;
                    }

                    $offset = $pos + 1;
                }
            }

            usort($ranges, fn($a, $b) => $a['start'] <=> $b['start']);

            $html = '';
            $cursor = 0;

            foreach ($ranges as $r) {
                if ($r['start'] > $cursor) {
                    $html .= e(mb_substr($essay, $cursor, $r['start'] - $cursor));
                }

                $note = $r['note'];

                // No title attribute: the browser's own tooltip would race the
                // hover card and cover it.
                $html .=
                    '<mark class="ann" data-mid="' .
                    e($note['_mid']) .
                    '" style="background:' .
                    e($note['color'] ?? '#c58a8a') .
                    '">' .
                    e(mb_substr($essay, $r['start'], $r['len'])) .
                    '</mark>';

                $cursor = $r['start'] + $r['len'];
            }

            return ['html' => nl2br($html . e(mb_substr($essay, $cursor))), 'placed' => $placed];
        };

        /* ---------- data ---------- */

        $test = $writing_test_list ?? null;
        $q = $writing_question_list ?? null;

        $t1 = $decode($test->part_one_feedback ?? null);
        $t2 = $decode($test->part_two_feedback ?? null);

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

        /**
         * Once the teacher has saved a marking, their list is the whole list —
         * it already contains whichever automatic marks they chose to keep. Until
         * then the automatic marks are shown as they came back from the marker.
         */
        $normalise = function (array $rows, string $default_src, string $prefix) use ($categories) {
            $out = [];
            $n = 0;

            foreach ($rows as $r) {
                if (!is_array($r) || trim((string) ($r['text'] ?? '')) === '') {
                    continue;
                }

                $code = (string) ($r['code'] ?? '');

                // Older payloads carry a label or a colour but no category key.
                if (!isset($categories[$code])) {
                    foreach ($categories as $k => $c) {
                        $sameLabel = strcasecmp((string) ($c['label'] ?? ''), (string) ($r['meaning'] ?? '')) === 0;
                        $sameColor = strcasecmp((string) ($c['color'] ?? ''), (string) ($r['color'] ?? '')) === 0;

                        if ($sameLabel || $sameColor) {
                            $code = $k;
                            break;
                        }
                    }
                }

                $out[] = [
                    // The id the highlight in the script is tagged with.
                    '_mid' => $prefix . '-' . $n++,
                    'text' => (string) $r['text'],
                    'code' => $code,
                    'meaning' => $categories[$code]['label'] ?? ($r['meaning'] ?? $code),
                    'color' => $categories[$code]['color'] ?? ($r['color'] ?? '#c58a8a'),
                    'correction' => (string) ($r['correction'] ?? ''),
                    'comment' => (string) ($r['comment'] ?? ''),
                    'matched' => $r['matched'] ?? true,
                    'by' => (string) ($r['by'] ?? $default_src),
                ];
            }

            return $out;
        };

        $t1_saved = isset($tfb['t1_annotations']) && is_array($tfb['t1_annotations']);
        $t2_saved = isset($tfb['t2_annotations']) && is_array($tfb['t2_annotations']);

        $t1_anns = $t1_saved
            ? $normalise($tfb['t1_annotations'], 'teacher', 't1')
            : $normalise((array) ($t1['annotations'] ?? []), 'ai', 't1');

        $t2_anns = $t2_saved
            ? $normalise($tfb['t2_annotations'], 'teacher', 't2')
            : $normalise((array) ($t2['annotations'] ?? []), 'ai', 't2');

        // The summary is derived from the marks that are actually on the sheet,
        // so a teacher edit is reflected the moment it is saved.
        $error_summary = (function () use ($t1_anns, $t2_anns, $categories) {
            $counts = [];
            $good = 0;
            $total = 0;

            foreach (array_merge($t1_anns, $t2_anns) as $a) {
                if (($a['code'] ?? '') === 'good') {
                    $good++;
                    continue;
                }

                $key = $a['code'] !== '' ? $a['code'] : 'other';
                $counts[$key] = ($counts[$key] ?? 0) + 1;
                $total++;
            }

            $cats = [];

            // Follow the declared category order so the badges never shuffle.
            foreach ($categories as $key => $c) {
                if ($key === 'good' || empty($counts[$key])) {
                    continue;
                }

                $cats[] = [
                    'code' => $key,
                    'label' => $c['label'] ?? $key,
                    'color' => $c['color'] ?? '#c58a8a',
                    'count' => $counts[$key],
                ];

                unset($counts[$key]);
            }

            foreach ($counts as $key => $n) {
                $cats[] = ['code' => $key, 'label' => ucfirst($key), 'color' => '#c58a8a', 'count' => $n];
            }

            return ['categories' => $cats, 'good_points' => $good, 'total' => $total];
        })();

        $m1 = $markScript($test->part_one_attempted ?? '', $t1_anns);
        $m2 = $markScript($test->part_two_attempted ?? '', $t2_anns);

        $t1imgs = $q ? $decode($q->task1_images) : [];
        $t2imgs = $q ? $decode($q->task2_images) : [];

        // Task 1 chart audit.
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
        $whyUnmarked = function ($essay, array $feedback, array $anns, bool $saved, int $taskNum) use ($status) {
            if (trim((string) $essay) === '') {
                return null; // the "No answer submitted" block already covers this
            }

            if (count($anns)) {
                return null; // it was marked
            }

            if ($saved) {
                return "Task {$taskNum} was reviewed by the teacher and no errors were marked, so there are no highlights.";
            }

            if (!count($feedback)) {
                return in_array($status, ['partial', 'failed'], true)
                    ? "Task {$taskNum} was not marked. The automatic marker did not return a result for this task — most often because the service timed out or was rate-limited. That is why there are no highlights and no Task {$taskNum} band; it is not a zero. The answer itself is saved in full and the teacher can mark it below."
                    : "Task {$taskNum} has not been marked yet, so there are no highlights and no Task {$taskNum} band. This is not a zero — the answer is saved in full and the teacher can mark it below.";
            }

            // A scored payload with an empty annotation list — genuinely clean.
            return "Task {$taskNum} was marked and no individual errors were found, so there are no highlights. The band scores above still apply.";
        };

        $t1_why = $whyUnmarked($test->part_one_attempted ?? '', $t1, $t1_anns, $t1_saved, 1);
        $t2_why = $whyUnmarked($test->part_two_attempted ?? '', $t2, $t2_anns, $t2_saved, 2);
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
                <div class="wr-card" id="wr-err-card">
                    <div class="wr-card-head">
                        <svg viewBox="0 0 24 24" stroke="#f59e0b">
                            <path
                                d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                        Error Summary
                    </div>

                    <div id="wr-err-badges">
                        @if (($error_summary['total'] ?? 0) > 0 || ($error_summary['good_points'] ?? 0) > 0)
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
                        @else
                            <span class="wr-err-empty">No errors marked.</span>
                        @endif
                    </div>

                    <div class="wr-err-hint wr-no-print">
                        Select text in a script to add a mark. Hover a highlight to see why it was marked, then edit or
                        remove it. The counts follow at once — press <b>Save</b> at the bottom to keep the change.
                    </div>
                </div>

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

                                <div class="wr-answer" data-task="1">{!! $m1['html'] !!}</div>

                                <div class="wr-total">Total Words: {{ $test->part_one_word_count ?? 0 }}</div>

                                @if ($has_chart && $chart_read === false)
                                    <div class="wr-unmarked" style="margin-top:14px;margin-bottom:0;">
                                        The chart image could not be read, so the figures in this answer were not checked
                                        against it. The language marking is complete; the Task Achievement score reflects
                                        structure and coverage only.
                                    </div>
                                @endif

                                <div class="wr-select-hint wr-no-print">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                    </svg>
                                    <span>Select any part of this answer to add a mark. Hover a highlight to see or
                                        change it.</span>
                                </div>

                                <div class="wr-orphan wr-no-print" data-orphan="1"></div>
                            @else
                                <div class="wr-empty">
                                    <div class="wr-empty-icon">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg>
                                    </div>
                                    <span class="wr-empty-label">No answer submitted</span>
                                </div>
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

                                <div class="wr-answer" data-task="2">{!! $m2['html'] !!}</div>

                                <div class="wr-total">Total Words: {{ $test->part_two_word_count ?? 0 }}</div>

                                <div class="wr-select-hint wr-no-print">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                    </svg>
                                    <span>Select any part of this answer to add a mark. Hover a highlight to see or
                                        change it.</span>
                                </div>

                                <div class="wr-orphan wr-no-print" data-orphan="2"></div>
                            @else
                                <div class="wr-empty">
                                    <div class="wr-empty-icon">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                        </svg>
                                    </div>
                                    <span class="wr-empty-label">No answer submitted</span>
                                </div>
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

                        {{-- The highlights live outside this form, so they write
                             their JSON into these two fields instead. --}}
                        <input type="hidden" name="t1_marks" id="t1_marks">
                        <input type="hidden" name="t2_marks" id="t2_marks">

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

                        <button type="submit" class="wr-btn">Save</button>
                    </form>
                </div>

            </div>{{-- /wr-page --}}

        </div>
    </div>

    {{-- ══════════ HOVER CARD ══════════ --}}
    <div class="wr-pop wr-no-print" id="wr-pop">
        <span class="wr-pop-cat" id="wr-pop-cat"></span>
        <div class="wr-pop-text" id="wr-pop-text"></div>
        <div class="wr-pop-fix" id="wr-pop-fix"></div>
        <div class="wr-pop-cmt" id="wr-pop-cmt"></div>
        <div class="wr-pop-by" id="wr-pop-by"></div>
        <div class="wr-pop-foot">
            <button type="button" class="wr-btn-light wr-btn-xs" id="wr-pop-edit">Edit</button>
            <button type="button" class="wr-btn-danger wr-btn-xs" id="wr-pop-del">Remove</button>
        </div>
    </div>

    {{-- ══════════ ONE MODAL FOR BOTH ADD AND EDIT ══════════ --}}
    <div class="wr-modal wr-no-print" id="wr-modal">
        <div class="wr-modal-box">
            <div class="wr-modal-head">
                <div>
                    <div class="wr-modal-title" id="wr-modal-title">Mark this text</div>
                    <div class="wr-modal-sub" id="wr-modal-sub"></div>
                </div>
                <button type="button" class="wr-modal-x" data-close="1" title="Close">&times;</button>
            </div>

            <div class="wr-modal-body">
                <div class="wr-quote" id="wr-quote"></div>

                <div class="wr-modal-field">
                    <label>Category</label>
                    <div class="wr-cat-wrap">
                        <span class="wr-cat-swatch" id="wr-swatch"></span>
                        <select id="wr-cat">
                            @foreach ($categories as $key => $cat)
                                <option value="{{ $key }}" data-color="{{ $cat['color'] ?? '#c58a8a' }}">
                                    {{ $cat['label'] ?? $key }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="wr-modal-field">
                    <label>Correction <span style="font-weight:400">(optional)</span></label>
                    <input type="text" id="wr-fix" placeholder="The corrected word or phrase">
                </div>

                <div class="wr-modal-field" style="margin-bottom:0">
                    <label>Comment <span style="font-weight:400">(optional)</span></label>
                    <input type="text" id="wr-cmt" placeholder="Short plain reason the student can understand">
                </div>

                <div class="wr-modal-by" id="wr-by"></div>
            </div>

            <div class="wr-modal-foot">
                <button type="button" class="wr-btn-danger" id="wr-del" style="display:none">Remove</button>
                <span class="wr-spacer"></span>
                <button type="button" class="wr-btn-light" data-close="1">Cancel</button>
                <button type="button" class="wr-btn" id="wr-save">Add mark</button>
            </div>
        </div>
    </div>

    {{-- <script>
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
        /* Marking happens on the script itself.
             hover a highlight  → a card floats beside it: what it is, why, Edit, Remove
             click a highlight  → the full editor
             select plain text  → the full editor, in add mode

           Why hover shows a card and not the modal: a modal opened on hover is
           unreachable, because the pointer has to leave the mark to get to any
           button and the modal closes on the way. The card counts as part of the
           same hover region, so the pointer can travel into it.

           Two things this had to get right:

           1. Closing the modal clears the browser selection. Without that, the
              mouseup that lands on Cancel re-runs the selection check a moment
              later, finds the selection still live, and re-opens the modal — so
              the modal could never be closed.

           2. Every mark carries an id written into its own <mark> tag by the
              server. Matching a highlight back to its entry by text instead would
              pick the wrong one as soon as the same word is marked twice. */
        (function() {
            var CATS = @json($categories);

            var state = {
                '1': @json($t1_anns),
                '2': @json($t2_anns)
            };

            var nextId = 1;

            var modal = document.getElementById('wr-modal');
            var elTitle = document.getElementById('wr-modal-title');
            var elSub = document.getElementById('wr-modal-sub');
            var elQuote = document.getElementById('wr-quote');
            var elCat = document.getElementById('wr-cat');
            var elSwatch = document.getElementById('wr-swatch');
            var elFix = document.getElementById('wr-fix');
            var elCmt = document.getElementById('wr-cmt');
            var elBy = document.getElementById('wr-by');
            var elDel = document.getElementById('wr-del');
            var elSave = document.getElementById('wr-save');

            var pop = document.getElementById('wr-pop');
            var popCat = document.getElementById('wr-pop-cat');
            var popText = document.getElementById('wr-pop-text');
            var popFix = document.getElementById('wr-pop-fix');
            var popCmt = document.getElementById('wr-pop-cmt');
            var popBy = document.getElementById('wr-pop-by');

            // What the modal is currently working on: either a fresh selection
            // waiting to become a mark, or an existing one being edited.
            var editing = null;

            // What the hover card is currently showing.
            var hovering = null;
            var hideTimer = null;

            function esc(s) {
                var d = document.createElement('div');
                d.textContent = s == null ? '' : String(s);
                return d.innerHTML;
            }

            function catOf(code) {
                return CATS[code] || {
                    label: code || 'Other',
                    color: '#c58a8a'
                };
            }

            function findById(task, mid) {
                for (var i = 0; i < state[task].length; i++) {
                    if (state[task][i]._mid === mid) return i;
                }
                return -1;
            }

            function clearSelection() {
                var sel = window.getSelection();
                if (sel && sel.removeAllRanges) sel.removeAllRanges();
            }

            /* ── Error Summary ── */
            function paintSummary() {
                var box = document.getElementById('wr-err-badges');
                if (!box) return;

                var counts = {},
                    good = 0;

                ['1', '2'].forEach(function(t) {
                    state[t].forEach(function(a) {
                        if (a.code === 'good') {
                            good++;
                            return;
                        }
                        var k = a.code || 'other';
                        counts[k] = (counts[k] || 0) + 1;
                    });
                });

                var html = '';

                Object.keys(CATS).forEach(function(k) {
                    if (k === 'good' || !counts[k]) return;
                    html += '<span class="wr-err-badge" style="background:' + esc(catOf(k).color) + '">' +
                        esc(catOf(k).label) + ': ' + counts[k] + '</span>';
                    delete counts[k];
                });

                Object.keys(counts).forEach(function(k) {
                    html += '<span class="wr-err-badge" style="background:#c58a8a">' + esc(k) + ': ' +
                        counts[k] + '</span>';
                });

                if (good > 0 && CATS.good) {
                    html += '<span class="wr-err-badge" style="background:' + esc(CATS.good.color) +
                        '; color:#0f3b2b">' + esc(CATS.good.label) + ': ' + good + '</span>';
                }

                if (!html) html = '<span class="wr-err-empty">No errors marked.</span>';

                box.innerHTML = html;
            }

            /* ── Marks with no highlight to hover ──
               A mark whose text is not in the script word for word has nothing to
               point at, so it gets its own row with Edit and Remove rather than
               being stuck on the sheet forever. */
            function paintOrphans(task) {
                var box = document.querySelector('[data-orphan="' + task + '"]');
                if (!box) return;

                var pane = document.querySelector('.wr-answer[data-task="' + task + '"]');
                var rendered = {};

                if (pane) {
                    pane.querySelectorAll('mark.ann').forEach(function(el) {
                        rendered[el.getAttribute('data-mid')] = true;
                    });
                }

                var rows = state[task].filter(function(a) {
                    return !rendered[a._mid];
                });

                if (!rows.length) {
                    box.innerHTML = '';
                    return;
                }

                // var html = '<div class="wr-orphan-head">Marked, but not found in the script</div>';

                // rows.forEach(function(a) {
                //     html += '<div class="wr-orphan-item">' +
                //         '<span class="wr-orphan-dot" style="background:' + esc(a.color) + '"></span>' +
                //         '<div class="wr-orphan-body"><b>' + esc(a.text) + '</b>' +
                //         (a.correction ? ' → ' + esc(a.correction) : '') +
                //         '<br>' + esc(a.comment || a.meaning || '') + '</div>' +
                //         '<div class="wr-orphan-btns">' +
                //         '<button type="button" class="wr-btn-light wr-btn-xs" data-edit-orphan="' + task +
                //         '" data-mid="' + esc(a._mid) + '">Edit</button>' +
                //         '<button type="button" class="wr-btn-danger wr-btn-xs" data-del-orphan="' + task +
                //         '" data-mid="' + esc(a._mid) + '">Remove</button>' +
                //         '</div></div>';
                // });

                // box.innerHTML = html;
            }

            function syncForm() {
                var f1 = document.getElementById('t1_marks');
                var f2 = document.getElementById('t2_marks');
                if (f1) f1.value = JSON.stringify(state['1']);
                if (f2) f2.value = JSON.stringify(state['2']);
            }

            function refresh() {
                paintSummary();
                paintOrphans('1');
                paintOrphans('2');
                syncForm();
            }

            /* ── Painting the script ── */
            function highlightNow(task, mark) {
                var pane = document.querySelector('.wr-answer[data-task="' + task + '"]');
                if (!pane) return;

                var walker = document.createTreeWalker(pane, NodeFilter.SHOW_TEXT, null, false);
                var node;

                while ((node = walker.nextNode())) {
                    if (node.parentElement && node.parentElement.closest('mark.ann')) continue;

                    var at = node.nodeValue.toLowerCase().indexOf(mark.text.toLowerCase());
                    if (at === -1) continue;

                    var tail = node.splitText(at);
                    tail.splitText(mark.text.length);

                    var el = document.createElement('mark');
                    el.className = 'ann';
                    el.style.background = mark.color;
                    el.setAttribute('data-mid', mark._mid);
                    el.textContent = tail.nodeValue;

                    tail.parentNode.replaceChild(el, tail);
                    return;
                }
            }

            function repaintMark(mark) {
                var el = document.querySelector('mark.ann[data-mid="' + mark._mid + '"]');
                if (el) el.style.background = mark.color;
            }

            function unhighlight(mid) {
                var el = document.querySelector('mark.ann[data-mid="' + mid + '"]');
                if (!el) return;

                el.parentNode.replaceChild(document.createTextNode(el.textContent), el);
            }

            /* ── Hover card ── */
            function showPop(el, task, mid) {
                var i = findById(task, mid);
                if (i === -1) return;

                var a = state[task][i];

                hovering = {
                    task: task,
                    mid: mid
                };

                popCat.textContent = a.meaning || a.code || 'Marked';
                popCat.style.background = a.color;
                popCat.style.color = a.code === 'good' ? '#0f3b2b' : '#fff';

                popText.textContent = a.text;

                if (a.correction) {
                    popFix.textContent = '→ ' + a.correction;
                    popFix.style.display = '';
                } else {
                    popFix.style.display = 'none';
                }

                if (a.comment) {
                    popCmt.textContent = a.comment;
                    popCmt.style.display = '';
                } else {
                    popCmt.style.display = 'none';
                }

                popBy.textContent = a.by === 'ai' ? 'Marked automatically' : 'Marked by a teacher';

                // Measured after the text is in, so the height is the real one.
                pop.classList.add('show');

                var r = el.getBoundingClientRect();
                var pw = pop.offsetWidth;
                var ph = pop.offsetHeight;

                var left = window.scrollX + r.left + (r.width / 2) - (pw / 2);
                var top = window.scrollY + r.top - ph - 8;

                // Flip below when there is no room above.
                if (r.top - ph - 8 < 8) {
                    top = window.scrollY + r.bottom + 8;
                }

                // Keep it on screen horizontally.
                var min = window.scrollX + 8;
                var max = window.scrollX + document.documentElement.clientWidth - pw - 8;

                if (left < min) left = min;
                if (left > max) left = max;

                pop.style.left = left + 'px';
                pop.style.top = top + 'px';

                el.classList.add('active');
            }

            function hidePop() {
                pop.classList.remove('show');

                document.querySelectorAll('mark.ann.active').forEach(function(el) {
                    el.classList.remove('active');
                });

                hovering = null;
            }

            function scheduleHide() {
                clearTimeout(hideTimer);
                // Long enough for the pointer to cross the gap into the card.
                hideTimer = setTimeout(hidePop, 220);
            }

            document.addEventListener('mouseover', function(e) {
                if (modal.classList.contains('open')) return;

                var el = e.target.closest ? e.target.closest('mark.ann') : null;

                if (el) {
                    var pane = el.closest('.wr-answer[data-task]');
                    if (!pane) return;

                    clearTimeout(hideTimer);

                    var mid = el.getAttribute('data-mid');

                    // Already showing this one: nothing to redraw.
                    if (hovering && hovering.mid === mid) return;

                    hidePop();
                    showPop(el, pane.getAttribute('data-task'), mid);
                    return;
                }

                // Inside the card itself counts as still hovering.
                if (e.target.closest && e.target.closest('#wr-pop')) {
                    clearTimeout(hideTimer);
                    return;
                }

                if (hovering) scheduleHide();
            });

            pop.addEventListener('mouseleave', scheduleHide);

            window.addEventListener('scroll', function() {
                if (hovering) hidePop();
            }, true);

            document.getElementById('wr-pop-edit').addEventListener('click', function() {
                if (!hovering) return;

                var h = hovering;
                hidePop();
                openEditor(h.task, h.mid);
            });

            document.getElementById('wr-pop-del').addEventListener('click', function() {
                if (!hovering) return;

                var i = findById(hovering.task, hovering.mid);

                if (i !== -1) {
                    unhighlight(hovering.mid);
                    state[hovering.task].splice(i, 1);
                    refresh();
                }

                hidePop();
            });

            /* ── Modal ── */
            function paintSwatch() {
                var opt = elCat.options[elCat.selectedIndex];
                elSwatch.style.background = opt ? opt.getAttribute('data-color') : '#c58a8a';
            }

            elCat.addEventListener('change', paintSwatch);

            function openModal() {
                hidePop();
                modal.classList.add('open');
                setTimeout(function() {
                    elCat.focus();
                }, 30);
            }

            function closeModal() {
                modal.classList.remove('open');
                editing = null;

                document.querySelectorAll('mark.ann.active').forEach(function(el) {
                    el.classList.remove('active');
                });

                // Must happen here: a live selection would otherwise re-trigger
                // the add flow on the very mouseup that closed this modal.
                clearSelection();
            }

            document.addEventListener('click', function(e) {
                if (e.target.closest && e.target.closest('[data-close]')) {
                    closeModal();
                }
            });

            modal.addEventListener('mousedown', function(e) {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !modal.classList.contains('open')) {
                    hidePop();
                    return;
                }

                if (!modal.classList.contains('open')) return;

                if (e.key === 'Escape') {
                    closeModal();
                    return;
                }

                // Enter saves, unless the caret is somewhere Enter means something
                // else.
                if (e.key === 'Enter' && e.target.tagName !== 'SELECT') {
                    e.preventDefault();
                    elSave.click();
                }
            });

            /* ── Selecting text opens the modal in add mode ── */
            document.addEventListener('mouseup', function(e) {
                // A click inside the modal or the card is never a selection on
                // the script.
                if (e.target.closest && (e.target.closest('.wr-modal') || e.target.closest('#wr-pop'))) return;
                if (modal.classList.contains('open')) return;

                // Let the browser finish settling the selection first.
                setTimeout(function() {
                    var sel = window.getSelection();
                    if (!sel || sel.isCollapsed) return;

                    // Runs of spaces are squashed but line breaks are kept, so the
                    // text still matches the stored script word for word.
                    var txt = sel.toString().replace(/[ \t]+/g, ' ').trim();
                    if (!txt) return;

                    var node = sel.anchorNode;
                    var el = node && node.nodeType === 3 ? node.parentElement : node;
                    var pane = el && el.closest ? el.closest('.wr-answer[data-task]') : null;
                    if (!pane) return;

                    // Selecting inside an existing highlight would nest one mark
                    // in another, so that is left to the hover card instead.
                    if (el.closest('mark.ann')) return;

                    editing = {
                        mode: 'add',
                        task: pane.getAttribute('data-task'),
                        text: txt
                    };

                    elTitle.textContent = 'Add a mark';
                    elSub.textContent = 'Task ' + editing.task;
                    elQuote.textContent = txt;
                    elCat.selectedIndex = 0;
                    elFix.value = '';
                    elCmt.value = '';
                    elBy.textContent = '';
                    elDel.style.display = 'none';
                    elSave.textContent = 'Add mark';

                    paintSwatch();
                    openModal();
                }, 10);
            });

            /* ── Clicking a highlight opens the modal in edit mode ── */
            document.addEventListener('click', function(e) {
                var el = e.target.closest ? e.target.closest('mark.ann') : null;
                if (!el) return;

                var pane = el.closest('.wr-answer[data-task]');
                if (!pane) return;

                openEditor(pane.getAttribute('data-task'), el.getAttribute('data-mid'));
            });

            document.addEventListener('click', function(e) {
                var btn = e.target.closest ? e.target.closest('[data-edit-orphan]') : null;
                if (!btn) return;

                openEditor(btn.getAttribute('data-edit-orphan'), btn.getAttribute('data-mid'));
            });

            function openEditor(task, mid) {
                var i = findById(task, mid);
                if (i === -1) return;

                var a = state[task][i];

                editing = {
                    mode: 'edit',
                    task: task,
                    mid: mid
                };

                elTitle.textContent = 'Edit this mark';
                elSub.textContent = 'Task ' + task;
                elQuote.textContent = a.text;

                for (var j = 0; j < elCat.options.length; j++) {
                    if (elCat.options[j].value === a.code) {
                        elCat.selectedIndex = j;
                        break;
                    }
                }

                elFix.value = a.correction || '';
                elCmt.value = a.comment || '';
                elBy.textContent = a.by === 'ai' ? 'Marked automatically' : 'Marked by a teacher';
                elDel.style.display = '';
                elSave.textContent = 'Save changes';

                paintSwatch();
                openModal();
            }

            /* ── Save (add or edit) ── */
            elSave.addEventListener('click', function() {
                if (!editing) return;

                var code = elCat.value;
                var meta = catOf(code);
                var task = editing.task;

                if (editing.mode === 'add') {
                    var mark = {
                        _mid: 'new-' + nextId++,
                        text: editing.text,
                        code: code,
                        meaning: meta.label,
                        color: meta.color,
                        correction: elFix.value.trim(),
                        comment: elCmt.value.trim(),
                        matched: true,
                        by: 'teacher'
                    };

                    state[task].push(mark);
                    highlightNow(task, mark);
                } else {
                    var i = findById(task, editing.mid);

                    if (i !== -1) {
                        var a = state[task][i];

                        a.code = code;
                        a.meaning = meta.label;
                        a.color = meta.color;
                        a.correction = elFix.value.trim();
                        a.comment = elCmt.value.trim();

                        repaintMark(a);
                    }
                }

                refresh();
                closeModal();
            });

            /* ── Remove from the modal ── */
            elDel.addEventListener('click', function() {
                if (!editing || editing.mode !== 'edit') return;

                var i = findById(editing.task, editing.mid);

                if (i !== -1) {
                    unhighlight(editing.mid);
                    state[editing.task].splice(i, 1);
                }

                refresh();
                closeModal();
            });

            /* ── Remove a mark that has no highlight ── */
            document.addEventListener('click', function(e) {
                var btn = e.target.closest ? e.target.closest('[data-del-orphan]') : null;
                if (!btn) return;

                var task = btn.getAttribute('data-del-orphan');
                var i = findById(task, btn.getAttribute('data-mid'));

                if (i !== -1) {
                    state[task].splice(i, 1);
                    refresh();
                }
            });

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
    </script> --}}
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
    /* Marking happens on the script itself.
         hover a highlight  → a card floats beside it: what it is, why, Edit, Remove
         click a highlight  → the full editor
         select plain text  → the full editor, in add mode

       Two things that used to cause "select twice/thrice before it works":

       1. Painting from a text re-search (indexOf) instead of the actual
          selected Range — fixed by painting directly from the Range with
          wrapRangeWithMark(), so it never lands on the wrong occurrence and
          never misses a selection that spans multiple text nodes / <br>.

       2. mouseup and selectionchange racing each other and firing on a
          half-settled selection — fixed with a single trySelection() entry
          point guarded by isSelecting (ignore selectionchange mid-drag) and
          busy (never run the check twice for the same selection), plus a
          double requestAnimationFrame so the Range is fully committed
          before it's read. */
    (function() {
        var CATS = @json($categories);

        var state = {
            '1': @json($t1_anns),
            '2': @json($t2_anns)
        };

        var nextId = 1;

        var modal = document.getElementById('wr-modal');
        var elTitle = document.getElementById('wr-modal-title');
        var elSub = document.getElementById('wr-modal-sub');
        var elQuote = document.getElementById('wr-quote');
        var elCat = document.getElementById('wr-cat');
        var elSwatch = document.getElementById('wr-swatch');
        var elFix = document.getElementById('wr-fix');
        var elCmt = document.getElementById('wr-cmt');
        var elBy = document.getElementById('wr-by');
        var elDel = document.getElementById('wr-del');
        var elSave = document.getElementById('wr-save');

        var pop = document.getElementById('wr-pop');
        var popCat = document.getElementById('wr-pop-cat');
        var popText = document.getElementById('wr-pop-text');
        var popFix = document.getElementById('wr-pop-fix');
        var popCmt = document.getElementById('wr-pop-cmt');
        var popBy = document.getElementById('wr-pop-by');

        // What the modal is currently working on: either a fresh selection
        // waiting to become a mark, or an existing one being edited.
        var editing = null;

        // What the hover card is currently showing.
        var hovering = null;
        var hideTimer = null;

        function esc(s) {
            var d = document.createElement('div');
            d.textContent = s == null ? '' : String(s);
            return d.innerHTML;
        }

        function catOf(code) {
            return CATS[code] || {
                label: code || 'Other',
                color: '#c58a8a'
            };
        }

        function findById(task, mid) {
            for (var i = 0; i < state[task].length; i++) {
                if (state[task][i]._mid === mid) return i;
            }
            return -1;
        }

        function clearSelection() {
            var sel = window.getSelection();
            if (sel && sel.removeAllRanges) sel.removeAllRanges();
        }

        /* ── Error Summary ── */
        function paintSummary() {
            var box = document.getElementById('wr-err-badges');
            if (!box) return;

            var counts = {},
                good = 0;

            ['1', '2'].forEach(function(t) {
                state[t].forEach(function(a) {
                    if (a.code === 'good') {
                        good++;
                        return;
                    }
                    var k = a.code || 'other';
                    counts[k] = (counts[k] || 0) + 1;
                });
            });

            var html = '';

            Object.keys(CATS).forEach(function(k) {
                if (k === 'good' || !counts[k]) return;
                html += '<span class="wr-err-badge" style="background:' + esc(catOf(k).color) + '">' +
                    esc(catOf(k).label) + ': ' + counts[k] + '</span>';
                delete counts[k];
            });

            Object.keys(counts).forEach(function(k) {
                html += '<span class="wr-err-badge" style="background:#c58a8a">' + esc(k) + ': ' +
                    counts[k] + '</span>';
            });

            if (good > 0 && CATS.good) {
                html += '<span class="wr-err-badge" style="background:' + esc(CATS.good.color) +
                    '; color:#0f3b2b">' + esc(CATS.good.label) + ': ' + good + '</span>';
            }

            if (!html) html = '<span class="wr-err-empty">No errors marked.</span>';

            box.innerHTML = html;
        }

        function paintOrphans(task) {
            var box = document.querySelector('[data-orphan="' + task + '"]');
            if (!box) return;
            box.innerHTML = '';
        }

        function syncForm() {
            var f1 = document.getElementById('t1_marks');
            var f2 = document.getElementById('t2_marks');
            if (f1) f1.value = JSON.stringify(state['1']);
            if (f2) f2.value = JSON.stringify(state['2']);
        }

        function refresh() {
            paintSummary();
            paintOrphans('1');
            paintOrphans('2');
            syncForm();
        }

        /* ── Painting the script directly from a Range (no text re-search) ── */

        function rangeOverlapsExistingMark(range, pane) {
            var marks = pane.querySelectorAll('mark.ann');
            for (var i = 0; i < marks.length; i++) {
                if (range.intersectsNode) {
                    if (range.intersectsNode(marks[i])) return true;
                } else {
                    // Fallback for older engines without intersectsNode.
                    var mr = document.createRange();
                    mr.selectNode(marks[i]);
                    if (range.compareBoundaryPoints(Range.END_TO_START, mr) < 0 &&
                        range.compareBoundaryPoints(Range.START_TO_END, mr) > 0) {
                        return true;
                    }
                }
            }
            return false;
        }

        function wrapRangeWithMark(range, mid, color) {
            var r = range.cloneRange();

            // Split so the range starts/ends exactly on a text-node boundary —
            // otherwise a partially-selected text node would get wrapped whole.
            if (r.startContainer.nodeType === 3 && r.startOffset > 0 && r.startOffset < r.startContainer.length) {
                r.setStart(r.startContainer.splitText(r.startOffset), 0);
            }
            if (r.endContainer.nodeType === 3 && r.endOffset > 0 && r.endOffset < r.endContainer.length) {
                r.endContainer.splitText(r.endOffset);
            }

            var root = r.commonAncestorContainer;
            if (root.nodeType === 3) root = root.parentNode;

            var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null, false);
            var nodes = [];
            var node;

            while ((node = walker.nextNode())) {
                if (node.nodeValue === '') continue;
                if (node.parentElement && node.parentElement.closest('mark.ann')) continue;

                var inRange = r.intersectsNode ? r.intersectsNode(node) : (function() {
                    var nr = document.createRange();
                    nr.selectNode(node);
                    return r.compareBoundaryPoints(Range.END_TO_START, nr) < 0 &&
                        r.compareBoundaryPoints(Range.START_TO_END, nr) > 0;
                })();

                if (inRange) nodes.push(node);
            }

            // Every matched text node gets its own <mark> sharing the same
            // data-mid, so a selection spanning a <br> or several nodes still
            // reads back as one logical mark.
            nodes.forEach(function(n) {
                var el = document.createElement('mark');
                el.className = 'ann';
                el.style.background = color;
                el.setAttribute('data-mid', mid);
                n.parentNode.insertBefore(el, n);
                el.appendChild(n);
            });
        }

        function repaintMark(mark) {
            document.querySelectorAll('mark.ann[data-mid="' + mark._mid + '"]').forEach(function(el) {
                el.style.background = mark.color;
            });
        }

        function unhighlight(mid) {
            document.querySelectorAll('mark.ann[data-mid="' + mid + '"]').forEach(function(el) {
                var parent = el.parentNode;
                if (!parent) return;
                parent.replaceChild(document.createTextNode(el.textContent), el);
                parent.normalize && parent.normalize();
            });
        }

        /* ── Hover card ── */
        function showPop(el, task, mid) {
            var i = findById(task, mid);
            if (i === -1) return;

            var a = state[task][i];

            hovering = {
                task: task,
                mid: mid
            };

            popCat.textContent = a.meaning || a.code || 'Marked';
            popCat.style.background = a.color;
            popCat.style.color = a.code === 'good' ? '#0f3b2b' : '#fff';

            popText.textContent = a.text;

            if (a.correction) {
                popFix.textContent = '→ ' + a.correction;
                popFix.style.display = '';
            } else {
                popFix.style.display = 'none';
            }

            if (a.comment) {
                popCmt.textContent = a.comment;
                popCmt.style.display = '';
            } else {
                popCmt.style.display = 'none';
            }

            popBy.textContent = a.by === 'ai' ? 'Marked automatically' : 'Marked by a teacher';

            pop.classList.add('show');

            var r = el.getBoundingClientRect();
            var pw = pop.offsetWidth;
            var ph = pop.offsetHeight;

            var left = window.scrollX + r.left + (r.width / 2) - (pw / 2);
            var top = window.scrollY + r.top - ph - 8;

            if (r.top - ph - 8 < 8) {
                top = window.scrollY + r.bottom + 8;
            }

            var min = window.scrollX + 8;
            var max = window.scrollX + document.documentElement.clientWidth - pw - 8;

            if (left < min) left = min;
            if (left > max) left = max;

            pop.style.left = left + 'px';
            pop.style.top = top + 'px';

            el.classList.add('active');
        }

        function hidePop() {
            pop.classList.remove('show');

            document.querySelectorAll('mark.ann.active').forEach(function(el) {
                el.classList.remove('active');
            });

            hovering = null;
        }

        function scheduleHide() {
            clearTimeout(hideTimer);
            hideTimer = setTimeout(hidePop, 220);
        }

        document.addEventListener('mouseover', function(e) {
            if (modal.classList.contains('open')) return;

            var el = e.target.closest ? e.target.closest('mark.ann') : null;

            if (el) {
                var pane = el.closest('.wr-answer[data-task]');
                if (!pane) return;

                clearTimeout(hideTimer);

                var mid = el.getAttribute('data-mid');

                if (hovering && hovering.mid === mid) return;

                hidePop();
                showPop(el, pane.getAttribute('data-task'), mid);
                return;
            }

            if (e.target.closest && e.target.closest('#wr-pop')) {
                clearTimeout(hideTimer);
                return;
            }

            if (hovering) scheduleHide();
        });

        pop.addEventListener('mouseleave', scheduleHide);

        window.addEventListener('scroll', function() {
            if (hovering) hidePop();
        }, true);

        document.getElementById('wr-pop-edit').addEventListener('click', function() {
            if (!hovering) return;

            var h = hovering;
            hidePop();
            openEditor(h.task, h.mid);
        });

        document.getElementById('wr-pop-del').addEventListener('click', function() {
            if (!hovering) return;

            var i = findById(hovering.task, hovering.mid);

            if (i !== -1) {
                unhighlight(hovering.mid);
                state[hovering.task].splice(i, 1);
                refresh();
            }

            hidePop();
        });

        /* ── Modal ── */
        function paintSwatch() {
            var opt = elCat.options[elCat.selectedIndex];
            elSwatch.style.background = opt ? opt.getAttribute('data-color') : '#c58a8a';
        }

        elCat.addEventListener('change', paintSwatch);

        function openModal() {
            hidePop();
            modal.classList.add('open');
            setTimeout(function() {
                elCat.focus();
            }, 30);
        }

        function closeModal() {
            modal.classList.remove('open');
            editing = null;

            document.querySelectorAll('mark.ann.active').forEach(function(el) {
                el.classList.remove('active');
            });

            // Must happen here: a live selection would otherwise re-trigger
            // the add flow on the very mouseup that closed this modal.
            clearSelection();
        }

        document.addEventListener('click', function(e) {
            if (e.target.closest && e.target.closest('[data-close]')) {
                closeModal();
            }
        });

        modal.addEventListener('mousedown', function(e) {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.classList.contains('open')) {
                hidePop();
                return;
            }

            if (!modal.classList.contains('open')) return;

            if (e.key === 'Escape') {
                closeModal();
                return;
            }

            if (e.key === 'Enter' && e.target.tagName !== 'SELECT') {
                e.preventDefault();
                elSave.click();
            }
        });

        /* ── Selecting text opens the modal in add mode ──
           Single source of truth — see the file-level comment at the top for
           why this avoids the old "select 2-3 times" problem. */
        var isSelecting = false;
        var busy = false;

        function trySelection(e) {
            if (busy) return;
            if (modal.classList.contains('open')) return;
            if (e && e.target && e.target.closest && (e.target.closest('.wr-modal') || e.target.closest(
                    '#wr-pop'))) return;

            busy = true;

            // Two frames so the browser has fully committed the selection —
            // Range boundaries can still be mid-update on the very first
            // click otherwise.
            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    tryOpenAddModal(e);
                    busy = false;
                });
            });
        }

        function tryOpenAddModal(e) {
            var sel = window.getSelection();
            if (!sel || sel.isCollapsed || sel.rangeCount === 0) return;

            var range = sel.getRangeAt(0);

            var txt = sel.toString().replace(/[ \t]+/g, ' ').trim();
            if (!txt) return;

            var startEl = range.startContainer.nodeType === 3 ? range.startContainer.parentElement : range
                .startContainer;
            var pane = startEl && startEl.closest ? startEl.closest('.wr-answer[data-task]') : null;
            if (!pane) return;

            // Whole-range overlap check — not just the anchor point — so
            // selecting the gap between two marks never silently fails.
            if (rangeOverlapsExistingMark(range, pane)) return;

            editing = {
                mode: 'add',
                task: pane.getAttribute('data-task'),
                text: txt,
                range: range.cloneRange()
            };

            elTitle.textContent = 'Add a mark';
            elSub.textContent = 'Task ' + editing.task;
            elQuote.textContent = txt;
            elCat.selectedIndex = 0;
            elFix.value = '';
            elCmt.value = '';
            elBy.textContent = '';
            elDel.style.display = 'none';
            elSave.textContent = 'Add mark';

            paintSwatch();
            openModal();
        }

        document.addEventListener('mousedown', function(e) {
            if (e.target.closest && (e.target.closest('.wr-modal') || e.target.closest('#wr-pop'))) return;
            isSelecting = true;
        });

        document.addEventListener('mouseup', function(e) {
            isSelecting = false;
            trySelection(e);
        });

        // Fallback only — and only once the drag has actually ended, so it
        // never competes with mouseup for the same selection.
        var selChangeTimer = null;
        document.addEventListener('selectionchange', function() {
            if (isSelecting) return;
            if (modal.classList.contains('open')) return;

            clearTimeout(selChangeTimer);
            selChangeTimer = setTimeout(function() {
                if (isSelecting || busy) return;

                var sel = window.getSelection();
                if (!sel || sel.isCollapsed || sel.rangeCount === 0) return;

                var range = sel.getRangeAt(0);
                var startEl = range.startContainer.nodeType === 3 ? range.startContainer.parentElement : range
                    .startContainer;

                trySelection({
                    target: startEl
                });
            }, 350);
        });

        /* ── Clicking a highlight opens the modal in edit mode ── */
        document.addEventListener('click', function(e) {
            var el = e.target.closest ? e.target.closest('mark.ann') : null;
            if (!el) return;

            var pane = el.closest('.wr-answer[data-task]');
            if (!pane) return;

            openEditor(pane.getAttribute('data-task'), el.getAttribute('data-mid'));
        });

        function openEditor(task, mid) {
            var i = findById(task, mid);
            if (i === -1) return;

            var a = state[task][i];

            editing = {
                mode: 'edit',
                task: task,
                mid: mid
            };

            elTitle.textContent = 'Edit this mark';
            elSub.textContent = 'Task ' + task;
            elQuote.textContent = a.text;

            for (var j = 0; j < elCat.options.length; j++) {
                if (elCat.options[j].value === a.code) {
                    elCat.selectedIndex = j;
                    break;
                }
            }

            elFix.value = a.correction || '';
            elCmt.value = a.comment || '';
            elBy.textContent = a.by === 'ai' ? 'Marked automatically' : 'Marked by a teacher';
            elDel.style.display = '';
            elSave.textContent = 'Save changes';

            paintSwatch();
            openModal();
        }

        /* ── Save (add or edit) ── */
        elSave.addEventListener('click', function() {
            if (!editing) return;

            var code = elCat.value;
            var meta = catOf(code);
            var task = editing.task;

            if (editing.mode === 'add') {
                var mid = 'new-' + nextId++;

                var mark = {
                    _mid: mid,
                    text: editing.text,
                    code: code,
                    meaning: meta.label,
                    color: meta.color,
                    correction: elFix.value.trim(),
                    comment: elCmt.value.trim(),
                    matched: true,
                    by: 'teacher'
                };

                state[task].push(mark);

                // Painted from the stored Range directly — no text
                // re-search, so it always lands exactly where selected.
                if (editing.range) {
                    wrapRangeWithMark(editing.range, mid, meta.color);
                }
            } else {
                var i = findById(task, editing.mid);

                if (i !== -1) {
                    var a = state[task][i];

                    a.code = code;
                    a.meaning = meta.label;
                    a.color = meta.color;
                    a.correction = elFix.value.trim();
                    a.comment = elCmt.value.trim();

                    repaintMark(a);
                }
            }

            refresh();
            closeModal();
        });

        /* ── Remove from the modal ── */
        elDel.addEventListener('click', function() {
            if (!editing || editing.mode !== 'edit') return;

            var i = findById(editing.task, editing.mid);

            if (i !== -1) {
                unhighlight(editing.mid);
                state[editing.task].splice(i, 1);
            }

            refresh();
            closeModal();
        });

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