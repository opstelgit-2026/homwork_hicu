<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Writing Test Result</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 24px;
        }

        .result-wrapper {
            max-width: 1100px;
            margin: auto;
            background: #ffffff;
            padding: 28px 36px;
            border-radius: 12px;
            border: 1px solid #e8eaed;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }

        /* Back Button */
        .top-bar {
            margin-bottom: 20px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            font-size: 13px;
            color: #555;
            background: #f1f3f6;
            padding: 6px 14px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            transition: background 0.15s;
        }

        .back-btn:hover {
            background: #e4e6ea;
        }

        /* Header */
        .official-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .sub-text {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 0;
        }

        .section-divider {
            border: none;
            border-top: 1px solid #eaecef;
            margin: 16px 0;
        }

        /* Candidate Info */
        .info-section {
            font-size: 14px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
        }

        .value {
            font-weight: 600;
            margin-top: 3px;
        }

        /* Summary */
        .summary-section {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin: 16px 0;
        }

        .summary-box {
            background: #f8f9fb;
            border-radius: 8px;
            padding: 14px 16px;
            text-align: center;
            border: 1px solid #eaecef;
        }

        .summary-box.headline {
            background: #1e293b;
            border-color: #1e293b;
        }

        .summary-box.headline .summary-value {
            color: #fff;
            font-size: 30px;
        }

        .summary-box.headline .summary-label {
            color: #b9c4d4;
        }

        .summary-value {
            font-size: 22px;
            font-weight: 600;
            color: #1e293b;
        }

        .summary-label {
            font-size: 12px;
            color: #777;
            margin-top: 4px;
        }

        .text-green {
            color: #1D9E75;
        }

        /* Table */
        .result-card {
            margin-top: 4px;
            overflow-x: auto;
        }

        .result-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            table-layout: fixed;
        }

        .result-table thead tr {
            background: #1e293b;
        }

        .result-table thead th {
            color: #fff;
            padding: 11px 14px;
            text-align: left;
            font-weight: 500;
            font-size: 12px;
            letter-spacing: 0.03em;
        }

        .result-table thead th:first-child {
            border-radius: 8px 0 0 0;
            width: 90px;
        }

        .result-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .result-table tbody tr {
            border-bottom: 1px solid #f0f2f4;
            vertical-align: top;
        }

        .result-table tbody tr:last-child {
            border-bottom: none;
        }

        .result-table tbody td {
            padding: 16px 14px;
            color: #2c3e50;
            line-height: 1.65;
        }

        .col-q {
            padding-top: 20px !important;
        }

        .task-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            background: #E6F1FB;
            color: #185FA5;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
            letter-spacing: 0.03em;
        }

        .time-note,
        .topic-note,
        .q-note {
            font-size: 14px;
            color: #666;
            margin-bottom: 6px;
        }

        .q-instruction {
            font-weight: 600;
            font-size: 14px;
            color: #1e293b;
            line-height: 1.6;
            margin-bottom: 6px;
        }

        .chart-img {
            display: block;
            max-width: 100%;
            height: auto;
            border-radius: 6px;
            border: 1px solid #e8eaed;
            margin-top: 10px;
        }

        .sa-para {
            font-size: 13px;
            color: #2c3e50;
            line-height: 1.75;
            margin-bottom: 10px;
        }

        .word-count-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            background: #EAF3DE;
            color: #3B6D11;
            padding: 4px 12px;
            border-radius: 20px;
            margin-top: 4px;
        }

        /* ═══════════ AI EVALUATION PANEL ═══════════ */
        .ai-panel {
            margin-top: 28px;
            background: #fff;
            border: 1px solid #e4eaf2;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .05);
        }

        .ai-panel-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 22px;
            border-bottom: 1px solid #e4eaf2;
            flex-wrap: wrap;
        }

        .ai-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #fdf1e0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ai-title {
            font-size: 13px;
            font-weight: 700;
            color: #b9770e;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .ai-meta {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .ai-chip {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 11px;
            border-radius: 20px;
            letter-spacing: .03em;
        }

        .chip-ok {
            background: #eaf6ef;
            color: #1e8e5a;
        }

        .chip-partial {
            background: #fef6e0;
            color: #b9770e;
        }

        .chip-failed {
            background: #fdecea;
            color: #c0392b;
        }

        .chip-skipped {
            background: #eef1f5;
            color: #667085;
        }

        .ai-date {
            font-size: 11px;
            color: #98a2b3;
        }

        /* Band strip */
        .band-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            padding: 18px 22px;
            background: #fafbfd;
            border-bottom: 1px solid #e4eaf2;
        }

        .band-card {
            background: #fff;
            border: 1px solid #e4eaf2;
            border-radius: 10px;
            padding: 14px 12px;
            text-align: center;
        }

        .band-card.primary {
            background: linear-gradient(135deg, #1e293b 0%, #334660 100%);
            border-color: #1e293b;
        }

        .band-card-label {
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #8a94a6;
            font-weight: 700;
        }

        .band-card.primary .band-card-label {
            color: #b9c4d4;
        }

        .band-card-value {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
            margin-top: 4px;
        }

        .band-card.primary .band-card-value {
            color: #fff;
            font-size: 34px;
        }

        .band-note {
            grid-column: 1 / -1;
            font-size: 11.5px;
            color: #8a94a6;
            text-align: center;
            margin-top: -2px;
        }

        /* Task block */
        .ai-body {
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .task-block-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1e293b;
            margin-bottom: 14px;
        }

        .task-block-title {
            font-size: 15px;
            font-weight: 700;
            color: #1a1a2e;
        }

        .task-block-band {
            margin-left: auto;
            font-size: 13px;
            font-weight: 700;
            background: #1e293b;
            color: #fff;
            padding: 4px 14px;
            border-radius: 20px;
        }

        .task-summary {
            font-size: 13px;
            font-style: italic;
            color: #475467;
            background: #f8fafc;
            border-left: 3px solid #b9770e;
            padding: 9px 13px;
            border-radius: 0 6px 6px 0;
            margin-bottom: 14px;
            line-height: 1.65;
        }

        /* Criterion cards */
        .crit-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .crit-card {
            border: 1px solid #e4eaf2;
            border-radius: 10px;
            padding: 12px 14px;
            background: #fff;
        }

        .crit-top {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
        }

        .crit-name {
            font-size: 11px;
            font-weight: 700;
            color: #667085;
            text-transform: uppercase;
            letter-spacing: .04em;
            line-height: 1.4;
        }

        .crit-score {
            font-size: 21px;
            font-weight: 700;
            line-height: 1;
            flex-shrink: 0;
        }

        .crit-bar-bg {
            height: 4px;
            background: #eef1f5;
            border-radius: 3px;
            overflow: hidden;
            margin: 8px 0 9px;
        }

        .crit-bar-fill {
            height: 100%;
            border-radius: 3px;
        }

        .crit-text {
            font-size: 12.5px;
            color: #475467;
            line-height: 1.68;
        }

        /* Detail blocks */
        .fb-block {
            margin-bottom: 14px;
        }

        .fb-block-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #1a1a2e;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .fb-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #b9770e;
            flex-shrink: 0;
        }

        .kp-item {
            background: #f2fbf6;
            border: 1px solid #cdeddc;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 7px;
        }

        .kp-sentence {
            font-size: 12.5px;
            color: #1a1a2e;
            font-style: italic;
            line-height: 1.6;
        }

        .kp-comment {
            font-size: 12.5px;
            color: #1e8e5a;
            margin-top: 5px;
            line-height: 1.6;
        }

        .fix-row {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            background: #fdf3f2;
            border: 1px solid #f7d4d0;
            border-radius: 8px;
            padding: 9px 12px;
            margin-bottom: 7px;
            font-size: 12.5px;
            line-height: 1.6;
        }

        .fix-wrong {
            color: #c0392b;
            text-decoration: line-through;
        }

        .fix-arrow {
            color: #98a2b3;
            flex-shrink: 0;
        }

        .fix-right {
            color: #1e8e5a;
            font-weight: 600;
        }

        .fix-rule {
            margin-left: auto;
            font-size: 10.5px;
            font-weight: 700;
            background: #fff;
            border: 1px solid #f7d4d0;
            color: #a04a3f;
            padding: 2px 9px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .plain-box {
            font-size: 12.5px;
            color: #475467;
            background: #f8fafc;
            border: 1px solid #e4eaf2;
            border-radius: 8px;
            padding: 10px 13px;
            line-height: 1.68;
        }

        .review-box {
            font-size: 13px;
            color: #2d3748;
            line-height: 1.75;
            padding: 12px 14px;
            background: #f8fafc;
            border: 1px solid #e4eaf2;
            border-left: 3px solid #b9770e;
            border-radius: 0 8px 8px 0;
        }

        .tips-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 12px 14px;
        }

        .tips-box ul {
            margin: 0;
            padding-left: 18px;
            font-size: 12.5px;
            color: #1e40af;
            line-height: 1.85;
        }

        .oc-box {
            font-size: 13px;
            color: #2d3748;
            line-height: 1.85;
            background: #f8fafc;
            border: 1px solid #e4eaf2;
            border-radius: 8px;
            padding: 13px 15px;
            white-space: pre-wrap;
        }

        .invalid-box {
            background: #fdecea;
            border: 1px solid #f5c6c2;
            color: #c0392b;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.65;
        }

        .empty-note {
            font-size: 12.5px;
            color: #98a2b3;
            font-style: italic;
        }

        /* Teacher feedback */
        .fb-panel {
            margin-top: 28px;
            background: #fff;
            border: 1px solid #e4eaf2;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .05);
        }

        .fb-panel-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 22px;
            border-bottom: 1px solid #e4eaf2;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .result-wrapper {
                box-shadow: none;
                margin: 0;
                max-width: 100%;
            }

            .top-bar,
            .no-print {
                display: none;
            }

            .ai-panel,
            .fb-panel {
                box-shadow: none;
                page-break-inside: avoid;
            }

            .task-block {
                page-break-inside: avoid;
            }
        }

        @media (max-width: 720px) {

            .summary-section,
            .band-strip,
            .crit-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="result-wrapper">

        <div class="top-bar no-print">
            <a href="{{ route('day_wise_result.day_wise') }}" class="back-btn">
                &#8592; Back to ALL Result List
            </a>
        </div>

        @if (!$writing_test_list)
            <p class="empty-note">No writing submission found for this student.</p>
        @else
            <div class="official-header">
                <div>
                    <p class="sub-text">International English Language Testing System</p>
                </div>
            </div>

            <hr class="section-divider">

            <div class="info-section">
                <div class="info-row">
                    <div class="info-item">
                        <span class="label">Candidate Name &amp; Email</span>
                        @php
                            $students = DB::table('users')->where('users.id', $writing_test_list->student_id)->first();
                        @endphp
                        <span class="value">{{ $student->name ?? '' }}</span>
                        <span class="value">{{ $student->email ?? '' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Day</span>
                        <span class="value" style="text-align:center;">
                            {{ isset($day_name->day) ? str_replace('Day', '', $day_name->day) : $writing_test_list->day_id ?? '-' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="label">Module Name</span>
                        <span class="value">{{ $writing_test_list->module_name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Module Type</span>
                        <span class="value">{{ $writing_test_list->module_type_name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Test Type</span>
                        <span class="value">Writing</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Attempted Date</span>
                        <span
                            class="value">{{ \Carbon\Carbon::parse($writing_test_list->created_at)->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            <hr class="section-divider">

            <div class="summary-section">
                <div class="summary-box headline">
                    <div class="summary-value">{{ $writing_test_list->overall_band ?? '—' }}</div>
                    <div class="summary-label">Overall Band</div>
                </div>
                <div class="summary-box">
                    <div class="summary-value">{{ $writing_test_list->part_one_band ?? '—' }}</div>
                    <div class="summary-label">Task 1 Band</div>
                </div>
                <div class="summary-box">
                    <div class="summary-value">{{ $writing_test_list->part_two_band ?? '—' }}</div>
                    <div class="summary-label">Task 2 Band</div>
                </div>
                <div class="summary-box">
                    <div class="summary-value text-green">
                        {{ ($writing_test_list->part_one_word_count ?? 0) + ($writing_test_list->part_two_word_count ?? 0) }}
                    </div>
                    <div class="summary-label">Total Words Written</div>
                </div>
            </div>

            <hr class="section-divider">

            <div class="result-card">
                <table class="result-table">
                    <colgroup>
                        <col class="col-q">
                        <col style="width:44%">
                        <col>
                    </colgroup>
                    <thead>
                        <tr>
                            <th></th>
                            <th>Questions</th>
                            <th>Attempt Answer</th>
                        </tr>
                    </thead>
                    <tbody>

                        {{-- Task 1 --}}
                        <tr>
                            <td class="col-q">
                                <span class="task-badge">{{ $writing_question_list->task1_title ?? 'Task 1' }}</span>
                            </td>
                            <td>
                                <p class="time-note">{{ $writing_question_list->task1_time_note ?? '' }}</p>
                                <p class="q-instruction">{{ $writing_question_list->task1_instruction ?? '' }}</p>
                                <p class="q-note">{{ $writing_question_list->task1_word_req ?? '' }}</p>
                                @php $task1Images = json_decode($writing_question_list->task1_images ?? '', true) ?? []; @endphp
                                @foreach ($task1Images as $image)
                                    <img class="chart-img"
                                        src="{{ asset('/public/writing/task1/' . basename($image)) }}"
                                        alt="Task 1 Image">
                                @endforeach
                            </td>
                            <td>
                                @php
                                    $paragraphs = $writing_test_list->part_one_attempted ?? '';
                                    $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z])/', $paragraphs);
                                    $chunks = array_chunk($sentences, 3);
                                @endphp
                                @foreach ($chunks as $chunk)
                                    <p class="sa-para">{{ implode(' ', $chunk) }}</p>
                                @endforeach
                                <div class="word-count-chip">
                                    Total Words: {{ $writing_test_list->part_one_word_count ?? 0 }}
                                </div>
                            </td>
                        </tr>

                        {{-- Task 2 --}}
                        <tr>
                            <td class="col-q">
                                <span class="task-badge">{{ $writing_question_list->task2_title ?? 'Task 2' }}</span>
                            </td>
                            <td>
                                <p class="time-note">{{ $writing_question_list->task2_time_note ?? '' }}</p>
                                @if (!empty($writing_question_list->task2_topic_note))
                                    <p class="topic-note">{{ $writing_question_list->task2_topic_note }}</p>
                                @endif
                                <p class="q-instruction">{{ $writing_question_list->task2_instruction ?? '' }}</p>
                                @if (!empty($writing_question_list->task2_give_reasons))
                                    <p class="q-note">{{ $writing_question_list->task2_give_reasons }}</p>
                                @endif
                                <p class="q-note">{{ $writing_question_list->task2_word_req ?? '' }}</p>
                                @php $task2Images = json_decode($writing_question_list->task2_images ?? '', true) ?? []; @endphp
                                @foreach ($task2Images as $image)
                                    <img class="chart-img"
                                        src="{{ asset('/public/writing/task2/' . basename($image)) }}"
                                        alt="Task 2 Image">
                                @endforeach
                            </td>
                            <td>
                                @php
                                    $paragraphs = $writing_test_list->part_two_attempted ?? '';
                                    $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z])/', $paragraphs);
                                    $chunks = array_chunk($sentences, 3);
                                @endphp
                                @foreach ($chunks as $chunk)
                                    <p class="sa-para">{{ implode(' ', $chunk) }}</p>
                                @endforeach
                                <div class="word-count-chip">
                                    Total Words: {{ $writing_test_list->part_two_word_count ?? 0 }}
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>


            {{-- ═══════════════════ AI EVALUATION ═══════════════════ --}}
            @php
                // The column may already be array-cast on the model, or still be a JSON string.
                $decodeFb = function ($value) {
                    if (is_array($value)) {
                        return $value;
                    }
                    if (blank($value)) {
                        return null;
                    }
                    $decoded = json_decode($value, true);
                    return is_array($decoded) ? $decoded : null;
                };

                $p1fb = $decodeFb($writing_test_list->part_one_feedback ?? null);
                $p2fb = $decodeFb($writing_test_list->part_two_feedback ?? null);

                $criteriaLabels = [
                    'ta' => 'Task Achievement',
                    'cc' => 'Coherence & Cohesion',
                    'lr' => 'Lexical Resource',
                    'gra' => 'Grammatical Range & Accuracy',
                ];

                $scoreColour = function ($score) {
                    $score = (float) $score;
                    if ($score <= 0) {
                        return ['text' => '#98a2b3', 'bar' => '#d0d5dd'];
                    }
                    if ($score < 5.5) {
                        return ['text' => '#c0392b', 'bar' => '#e07a70'];
                    }
                    if ($score < 7) {
                        return ['text' => '#b9770e', 'bar' => '#e0aa4f'];
                    }
                    return ['text' => '#1e8e5a', 'bar' => '#5cc394'];
                };

                // Drop no-op corrections the model sometimes emits (error === fix).
                $realErrors = function ($errors) {
                    return collect($errors ?? [])
                        ->filter(function ($e) {
                            $wrong = trim((string) ($e['error'] ?? ''));
                            $fix = trim((string) ($e['fix'] ?? ''));
                            return $wrong !== '' && $fix !== '' && $wrong !== $fix;
                        })
                        ->values();
                };

                $realMisspellings = function ($items) {
                    return collect($items ?? [])
                        ->filter(function ($m) {
                            $wrong = trim((string) ($m['wrong'] ?? ''));
                            $right = trim((string) ($m['correct'] ?? ''));
                            return $wrong !== '' && $right !== '' && $wrong !== $right;
                        })
                        ->values();
                };

                $noLinkingIssue = function ($text) {
                    $t = strtolower(trim((string) $text));
                    return $t === '' || str_contains($t, 'no significant linking issues');
                };

                $statusChip = [
                    'ok' => ['chip-ok', 'Fully evaluated'],
                    'partial' => ['chip-partial', 'Partially evaluated'],
                    'failed' => ['chip-failed', 'Evaluation failed'],
                    'skipped' => ['chip-skipped', 'Not evaluated'],
                ];
                $status = $writing_test_list->ai_status ?? null;
            @endphp

            @if ($p1fb || $p2fb)
                <div class="ai-panel">

                    <div class="ai-panel-head">
                        <div class="ai-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="#b9770e">
                                <path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 16.8 5.8 21.3l2.4-7.4L2 9.4h7.6z" />
                            </svg>
                        </div>
                        <span class="ai-title">AI Examiner Evaluation</span>
                        <div class="ai-meta">
                            @if ($status && isset($statusChip[$status]))
                                <span
                                    class="ai-chip {{ $statusChip[$status][0] }}">{{ $statusChip[$status][1] }}</span>
                            @endif
                            @if (!empty($writing_test_list->ai_evaluated_at))
                                <span class="ai-date">
                                    {{ \Carbon\Carbon::parse($writing_test_list->ai_evaluated_at)->format('d M Y, h:i A') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="band-strip">
                        <div class="band-card primary">
                            <div class="band-card-label">Overall Band</div>
                            <div class="band-card-value">{{ $writing_test_list->overall_band ?? '—' }}</div>
                        </div>
                        <div class="band-card">
                            <div class="band-card-label">Task 1</div>
                            <div class="band-card-value">{{ $writing_test_list->part_one_band ?? '—' }}</div>
                        </div>
                        <div class="band-card">
                            <div class="band-card-label">Task 2</div>
                            <div class="band-card-value">{{ $writing_test_list->part_two_band ?? '—' }}</div>
                        </div>
                        <div class="band-note">
                            Overall = (Task 1 + 2 &times; Task 2) &divide; 3 &mdash; Task 2 carries double weight, as in
                            the official IELTS Writing score.
                        </div>
                    </div>

                    <div class="ai-body">

                        @foreach ([['num' => 1, 'fb' => $p1fb, 'band' => $writing_test_list->part_one_band ?? null], ['num' => 2, 'fb' => $p2fb, 'band' => $writing_test_list->part_two_band ?? null]] as $task)
                            @php $fb = $task['fb']; @endphp

                            @if ($fb)
                                <div class="task-block">

                                    <div class="task-block-head">
                                        <span class="task-block-title">Task {{ $task['num'] }}</span>
                                        <span class="task-block-band">
                                            Band {{ $task['band'] ?? ($fb['overall'] ?? '—') }}
                                        </span>
                                    </div>

                                    @if (!empty($fb['invalid']))
                                        <div class="invalid-box">
                                            <strong>Not a gradeable response.</strong>
                                            {{ $fb['reason'] ?? 'The submitted text could not be assessed as a genuine IELTS answer.' }}
                                        </div>
                                    @else
                                        @if (!empty($fb['summary']))
                                            <div class="task-summary">{{ $fb['summary'] }}</div>
                                        @endif

                                        {{-- Four criteria, each with its own examiner comment --}}
                                        <div class="crit-grid">
                                            @foreach ($criteriaLabels as $key => $label)
                                                @php
                                                    $score = $fb[$key]['score'] ?? null;
                                                    $col = $scoreColour($score);
                                                    $pct = min(100, max(0, ((float) $score / 9) * 100));
                                                @endphp
                                                <div class="crit-card">
                                                    <div class="crit-top">
                                                        <span class="crit-name">{{ $label }}</span>
                                                        <span class="crit-score"
                                                            style="color:{{ $col['text'] }}">{{ $score ?? '—' }}</span>
                                                    </div>
                                                    <div class="crit-bar-bg">
                                                        <div class="crit-bar-fill"
                                                            style="width:{{ $pct }}%; background:{{ $col['bar'] }}">
                                                        </div>
                                                    </div>
                                                    @if (!empty($fb[$key]['feedback']))
                                                        <div class="crit-text">{{ $fb[$key]['feedback'] }}</div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- TA: sentence-level analysis --}}
                                        @if (!empty($fb['ta']['key_points']))
                                            <div class="fb-block">
                                                <div class="fb-block-title">
                                                    <span class="fb-dot"></span> Sentence-level analysis
                                                </div>
                                                @foreach ($fb['ta']['key_points'] as $kp)
                                                    <div class="kp-item">
                                                        <div class="kp-sentence">
                                                            &ldquo;{{ $kp['sentence'] ?? '' }}&rdquo;</div>
                                                        @if (!empty($kp['comment']))
                                                            <div class="kp-comment">{{ $kp['comment'] }}</div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- CC: linking issues --}}
                                        <div class="fb-block">
                                            <div class="fb-block-title">
                                                <span class="fb-dot"></span> Linking &amp; cohesion issues
                                            </div>
                                            @if ($noLinkingIssue($fb['cc']['linking_issues'] ?? ''))
                                                <div class="plain-box empty-note">No significant linking issues found.
                                                </div>
                                            @else
                                                <div class="plain-box">{{ $fb['cc']['linking_issues'] }}</div>
                                            @endif
                                        </div>

                                        {{-- LR: spelling / word choice --}}
                                        @php $miss = $realMisspellings($fb['lr']['misspellings'] ?? []); @endphp
                                        <div class="fb-block">
                                            <div class="fb-block-title">
                                                <span class="fb-dot"></span> Spelling &amp; word choice
                                                @if ($miss->count())
                                                    <span class="ai-chip chip-failed">{{ $miss->count() }}</span>
                                                @endif
                                            </div>
                                            @if ($miss->count())
                                                @foreach ($miss as $m)
                                                    <div class="fix-row">
                                                        <span class="fix-wrong">{{ $m['wrong'] }}</span>
                                                        <span class="fix-arrow">&rarr;</span>
                                                        <span class="fix-right">{{ $m['correct'] }}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="plain-box empty-note">No spelling or word-form errors
                                                    found.
                                                </div>
                                            @endif
                                        </div>

                                        {{-- GRA: grammar corrections --}}
                                        @php $errs = $realErrors($fb['gra']['grammatical_errors'] ?? []); @endphp
                                        <div class="fb-block">
                                            <div class="fb-block-title">
                                                <span class="fb-dot"></span> Grammar corrections
                                                @if ($errs->count())
                                                    <span class="ai-chip chip-failed">{{ $errs->count() }}</span>
                                                @endif
                                            </div>
                                            @if ($errs->count())
                                                @foreach ($errs as $e)
                                                    <div class="fix-row">
                                                        <span class="fix-wrong">{{ $e['error'] }}</span>
                                                        <span class="fix-arrow">&rarr;</span>
                                                        <span class="fix-right">{{ $e['fix'] }}</span>
                                                        @if (!empty($e['rule_violated']) && !in_array(strtolower(trim($e['rule_violated'])), ['none', 'n/a', '-']))
                                                            <span class="fix-rule">{{ $e['rule_violated'] }}</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="plain-box empty-note">No grammatical errors found.</div>
                                            @endif
                                        </div>

                                        {{-- Examiner's overall review --}}
                                        @if (!empty($fb['overall_review']))
                                            <div class="fb-block">
                                                <div class="fb-block-title">
                                                    <span class="fb-dot"></span> Examiner's review
                                                </div>
                                                <div class="review-box">{{ $fb['overall_review'] }}</div>
                                            </div>
                                        @endif

                                        {{-- Action points --}}
                                        @if (!empty($fb['improve']))
                                            <div class="fb-block">
                                                <div class="fb-block-title">
                                                    <span class="fb-dot"></span> What to improve
                                                </div>
                                                <div class="tips-box">
                                                    <ul>
                                                        @foreach ($fb['improve'] as $tip)
                                                            <li>{{ $tip }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Band 9 model rewrite (only when Token Saver is off) --}}
                                        @if (!empty($fb['optimized_composition']))
                                            <div class="fb-block" style="margin-bottom:0;">
                                                <div class="fb-block-title">
                                                    <span class="fb-dot"></span> Model answer (Band 8.5&ndash;9
                                                    rewrite)
                                                </div>
                                                <div class="oc-box">{{ $fb['optimized_composition'] }}</div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @else
                                <div class="task-block">
                                    <div class="task-block-head">
                                        <span class="task-block-title">Task {{ $task['num'] }}</span>
                                    </div>
                                    <div class="plain-box empty-note">
                                        No AI evaluation for this task &mdash; the answer was blank or too short
                                        (minimum 40 words)
                                        .
                                    </div>
                                </div>
                            @endif
                        @endforeach

                    </div>
                </div>
            @elseif ($status === 'failed')
                <div class="ai-panel">
                    <div class="ai-panel-head">
                        <div class="ai-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="#b9770e">
                                <path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 16.8 5.8 21.3l2.4-7.4L2 9.4h7.6z" />
                            </svg>
                        </div>
                        <span class="ai-title">AI Examiner Evaluation</span>
                        <div class="ai-meta"><span class="ai-chip chip-failed">Evaluation failed</span></div>
                    </div>
                    <div class="ai-body">
                        <div class="plain-box empty-note">
                            The AI examiner could not be reached when this test was submitted. The answers are saved and
                            can be re-evaluated.
                        </div>
                    </div>
                </div>
            @endif


            {{-- ═══════════ SUBMITTED TEACHER FEEDBACK ═══════════ --}}
            @if ($writing_test_list->feedback)
                <div class="fb-panel">
                    <div class="fb-panel-head">
                        <div class="ai-icon" style="background:#e6f4ea;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="#188038">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                            </svg>
                        </div>
                        <span class="ai-title" style="color:#188038;">Submitted Feedback</span>
                        <div style="margin-left:auto; display:flex; align-items:center; gap:6px;">
                            <span
                                style="font-size:11px; font-weight:700; color:#667085; text-transform:uppercase; letter-spacing:.04em;">
                                Overall Band
                            </span>
                            <span
                                style="font-size:13px; font-weight:700; background:#1e293b; color:#fff; padding:3px 12px; border-radius:20px;">
                                {{ $writing_test_list->teachers_overall_brand ?? '—' }}
                            </span>
                        </div>
                    </div>

                    <div style="padding:16px 22px;">
                        <div
                            style="background:#f8fafc; border:1px solid #e4eaf2; border-radius:8px; padding:14px 16px;">
                            <div
                                style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                                <div style="display:flex; align-items:center; gap:8px;">
                                    @php
                                        $teachers = DB::table('users')
                                            ->where('users.id', $writing_test_list->teacher_id)
                                            ->first();
                                    @endphp
                                    <div
                                        style="width:28px; height:28px; border-radius:50%; background:#e8f0fe; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:700; color:#1967d2; flex-shrink:0;">
                                        {{ strtoupper(substr($teachers->name ?? 'T', 0, 1)) }}
                                    </div>
                                    <span style="font-size:13px; font-weight:600; color:#1a1a2e;">
                                        {{ $teachers->name ?? 'Teacher' }}
                                    </span>
                                </div>
                                <span style="font-size:11px; color:#999;">
                                    {{ $writing_test_list->feedback_date ? \Carbon\Carbon::parse($writing_test_list->feedback_date)->format('d M Y, h:i A') : '' }}
                                </span>
                            </div>
                            <div
                                style="font-size:14px; color:#2d3748; line-height:1.7; padding:10px 12px; background:#fff; border:1px solid #e4eaf2; border-radius:6px; border-left:3px solid #1967d2;">
                                {{ $writing_test_list->feedback }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif


            {{-- ═══════════ TEACHER FEEDBACK FORM ═══════════ --}}
            <div class="fb-panel no-print">
                <div class="fb-panel-head">
                    <div class="ai-icon" style="background:#e8f0fe;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="#1967d2">
                            <path
                                d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z" />
                        </svg>
                    </div>
                    <span class="ai-title" style="color:#1967d2;">Teacher Feedback</span>
                </div>
                <div style="padding:20px 22px;">
                    <form action="{{ route('WritingTest.writing_test_feedback') }}" method="POST">
                        @csrf
                        <input type="hidden" name="day_id" value="{{ $writing_test_list->day_id }}">
                        <input type="hidden" name="student_id" value="{{ $student_id }}">
                        <input type="hidden" name="writing_id" value="{{ $writing_test_list->test_id }}">

                        <div style="margin-bottom:14px;">
                            <label for="overall_band_input"
                                style="display:block; font-size:11px; font-weight:700; color:#667085; text-transform:uppercase; letter-spacing:.04em; margin-bottom:6px;">
                                Overall Band Score
                            </label>
                            <input type="text" step="0.5" min="0" max="9"
                                id="overall_band_input" name="overall_band"
                                value="{{ old('overall_band', $writing_test_list->overall_band ?? '') }}"
                                placeholder="e.g. 6.5"
                                style="width:120px; border:1px solid #d0d7e2; border-radius:8px; padding:10px 12px; font-size:15px; font-weight:700; color:#1a1a2e; outline:none; font-family:inherit; box-sizing:border-box; transition:border-color .15s;"
                                onfocus="this.style.borderColor='#93b4f0'" onblur="this.style.borderColor='#d0d7e2'">
                            <span style="font-size:11.5px; color:#98a2b3; margin-left:8px;">
                                Pre-filled from AI evaluation &mdash; adjust if needed.
                            </span>
                        </div>

                        <textarea name="feedback" rows="5" placeholder="Write your feedback for this student's writing result..."
                            style="width:100%; resize:vertical; border:1px solid #d0d7e2; border-radius:8px; padding:12px 14px; font-size:14px; color:#1a1a2e; line-height:1.7; outline:none; font-family:inherit; box-sizing:border-box; transition:border-color .15s;"
                            onfocus="this.style.borderColor='#93b4f0'" onblur="this.style.borderColor='#d0d7e2'"></textarea>

                        <div style="display:flex; justify-content:flex-end; margin-top:12px;">
                            <button type="submit"
                                style="display:inline-flex; align-items:center; gap:7px; padding:8px 22px; background:#1967d2; color:#fff; font-size:13px; font-weight:600; border:none; border-radius:7px; cursor:pointer; transition:background .15s;"
                                onmouseover="this.style.background='#1558b0'"
                                onmouseout="this.style.background='#1967d2'">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="#fff">
                                    <path d="M2 21l21-9L2 3v7l15 2-15 2v7z" />
                                </svg>
                                Submit Feedback
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        @endif

    </div>
</body>

</html>
