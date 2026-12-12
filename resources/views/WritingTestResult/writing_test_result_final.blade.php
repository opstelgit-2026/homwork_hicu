@extends('master.master')
@section('title')
    {{ __('Result: Writing') }}
@endsection

<style>
    * { box-sizing: border-box; }

    .wr-page { padding: 24px; font-family: var(--font-sans, 'DM Sans', Arial, sans-serif); }

    /* ── Top bar ── */
    .wr-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 28px;
    }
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
    .wr-student-name {
        font-size: 22px;
        font-weight: 500;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .wr-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-top: 8px;
    }
    .wr-meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
    }
    .wr-meta-item strong { color: #1a1a2e; font-weight: 500; }
    .wr-meta-dot {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #d1d5db;
        display: inline-block;
    }

    /* ── Stat grid ── */
    .wr-stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
    .wr-stat-card {
        background: #f9fafb;
        border-radius: 8px;
        padding: 14px 16px;
        border: 0.5px solid #e5e7eb;
    }
    .wr-stat-label {
        font-size: 11px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 6px;
    }
    .wr-stat-value {
        font-size: 24px;
        font-weight: 500;
        color: #1a1a2e;
    }
    .wr-stat-value.sm { font-size: 16px; margin-top: 4px; }
    .wr-stat-sub { font-size: 12px; color: #6b7280; margin-top: 3px; }

    /* ── Task card ── */
    .wr-task-card {
        background: #ffffff;
        border: 0.5px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .wr-task-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 0.5px solid #e5e7eb;
        background: #f9fafb;
    }
    .wr-task-label { display: flex; align-items: center; gap: 10px; }
    .wr-task-num {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        background: #dbeafe;
        color: #1d4ed8;
        padding: 3px 10px;
        border-radius: 6px;
    }
    .wr-task-time { font-size: 12px; color: #6b7280; }
    .wr-wc-chip {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 500;
        color: #1a1a2e;
    }
    .wr-wc-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #d1fae5;
        border: 2px solid #10b981;
    }

    /* ── Task body: two columns ── */
    .wr-task-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
    @media (max-width: 640px) {
        .wr-task-body { grid-template-columns: 1fr; }
        .wr-task-pane:first-child { border-right: none; border-bottom: 0.5px solid #e5e7eb; }
    }
    .wr-task-pane { padding: 20px; }
    .wr-task-pane:first-child { border-right: 0.5px solid #e5e7eb; }
    .wr-pane-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: #6b7280;
        margin-bottom: 12px;
    }

    /* ── Question content ── */
    .wr-q-text { font-size: 14px; color: #374151; line-height: 1.75; }
    .wr-q-text p { margin-bottom: 8px; }
    .wr-q-text ul { padding-left: 18px; margin-top: 6px; }
    .wr-q-text ul li { margin-bottom: 4px; }
    .wr-word-req {
        display: inline-block;
        margin-top: 10px;
        font-size: 13px;
        font-weight: 500;
        color: #059669;
    }
    .wr-img-wrap {
        margin-top: 12px;
        border-radius: 8px;
        overflow: hidden;
        border: 0.5px solid #e5e7eb;
    }
    .wr-img-wrap img { display: block; width: 100%; max-width: 340px; }

    /* ── Answer content ── */
    .wr-answer-text { font-size: 14px; color: #374151; line-height: 1.75; }
    .wr-sa-para { margin-bottom: 12px; }
    .wr-sa-para:last-of-type { margin-bottom: 0; }

    /* ── Empty state ── */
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
    .wr-empty-label { font-size: 13px; color: #9ca3af; }

    /* ── Footer ── */
    .wr-footer {
        margin-top: 20px;
        text-align: center;
        font-size: 12px;
        color: #9ca3af;
        padding-bottom: 10px;
    }
</style>

@section('content')
<div class="pc-container">
    <div class="pc-content">

        {{-- Breadcrumb --}}
        <div class="page-header">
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

        <div class="row">
            <div class="col-sm-12">
                <div class="card table-card">
                    <div class="card-body">

                        <div class="wr-page">

                            {{-- ── Top bar ── --}}
                            <div class="wr-top-bar">
                                <div>
                                    <div class="wr-badge">Writing Result</div>
                                    @php
                                        $users = DB::table('users')->where('users.id',$student_id)->first();
                                    @endphp
                                    <div class="wr-student-name">Student Name & Email: {{ $users ? $users->name . ' & ' . $users->email . '' : '—' }}</div>
                                    <div class="wr-meta-row">
                                        <span class="wr-meta-item">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                                <line x1="16" y1="2" x2="16" y2="6"/>
                                                <line x1="8" y1="2" x2="8" y2="6"/>
                                                <line x1="3" y1="10" x2="21" y2="10"/>
                                            </svg>
                                            <strong>{{ \Carbon\Carbon::parse($writing_test_list->created_at)->format('M d, Y') }}</strong>
                                        </span>
                                        <span class="wr-meta-dot"></span>
                                        <span class="wr-meta-item">Module type: <strong>{{ $writing_test_list->module_type_name ?? '—' }}</strong></span>
                                        <span class="wr-meta-dot"></span>
                                        <span class="wr-meta-item">Module: <strong>{{ $writing_test_list->module_name ?? '—' }}</strong></span>
                                    </div>
                                </div>
                            </div>

                            {{-- ── Stat grid ── --}}
                            <div class="wr-stat-grid">
                                <div class="wr-stat-card">
                                    <div class="wr-stat-label">Task 1 words</div>
                                    <div class="wr-stat-value">{{ $writing_test_list->part_one_word_count ?? '—' }}</div>
                                    <div class="wr-stat-sub">Min. 150 required</div>
                                </div>
                                <div class="wr-stat-card">
                                    <div class="wr-stat-label">Task 2 words</div>
                                    <div class="wr-stat-value">{{ $writing_test_list->part_two_word_count ?? '—' }}</div>
                                    <div class="wr-stat-sub">Min. 250 required</div>
                                </div>
                                <div class="wr-stat-card">
                                    <div class="wr-stat-label">Module type</div>
                                    <div class="wr-stat-value sm">{{ $writing_test_list->module_type_name ?? '—' }}</div>
                                    <div class="wr-stat-sub">IELTS writing</div>
                                </div>
                                <div class="wr-stat-card">
                                    <div class="wr-stat-label">Test ID</div>
                                    <div class="wr-stat-value sm">#{{ $writing_test_list->test_id ?? '—' }}</div>
                                    <div class="wr-stat-sub">Day {{ $writing_test_list->day_id ?? '—' }}</div>
                                </div>
                            </div>

                            {{-- ── Task 1 Card ── --}}
                            <div class="wr-task-card">
                                <div class="wr-task-header">
                                    <div class="wr-task-label">
                                        <span class="wr-task-num">{{ $writing_question_list->task1_title ?? 'Task 1' }}</span>
                                        <span class="wr-task-time">{{ $writing_question_list->task1_time_note ?? '~20 minutes' }} · min. 150 words</span>
                                    </div>
                                    <div class="wr-wc-chip">
                                        <span class="wr-wc-dot"></span>
                                        <span>{{ $writing_test_list->part_one_word_count ?? 0 }} words</span>
                                    </div>
                                </div>
                                <div class="wr-task-body">

                                    {{-- Question pane --}}
                                    <div class="wr-task-pane">
                                        <div class="wr-pane-label">Question</div>
                                        <div class="wr-q-text">
                                            <p>{!! nl2br(e($writing_question_list->task1_instruction ?? '')) !!}</p>
                                            <span class="wr-word-req">{{ $writing_question_list->task1_word_req ?? 'Write at least 150 words.' }}</span>

                                            {{-- Task 1 images --}}
                                            @php
                                                $task1Images = json_decode($writing_question_list->task1_images ?? '[]', true);
                                            @endphp
                                            @if (!empty($task1Images))
                                                @foreach ($task1Images as $img)
                                                    <div class="wr-img-wrap">
                                                        <img src="{{ asset('/public/writing/task1/' . basename($img)) }}" alt="Task 1 image">
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Answer pane --}}
                                    <div class="wr-task-pane">
                                        <div class="wr-pane-label">Student answer</div>
                                        @if (!empty($writing_test_list->part_one_attempted))
                                            <div class="wr-answer-text">
                                                @php
                                                    $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z])/', $writing_test_list->part_one_attempted);
                                                    $chunks = array_chunk($sentences, 3);
                                                @endphp
                                                @foreach ($chunks as $chunk)
                                                    <p class="wr-sa-para">{{ implode(' ', $chunk) }}</p>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="wr-empty">
                                                <div class="wr-empty-icon">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                                                    </svg>
                                                </div>
                                                <span class="wr-empty-label">No answer submitted</span>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>

                            {{-- ── Task 2 Card ── --}}
                            <div class="wr-task-card">
                                <div class="wr-task-header">
                                    <div class="wr-task-label">
                                        <span class="wr-task-num">{{ $writing_question_list->task2_title ?? 'Task 2' }}</span>
                                        <span class="wr-task-time">{{ $writing_question_list->task2_time_note ?? '~40 minutes' }} · min. 250 words</span>
                                    </div>
                                    <div class="wr-wc-chip">
                                        <span class="wr-wc-dot"></span>
                                        <span>{{ $writing_test_list->part_two_word_count ?? 0 }} words</span>
                                    </div>
                                </div>
                                <div class="wr-task-body">

                                    {{-- Question pane --}}
                                    <div class="wr-task-pane">
                                        <div class="wr-pane-label">Question</div>
                                        <div class="wr-q-text">
                                            @if (!empty($writing_question_list->task2_topic_note))
                                                <p style="color:#6b7280; font-size:13px;">{{ $writing_question_list->task2_topic_note }}</p>
                                            @endif
                                            <p><strong>{!! nl2br(e($writing_question_list->task2_instruction ?? '')) !!}</strong></p>
                                            @if (!empty($writing_question_list->task2_give_reasons))
                                                <p style="margin-top:10px;">{{ $writing_question_list->task2_give_reasons }}</p>
                                            @endif
                                            <span class="wr-word-req">{{ $writing_question_list->task2_word_req ?? 'Write at least 250 words.' }}</span>

                                            {{-- Task 2 images (if any) --}}
                                            @php
                                                $task2Images = json_decode($writing_question_list->task2_images ?? '[]', true);
                                            @endphp
                                            @if (!empty($task2Images))
                                                @foreach ($task2Images as $img)
                                                    <div class="wr-img-wrap">
                                                        <img src="{{ asset('storage/' . $img) }}" alt="Task 2 image">
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Answer pane --}}
                                    <div class="wr-task-pane">
                                        <div class="wr-pane-label">Student answer</div>
                                        @if (!empty($writing_test_list->part_two_attempted))
                                            <div class="wr-answer-text">
                                                @php
                                                    $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z])/', $writing_test_list->part_two_attempted);
                                                    $chunks = array_chunk($sentences, 3);
                                                @endphp
                                                @foreach ($chunks as $chunk)
                                                    <p class="wr-sa-para">{{ implode(' ', $chunk) }}</p>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="wr-empty">
                                                <div class="wr-empty-icon">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                                                    </svg>
                                                </div>
                                                <span class="wr-empty-label">No answer submitted</span>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>

                            <div class="wr-footer">
                                {{ $writing_test_list->module_name ?? 'Writing Module' }} &middot;
                                {{ $writing_test_list->module_type_name ?? '' }} &middot;
                                Test #{{ $writing_test_list->test_id ?? '' }} &middot;
                                Day {{ $writing_test_list->day_id ?? '' }}
                            </div>

                        </div>{{-- /wr-page --}}

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection