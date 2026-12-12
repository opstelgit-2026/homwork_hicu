<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $student->email ?? 'Student' }} — Writing Result</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 26px 30px 60px;
            background: #f4f5fa;
            font-family: 'DM Sans', Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #1f2937;
        }

        .sheet {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ── Toolbar (screen only) ── */
        .bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            max-width: 1100px;
            margin: 0 auto 18px;
        }

        .bar-note {
            font-size: 12.5px;
            color: #6b7280;
        }

        .bar-btns {
            display: flex;
            gap: 9px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 8px;
            padding: 9px 18px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #d7dcfb;
            background: #fff;
            color: #4a5bd4;
        }

        .btn.primary {
            background: #4a5bd4;
            color: #fff;
            border-color: #4a5bd4;
        }

        .btn:hover {
            opacity: .9;
        }

        .btn:disabled {
            opacity: .55;
            cursor: wait;
        }

        /* ── Header ── */
        .badge {
            display: block;
            width: fit-content;
            margin: 0 auto 9px;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 3px 10px;
            border-radius: 6px;
        }

        h1 {
            font-size: 26px;
            font-weight: 500;
            color: #111827;
            margin: 0 0 8px;
        }

        .meta {
            font-size: 12px;
            color: #6b7280;
            line-height: 1.9;
            margin-bottom: 20px;
        }

        .meta strong {
            color: #111827;
            font-weight: 600;
        }

        /* ── Card ── */
        .card {
            background: #fff;
            border: 1px solid #e9e9f2;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 16px;
        }

        .card-head {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 15px;
            padding-bottom: 9px;
            border-bottom: 1px solid #f3f4f6;
        }

        /* ── Scores ── */
        .scores {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .score {
            flex: 1;
            min-width: 140px;
        }

        .score-label {
            font-size: 11.5px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .score-box {
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            padding: 9px 6px;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            color: #4a5bd4;
        }

        .score-box.overall {
            background: #eef1ff;
            border-color: #d7dcfb;
        }

        .score-box.blank {
            color: #9ca3af;
            font-weight: 400;
        }

        .note {
            font-size: 11.5px;
            line-height: 1.65;
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 7px;
            padding: 9px 12px;
            margin-top: 13px;
        }

        .note.danger {
            color: #991b1b;
            background: #fef2f2;
            border-color: #fecaca;
        }

        /* ── Feedback ── */
        .two {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .two>div {
            flex: 1;
            min-width: 240px;
        }

        .fb-label {
            font-size: 11.5px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .fb-box {
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            padding: 11px 13px;
            font-size: 12.5px;
            line-height: 1.7;
            color: #374151;
            white-space: pre-wrap;
        }

        .fb-box.empty {
            color: #9ca3af;
            font-style: italic;
        }

        /* ── Badges ── */
        .err-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 18px;
            color: #fff;
            font-size: 11.5px;
            font-weight: 600;
            margin: 0 7px 7px 0;
        }

        .legend {
            margin-top: 7px;
            font-size: 11px;
            color: #6b7280;
        }

        .legend span {
            margin-right: 14px;
            white-space: nowrap;
        }

        .legend i {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 3px;
            margin-right: 4px;
        }

        /* ── Task ── */
        .task {
            background: #fff;
            border: 1px solid #e9e9f2;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .task-head {
            font-size: 13px;
            font-weight: 700;
            color: #1d4ed8;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 18px;
        }

        .task-cols {
            display: flex;
        }

        .task-q {
            width: 44%;
            padding: 18px 20px;
            border-right: 1px solid #eceaf3;
        }

        .task-a {
            width: 56%;
            padding: 18px 20px;
        }

        .q-title {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .q-text {
            font-size: 12.5px;
            color: #374151;
            line-height: 1.65;
            margin-bottom: 9px;
        }

        .q-req {
            font-size: 12.5px;
            color: #111827;
            font-weight: 600;
        }

        .q-img {
            width: 100%;
            margin-top: 11px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
        }

        .answer {
            font-size: 13px;
            color: #111827;
            line-height: 2.05;
            word-wrap: break-word;
            /* Positioning context for .hl-overlay below. z-index: 0 forces
               .answer to open its own stacking context, so the overlay's
               z-index: -1 only tucks it behind THIS answer's text, not
               behind the whole page. */
            position: relative;
            z-index: 0;
        }

        .answer mark.ann {
            padding: 1px 3px;
            border-radius: 3px;
            color: #fff;
            /* One <mark> covers the whole matched phrase (including the
               spaces between its words), so the highlight reads as one
               continuous block instead of separate word chips with gaps.
               box-decoration-break: clone makes each wrapped line get its
               own neat background/radius when the phrase happens to cross
               a line break, instead of one clipped full-width rectangle —
               this works in real browsers, but html2canvas (used for the
               PDF export) does not implement box-decoration-break at all,
               so it paints one bounding box for the whole <mark> instead of
               one per line, which is what corrupts the highlight in the
               downloaded PDF. Before capture, savePdf() measures each
               mark's real per-line rects with getClientRects() and paints
               them as plain .hl-rect divs instead (see .hl-overlay below),
               which html2canvas renders correctly since they're simple,
               single-line, non-wrapping boxes. */
            box-decoration-break: clone;
            -webkit-box-decoration-break: clone;
            display: inline;
            line-height: 1.9;
        }

        .hl-overlay {
            /* Injected into .answer only for the duration of the PDF
               capture (see preparePdfHighlights() below) and removed right
               after — never present during normal browsing or print. */
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }

        .hl-overlay .hl-rect {
            position: absolute;
            border-radius: 3px;
        }

        .total {
            margin-top: 15px;
            padding-top: 11px;
            border-top: 1px solid #eceaf3;
            font-size: 12.5px;
            font-weight: 700;
            color: #111827;
        }

        .sub-head {
            font-size: 10.5px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin: 16px 0 9px;
        }

        .row-item {
            padding: 7px 0;
            border-bottom: 1px solid #f3f4f6;
            font-size: 12px;
            line-height: 1.6;
        }

        .row-item:last-child {
            border-bottom: none;
        }

        .dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 3px;
            margin-right: 6px;
        }

        .w-text {
            font-weight: 600;
            color: #111827;
        }

        .w-fix {
            color: #047857;
            font-weight: 600;
        }

        .w-reason {
            color: #4b5563;
        }

        .w-code {
            color: #9ca3af;
            font-size: 11px;
        }

        .chk-tag {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .04em;
            padding: 2px 7px;
            border-radius: 4px;
            margin-right: 6px;
        }

        .chk-tag.matches {
            background: #d1fae5;
            color: #065f46;
        }

        .chk-tag.wrong {
            background: #fee2e2;
            color: #991b1b;
        }

        .chk-tag.unclear {
            background: #fef3c7;
            color: #92400e;
        }

        .chk-says {
            color: #4b5563;
            font-size: 11.5px;
        }

        .ovw {
            margin-top: 13px;
            padding: 10px 13px;
            border-radius: 7px;
            font-size: 12px;
            line-height: 1.65;
        }

        .ovw.ok {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .ovw.bad {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .unmarked {
            font-size: 11.5px;
            line-height: 1.7;
            color: #6b7280;
            background: #f9fafb;
            border: 1px dashed #e5e7eb;
            border-radius: 7px;
            padding: 10px 12px;
            margin-bottom: 13px;
        }

        .empty {
            text-align: center;
            color: #9ca3af;
            font-size: 12.5px;
            padding: 34px 0;
        }

        /* ── PDF capture mode ──
           html2canvas photographs the live DOM at one fixed viewport width, so
           body and sheet are pinned to exactly that width with no auto margins:
           any mismatch between the two shifts the content sideways and clips
           one edge. The PDF page is then sized from this same width instead of
           being forced to A4, and the PDF margin is zero (the sheet carries
           its own padding), so the capture lands flush with no cut edges and
           no stray gap on either side. */
        body.pdf-mode {
            background: #fff;
            margin: 0;
            padding: 0;
            width: 1100px;
            text-align: left;
        }

        body.pdf-mode .sheet {
            max-width: none;
            width: 1100px;
            margin: 0;
            padding: 34px 38px 40px;
            text-align: left;
        }

        body.pdf-mode .badge,
        body.pdf-mode h1,
        body.pdf-mode .meta {
            text-align: left;
        }

        body.pdf-mode .no-print {
            display: none !important;
        }

        /* Two columns must stay side by side at capture width. */
        body.pdf-mode .task-cols {
            display: flex;
        }

        body.pdf-mode .task-q {
            width: 44%;
        }

        body.pdf-mode .task-a {
            width: 56%;
        }

        body.pdf-mode .two>div {
            min-width: 0;
        }

        /* ── Print (manual Ctrl+P fallback) ── */
        @media print {
            body {
                background: #fff;
                padding: 0;
                font-size: 11.5px;
            }

            .sheet {
                max-width: none;
            }

            .no-print {
                display: none !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .card,
            .task {
                break-inside: avoid;
                page-break-inside: avoid;
                border-color: #ddd;
            }

            .row-item {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            h1 {
                font-size: 21px;
            }

            .answer {
                font-size: 11.5px;
                line-height: 1.9;
            }

            .q-img {
                max-height: 210px;
                width: auto;
            }
        }
    </style>
</head>

<body>

    @php
        $decode = function ($v) {
            if (is_array($v)) {
                return $v;
            }
            $d = json_decode((string) $v, true);
            return is_array($d) ? $d : [];
        };

        /**
         * Highlights the script and returns the matching "why" list alongside it.
         * Each matched span is wrapped in a single <mark> covering the whole
         * phrase (spaces included), so the highlight renders as one continuous
         * block instead of separate per-word chips with visible gaps between
         * them. box-decoration-break: clone still takes care of phrases that
         * happen to wrap onto a second line — each line gets its own neat
         * background instead of one clipped full-width rectangle.
         *
         * The marks come in as a ready list rather than the raw feedback blob,
         * so the teacher's edited set and the automatic set both print through
         * exactly the same path.
         */
        $markScript = function ($essay, array $anns) {
            $essay = (string) $essay;

            if (trim($essay) === '') {
                return ['html' => '', 'notes' => []];
            }

            if (!count($anns)) {
                return ['html' => nl2br(e($essay)), 'notes' => []];
            }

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

            // Two different annotations that sit back-to-back in the essay (only
            // whitespace between them, same color) each get their own <mark>,
            // and mark's own left/right padding then shows up as a thin gap
            // between them even though nothing separates them in the text. Build
            // a second "draw" list that merges such touching, same-color ranges
            // into one continuous span so a single <mark> covers all of it —
            // the notes list below still walks the original, un-merged $ranges,
            // so every individual annotation is still reported separately.
            $draw = [];

            foreach ($ranges as $r) {
                $last = count($draw) ? $draw[count($draw) - 1] : null;

                if ($last) {
                    $gap = mb_substr($essay, $last['end'], $r['start'] - $last['end']);
                    $lastColor = $last['color'];
                    $thisColor = $r['note']['color'] ?? '#c58a8a';

                    if ($lastColor === $thisColor && trim($gap) === '') {
                        $draw[count($draw) - 1]['end'] = $r['start'] + $r['len'];
                        continue;
                    }
                }

                $draw[] = [
                    'start' => $r['start'],
                    'end' => $r['start'] + $r['len'],
                    'color' => $r['note']['color'] ?? '#c58a8a',
                ];
            }

            $html = '';
            $cursor = 0;
            $notes = [];

            foreach ($draw as $d) {
                if ($d['start'] > $cursor) {
                    $html .= e(mb_substr($essay, $cursor, $d['start'] - $cursor));
                }

                // Whole merged span in one <mark> — spaces between its words (and
                // between two touching annotations) stay inside the tag, so the
                // highlight is one continuous block with no internal gap.
                //
                // Except across a line break: if the matched span happens to
                // include a \n (e.g. an annotation whose text ran up to and
                // included the blank line between paragraphs), that \n must
                // stay OUTSIDE any <mark>. nl2br() runs once, after this whole
                // string is built, and just inserts a <br> right before every
                // \n wherever it finds one — including inside a <mark>, which
                // paints a highlighted empty line (a thin colour bar) at every
                // paragraph break. Splitting on "\n" here and re-opening a
                // fresh <mark> per line keeps every line break plain.
                $matchedText = mb_substr($essay, $d['start'], $d['end'] - $d['start']);
                $lines = explode("\n", $matchedText);
                $lineHtml = [];

                foreach ($lines as $line) {
                    // trim(), not a plain '' check: a Windows-style \r\n break
                    // leaves a lone "\r" on one side after splitting on "\n"
                    // alone — that's not an empty string, so the old exact-''
                    // check still wrapped it in a <mark>, and that invisible
                    // character's own padding painted the thin colour sliver.
                    // Any whitespace-only line (a bare \r, stray spaces/tabs)
                    // must be skipped the same way a truly empty line is.
                    $lineHtml[] =
                        trim($line) === ''
                            ? e($line)
                            : '<mark class="ann" style="background:' . e($d['color']) . '">' . e($line) . '</mark>';
                }

                $html .= implode("\n", $lineHtml);

                $cursor = $d['end'];
            }

            foreach ($ranges as $r) {
                $note = $r['note'];
                $note['in_text'] = true;
                $notes[] = $note;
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

        $q = $question;
        $t1 = $decode($test->part_one_feedback ?? null);
        $t2 = $decode($test->part_two_feedback ?? null);

        $categories = $categories ?? [];

        $raw_fb = $test->feedback ?? null;
        $tfb = json_decode((string) $raw_fb, true);

        if (!is_array($tfb)) {
            $tfb = ['task1' => (string) $raw_fb, 'task2' => '', 't1_band' => null, 't2_band' => null];
        }

        $tfb['task1'] = (string) ($tfb['task1'] ?? '');
        $tfb['task2'] = (string) ($tfb['task2'] ?? '');
        $tfb['t1_band'] = $tfb['t1_band'] ?? null;
        $tfb['t2_band'] = $tfb['t2_band'] ?? null;

        /**
         * Once the teacher has saved a marking, their list is the whole list —
         * it already contains whichever automatic marks they chose to keep. Until
         * then the automatic marks are printed as they came back from the marker.
         */
        $normalise = function (array $rows, string $default_src) use ($categories) {
            $out = [];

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
            ? $normalise($tfb['t1_annotations'], 'teacher')
            : $normalise((array) ($t1['annotations'] ?? []), 'ai');

        $t2_anns = $t2_saved
            ? $normalise($tfb['t2_annotations'], 'teacher')
            : $normalise((array) ($t2['annotations'] ?? []), 'ai');

        // The summary is counted from the marks that are actually on this sheet,
        // so whatever the teacher added or removed is what the student sees.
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

        $t1_band = $tfb['t1_band'] ?? ($test->part_one_band ?? null);
        $t2_band = $tfb['t2_band'] ?? ($test->part_two_band ?? null);
        $ov_band = $test->teachers_overall_brand ?? ($test->overall_band ?? null);

        $day_label = $day_name->name ?? ($day_name->day_name ?? ($day_name->title ?? ($test->day_id ?? '—')));

        $student_batch = $student ? DB::table('batches')->where('id', $student->batch)->first() : null;

        $t1imgs = $q ? $decode($q->task1_images) : [];
        $t2imgs = $q ? $decode($q->task2_images) : [];

        $chart_checks = (array) ($t1['chart_check'] ?? []);
        $overview_ok = $t1['overview_ok'] ?? null;
        $overview_txt = trim((string) ($t1['overview_note'] ?? ''));
        $has_chart = $t1['has_chart'] ?? null;
        $chart_read = $t1['chart_read'] ?? null;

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
                    : 'No band yet — the automatic marking did not finish, so no score was produced. This is not a zero.';
        }

        $whyUnmarked = function ($essay, array $feedback, array $anns, bool $saved, int $taskNum) use ($status) {
            if (trim((string) $essay) === '') {
                return null;
            }

            if (count($anns)) {
                return null;
            }

            if ($saved) {
                return "Task {$taskNum} was reviewed by the teacher and no errors were marked, so there are no highlights.";
            }

            if (!count($feedback)) {
                return in_array($status, ['partial', 'failed'], true)
                    ? "Task {$taskNum} was not marked — the automatic marker did not return a result for this task, most often because the service timed out or was rate-limited. That is why there are no highlights and no Task {$taskNum} band; it is not a zero."
                    : "Task {$taskNum} has not been marked yet, so there are no highlights and no Task {$taskNum} band. This is not a zero.";
            }

            return "Task {$taskNum} was marked and no individual errors were found, so there are no highlights. The band scores above still apply.";
        };

        $t1_why = $whyUnmarked($test->part_one_attempted ?? '', $t1, $t1_anns, $t1_saved, 1);
        $t2_why = $whyUnmarked($test->part_two_attempted ?? '', $t2, $t2_anns, $t2_saved, 2);
    @endphp

    {{-- ══════════ TOOLBAR (screen only) ══════════ --}}


    <div class="sheet">


        <div class="badge">Writing Result</div>

        <div class="meta">
            <strong>Name:</strong> {{ $student->name ?? '—' }} &nbsp;·&nbsp;
            <strong>Email:</strong> {{ $student->email ?? '—' }} &nbsp;·&nbsp;
            <strong>Attempted:</strong> {{ \Carbon\Carbon::parse($test->created_at)->format('M d, Y') }}
            &nbsp;·&nbsp;
            <strong>Day:</strong> {{ $day_label }} &nbsp;·&nbsp;
            <strong>Batch:</strong> {{ $student_batch ? $student_batch->name : '—' }} &nbsp;·&nbsp;
            <strong>Type:</strong> {{ $test->module_type_name ?? '—' }} &nbsp;·&nbsp;
            <strong>Checked by:</strong> {{ $checker->name ?? 'Not yet checked' }}
        </div>

        {{-- ══════════ SCORE & FEEDBACK ══════════ --}}
        <div class="card">
            <div class="card-head">Score &amp; Feedback</div>

            <div class="scores">
                <div class="score">
                    <div class="score-label">Task 1 Score</div>
                    <div class="score-box {{ $t1_band === null ? 'blank' : '' }}">{{ $t1_band ?? '—' }}</div>
                </div>
                <div class="score">
                    <div class="score-label">Task 2 Score</div>
                    <div class="score-box {{ $t2_band === null ? 'blank' : '' }}">{{ $t2_band ?? '—' }}</div>
                </div>
                <div class="score">
                    <div class="score-label">Overall Band</div>
                    <div class="score-box overall {{ $ov_band === null ? 'blank' : '' }}">{{ $ov_band ?? '—' }}</div>
                </div>
            </div>


            {{-- @if ($band_note)
                <div class="note">{{ $band_note }}</div>
            @endif

            @foreach ([1 => $rel1, 2 => $rel2] as $tno => $rel)
                @if (isset($rel_labels[$rel]))
                    <div class="note danger">
                        <strong>Task {{ $tno }}:</strong> {{ $rel_labels[$rel] }}
                        {{ $tno === 1 ? $t1['relevance_note'] ?? '' : $t2['relevance_note'] ?? '' }}
                        It has still been marked in full, and the Task Achievement score reflects this.
                    </div>
                @endif
            @endforeach --}}

            <div class="two">
                <div>
                    <div class="fb-label">Task 1 — Teacher Feedback</div>
                    <div class="fb-box {{ trim($tfb['task1']) === '' ? 'empty' : '' }}">
                        {{ trim($tfb['task1']) !== '' ? $tfb['task1'] : 'Not yet reviewed by the teacher.' }}</div>
                </div>
                <div>
                    <div class="fb-label">Task 2 — Teacher Feedback</div>
                    <div class="fb-box {{ trim($tfb['task2']) === '' ? 'empty' : '' }}">
                        {{ trim($tfb['task2']) !== '' ? $tfb['task2'] : 'Not yet reviewed by the teacher.' }}</div>
                </div>
            </div>
        </div>

        {{-- ══════════ ERROR SUMMARY ══════════ --}}
        @if (($error_summary['total'] ?? 0) > 0 || ($error_summary['good_points'] ?? 0) > 0)
            <div class="card">
                <div class="card-head">Error Summary</div>

                @foreach ($error_summary['categories'] as $cat)
                    <span class="err-badge" style="background: {{ $cat['color'] }};">{{ $cat['label'] }}:
                        {{ $cat['count'] }}</span>
                @endforeach

                @if (($error_summary['good_points'] ?? 0) > 0 && isset($categories['good']))
                    <span class="err-badge"
                        style="background: {{ $categories['good']['color'] }}; color:#0f3b2b;">{{ $categories['good']['label'] }}:
                        {{ $error_summary['good_points'] }}</span>
                @endif

                <div class="legend">
                    @foreach ($categories as $meta)
                        <span><i style="background: {{ $meta['color'] }}"></i>{{ $meta['label'] }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ══════════ TASK 1 ══════════ --}}
        <div class="task">
            <div class="task-head">Task 1</div>
            <div class="task-cols">
                <div class="task-q">
                    @if ($q)
                        <div class="q-title">{!! nl2br(e($q->task1_instruction ?? '')) !!}</div>
                        @if ($q->task1_give_reasons)
                            <div class="q-text">{{ $q->task1_give_reasons }}</div>
                        @endif
                        <div class="q-req">{{ $q->task1_word_req ?? 'You should write at least 150 words.' }}</div>

                        @foreach ($t1imgs as $img)
                            @if (file_exists(public_path('writing/task1/' . basename($img))))
                                <img class="q-img" src="{{ asset('/public/writing/task1/' . basename($img)) }}"
                                    alt="Task 1 image" crossorigin="anonymous">
                            @endif
                        @endforeach
                    @else
                        <div class="q-text">Question not available.</div>
                    @endif
                </div>

                <div class="task-a">
                    @if (!empty($test->part_one_attempted))
                        @if ($t1_why)
                            <div class="unmarked">{{ $t1_why }}</div>
                        @endif

                        <div class="answer">{!! $m1['html'] !!}</div>

                        <div class="total">Total Words: {{ $test->part_one_word_count ?? 0 }}</div>

                        @if ($has_chart && $chart_read === false)
                            <div class="unmarked" style="margin-top:13px;">
                                The chart image could not be read, so the figures in this answer were not checked
                                against it.
                            </div>
                        @endif

                        {{-- @if (count($chart_checks))
                        <div class="sub-head">Figures checked against the chart</div>
                        @foreach ($chart_checks as $c)
                            <div class="row-item">
                                <span class="chk-tag {{ $c['verdict'] }}">{{ $c['verdict'] === 'matches' ? 'CORRECT' : ($c['verdict'] === 'wrong' ? 'WRONG' : 'UNCLEAR') }}</span>
                                <span class="w-text">{{ $c['claim'] }}</span>
                                @if ($c['chart'] !== '')
                                    <div class="chk-says">Chart shows: {{ $c['chart'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    @if ($overview_txt !== '')
                        <div class="ovw {{ $overview_ok ? 'ok' : 'bad' }}">
                            <strong>{{ $overview_ok ? 'Overview present' : 'Overview missing or weak' }} —</strong>
                            {{ $overview_txt }}
                        </div>
                    @endif --}}
                    @else
                        <div class="empty">No answer submitted</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ══════════ TASK 2 ══════════ --}}
        <div class="task">
            <div class="task-head">Task 2</div>
            <div class="task-cols">
                <div class="task-q">
                    @if ($q)
                        @if ($q->task2_topic_note)
                            <div class="q-title">{!! nl2br(e($q->task2_topic_note)) !!}</div>
                        @endif
                        <div class="q-title">{!! nl2br(e($q->task2_instruction ?? '')) !!}</div>
                        @if ($q->task2_give_reasons)
                            <div class="q-text">{{ $q->task2_give_reasons }}</div>
                        @endif
                        <div class="q-req">{{ $q->task2_word_req ?? 'You should write at least 250 words.' }}</div>

                        @foreach ($t2imgs as $img)
                            @if (file_exists(public_path('writing/task2/' . basename($img))))
                                <img class="q-img" src="{{ asset('/public/writing/task2/' . basename($img)) }}"
                                    alt="Task 2 image" crossorigin="anonymous">
                            @endif
                        @endforeach
                    @else
                        <div class="q-text">Question not available.</div>
                    @endif
                </div>

                <div class="task-a">
                    @if (!empty($test->part_two_attempted))
                        @if ($t2_why)
                            <div class="unmarked">{{ $t2_why }}</div>
                        @endif

                        <div class="answer">{!! $m2['html'] !!}</div>

                        <div class="total">Total Words: {{ $test->part_two_word_count ?? 0 }}</div>
                    @else
                        <div class="empty">No answer submitted</div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        /* Writes the sheet straight to a PDF file — no print dialog at all.
                   html2pdf paints the DOM to a canvas and drops it into a jsPDF document,
                   so the highlight colours survive exactly as they look on screen. */

        /* One capture width drives everything: the CSS pins body and sheet to it,
           html2canvas photographs at it, and the PDF page is sized from it. Raise
           it for a wider page; the layout can never be clipped because the paper
           grows with the content instead of being forced to A4. */
        var CAPTURE_PX = 1100;

        /* html2canvas (what html2pdf uses under the hood) does not implement
           CSS box-decoration-break. A <mark> that wraps onto a second line, or
           one that got merged into a long multi-word span, renders fine in a
           real browser (clone gives each line its own background) but paints
           as ONE bounding box in html2canvas's output — which is exactly what
           was corrupting the highlights in the downloaded PDF even though the
           on-screen preview looked correct.

           Fix: right before capture, read each mark's REAL per-line boxes with
           the browser's own getClientRects() (one rect per visual line — this
           already accounts for box-decoration-break: clone, since that's a
           real, currently-rendered browser layout, not html2canvas's), and
           paint each of those boxes as its own plain, non-wrapping
           <div class="hl-rect">. html2canvas renders simple absolutely
           positioned solid-colour boxes correctly, so this sidesteps the
           unsupported CSS feature entirely. The marks' own backgrounds are
           hidden for the capture so they don't double-paint; everything is put
           back immediately after, so normal browsing/printing never sees this. */
        function preparePdfHighlights(sheet) {
            var state = [];

            sheet.querySelectorAll('.answer').forEach(function(answer) {
                var marks = answer.querySelectorAll('mark.ann');
                if (!marks.length) return;

                var overlay = document.createElement('div');
                overlay.className = 'hl-overlay';
                var answerRect = answer.getBoundingClientRect();
                var hidden = [];

                marks.forEach(function(mark) {
                    var color = mark.style.background;
                    var rects = mark.getClientRects();

                    for (var i = 0; i < rects.length; i++) {
                        var r = rects[i];
                        if (r.width <= 0 || r.height <= 0) continue;

                        var box = document.createElement('div');
                        box.className = 'hl-rect';
                        box.style.background = color;
                        box.style.left = (r.left - answerRect.left) + 'px';
                        box.style.top = (r.top - answerRect.top) + 'px';
                        box.style.width = r.width + 'px';
                        box.style.height = r.height + 'px';
                        overlay.appendChild(box);
                    }

                    hidden.push({
                        mark: mark,
                        background: mark.style.background
                    });
                    mark.style.background = 'transparent';
                });

                answer.insertBefore(overlay, answer.firstChild);
                state.push({
                    answer: answer,
                    overlay: overlay,
                    hidden: hidden
                });
            });

            return state;
        }

        function restorePdfHighlights(state) {
            state.forEach(function(item) {
                item.overlay.remove();
                item.hidden.forEach(function(h) {
                    h.mark.style.background = h.background;
                });
            });
        }
    </script>

</body>

</html>