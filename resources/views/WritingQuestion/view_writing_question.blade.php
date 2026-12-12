@extends('master.master')

@section('title')
    {{ __('Writing Question View') }}
@endsection

<link rel="preconnect" href="https://fonts.googleapis.com">
<link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

<style>
    :root {
        --ink: #0f1923;
        --paper: #f9f7f4;
        --cream: #edeae4;
        --rule: #d9d4cc;
        --ocean: #1d4f7c;
        --ocean2: #256098;
        --amber: #c07a28;
        --amber2: #e8993a;
        --crimson: #b33030;
        --jade: #1e7a50;
        --shadow: 0 2px 12px rgba(15, 25, 35, .08), 0 8px 32px rgba(15, 25, 35, .06);
        --shadow-lg: 0 8px 40px rgba(15, 25, 35, .14);
        --r: 12px;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--paper);
        color: var(--ink);
        min-height: 100vh;
    }

    .wq-wrap {
        max-width: 980px;
        margin: 32px auto;
        padding: 0 20px 60px;
    }

    /* ── Toolbar ── */
    .wq-toolbar {
        display: flex;
        align-items: center;
        gap: 0;
        background: #fff;
        border-radius: 14px;
        border: 1.5px solid #e5e1d8;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .tb-left {
        display: flex;
        align-items: center;
        padding: 14px 18px;
        border-right: 1.5px solid #e5e1d8;
        flex-shrink: 0;
        align-self: stretch;
    }

    .tb-meta {
        display: flex;
        align-items: center;
        gap: 24px;
        padding: 14px 22px;
        flex: 1;
    }

    .tb-meta-item {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .tb-meta-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: #9a9388;
    }

    .tb-meta-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--ink);
    }

    .tb-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 13px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    .tb-badge-ocean {
        background: #e8f0f8;
        color: var(--ocean);
    }

    .tb-badge-amber {
        background: #fdf3e3;
        color: var(--amber);
    }

    .tb-right {
        padding: 14px 18px;
        flex-shrink: 0;
        align-self: stretch;
        display: flex;
        align-items: center;
        border-left: 1.5px solid #e5e1d8;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 20px;
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
        font-weight: 600;
        background: #f3f4f6;
        color: var(--ink);
        border: 1.5px solid #e0ddd8;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s;
        white-space: nowrap;
    }

    .btn-back:hover {
        background: #e8e5e0;
    }

    /* ── Task Card ── */
    .task-card {
        background: #fff;
        border-radius: var(--r);
        border: 1.5px solid var(--rule);
        box-shadow: var(--shadow);
        margin-bottom: 22px;
        overflow: hidden;
        transition: box-shadow .2s;
    }

    .task-card:hover {
        box-shadow: var(--shadow-lg);
    }

    .task-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 22px;
        border-bottom: 1.5px solid var(--rule);
    }

    .t1-hdr {
        background: linear-gradient(to right, #edf3fa, #fff);
    }

    .t2-hdr {
        background: linear-gradient(to right, #fdf5e8, #fff);
    }

    .task-num {
        font-family: 'DM Serif Display', serif;
        font-size: 0.78rem;
        letter-spacing: .08em;
        color: #fff;
        padding: 3px 12px;
        border-radius: 20px;
        text-transform: uppercase;
    }

    .t1-num {
        background: var(--ocean);
    }

    .t2-num {
        background: var(--amber);
    }

    .task-hdr-text {
        flex: 1;
        font-weight: 600;
        font-size: 1rem;
    }

    .t1-hdr .task-hdr-text {
        color: var(--ocean);
    }

    .t2-hdr .task-hdr-text {
        color: var(--amber);
    }

    .task-time-pill {
        font-size: 0.76rem;
        font-weight: 600;
        background: rgba(15, 25, 35, .07);
        border-radius: 20px;
        padding: 3px 12px;
        color: var(--ink);
    }

    .task-body {
        padding: 28px 28px 24px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* ── View fields ── */
    .vf-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .vf-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #9a9388;
    }

    .vf-value {
        font-size: 0.95rem;
        color: var(--ink);
        line-height: 1.7;
    }

    .vf-value.muted {
        color: #b5b0a8;
        font-style: italic;
        font-size: 0.88rem;
    }

    /* Instruction block */
    .vf-instruction {
        background: var(--paper);
        border-left: 4px solid var(--ocean);
        border-radius: 0 8px 8px 0;
        padding: 16px 20px;
        font-size: 0.97rem;
        line-height: 1.75;
        color: var(--ink);
        white-space: pre-line;
    }

    /* Give reasons block */
    .vf-reasons {
        background: var(--paper);
        border-left: 4px solid var(--amber);
        border-radius: 0 8px 8px 0;
        padding: 14px 20px;
        font-size: 0.93rem;
        line-height: 1.7;
        color: var(--ink);
    }

    /* Row layout */
    .vf-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    @media(max-width:600px) {
        .vf-row {
            grid-template-columns: 1fr;
        }
    }

    /* Word req pill */
    .word-req-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e8f5ee;
        color: var(--jade);
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 0.82rem;
        font-weight: 600;
    }

    /* ── Images ── */
    .img-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 4px;
    }

    .img-card {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        border: 1.5px solid var(--rule);
        box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        cursor: pointer;
        transition: transform .18s, box-shadow .18s;
    }

    .img-card:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 20px rgba(0, 0, 0, .14);
    }

    .img-card img {
        display: block;
        width: 200px;
        height: 150px;
        object-fit: cover;
    }

    .img-card .img-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 25, 35, 0);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background .18s;
    }

    .img-card:hover .img-overlay {
        background: rgba(15, 25, 35, .35);
    }

    .img-card .img-overlay svg {
        opacity: 0;
        transition: opacity .18s;
        color: #fff;
    }

    .img-card:hover .img-overlay svg {
        opacity: 1;
    }

    .no-image {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #b5b0a8;
        font-size: 0.88rem;
        font-style: italic;
        padding: 10px 0;
    }

    /* ── Lightbox ── */
    .lightbox {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(10, 16, 24, .88);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .lightbox.open {
        display: flex;
    }

    .lightbox img {
        max-width: 92vw;
        max-height: 88vh;
        border-radius: 10px;
        box-shadow: 0 12px 48px rgba(0, 0, 0, .5);
        object-fit: contain;
    }

    .lightbox-close {
        position: fixed;
        top: 20px;
        right: 24px;
        color: #fff;
        font-size: 2rem;
        cursor: pointer;
        line-height: 1;
        opacity: .8;
        transition: opacity .15s;
        background: none;
        border: none;
    }

    .lightbox-close:hover {
        opacity: 1;
    }

    /* ── Divider ── */
    .vf-divider {
        border: none;
        border-top: 1.5px solid var(--cream);
        margin: 4px 0;
    }

    .batch-focus-badge {
        cursor: pointer;
        outline: none;
        transition: all 0.15s ease;
    }

    .batch-focus-badge:hover,
    .batch-focus-badge:focus {
        background-color: #0b5ed7 !important;
        box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.35);
        transform: translateY(-1px);
    }
</style>

@section('content')
    <div class="pc-container">
        <div class="pc-content">

            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                                {{-- <li class="breadcrumb-item"><a href="{{ route('writing_question_module.index') }}">Writing Questions</a></li> --}}
                                <li class="breadcrumb-item" aria-current="page">View</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card table-card">
                        <div class="card-body p-0">
                            <div class="wq-wrap">

                                {{-- ── Toolbar ── --}}
                                <div class="wq-toolbar">

                                    {{-- Left: badges --}}
                                    <div class="tb-left" style="gap:8px;">
                                        <span class="tb-badge tb-badge-ocean">
                                            <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                                                <rect x="1" y="1" width="10" height="10" rx="2"
                                                    stroke="currentColor" stroke-width="1.5" />
                                                <line x1="3.5" y1="4" x2="8.5" y2="4"
                                                    stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                                <line x1="3.5" y1="6" x2="8.5" y2="6"
                                                    stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                                <line x1="3.5" y1="8" x2="6" y2="8"
                                                    stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                            </svg>
                                            Task 1
                                        </span>
                                        @if ($question->task2_title)
                                            <span class="tb-badge tb-badge-amber">
                                                <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                                                    <rect x="1" y="1" width="10" height="10" rx="2"
                                                        stroke="currentColor" stroke-width="1.5" />
                                                    <line x1="3.5" y1="4" x2="8.5" y2="4"
                                                        stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                                    <line x1="3.5" y1="6" x2="8.5" y2="6"
                                                        stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                                    <line x1="3.5" y1="8" x2="6" y2="8"
                                                        stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                                                </svg>
                                                Task 2
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Middle: meta --}}
                                    {{-- <div class="tb-meta">
                                        @php
                                            $day_name = DB::table('day_wise_modules')
                                                ->where('day_wise_modules.id', $question->day_id)
                                                ->first();
                                            $batch_name = DB::table('batches')
                                                ->whereIn('batches.id', $question->batch_id)
                                                ->first();
                                            $writing_name = DB::table('writting_modules')
                                                ->where('writting_modules.id', $question->writing_module_id)
                                                ->first();
                                        @endphp
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Batch</span>
                                            <span class="tb-meta-value">{{ $batch_name ? $batch_name->name : '—' }}</span>
                                        </div>
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Day</span>
                                            <span class="tb-meta-value">{{ $day_name ? $day_name->day : '—' }}</span>
                                        </div>
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Module</span>
                                            <span
                                                class="tb-meta-value">{{ $writing_name ? $writing_name->name : '—' }}</span>
                                        </div>
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Created</span>
                                            <span
                                                class="tb-meta-value">{{ \Carbon\Carbon::parse($question->created_at)->format('d M Y') }}</span>
                                        </div>
                                    </div> --}}
                                    <div class="tb-meta">
                                        @php
                                            $day_name = DB::table('day_wise_modules')
                                                ->where('day_wise_modules.id', $question->day_id)
                                                ->first();

                                            $rawBatch = $question->batch_id;

                                            if (is_array($rawBatch)) {
                                                $batchIds = $rawBatch;
                                            } elseif (is_string($rawBatch) && !empty($rawBatch)) {
                                                $decoded = json_decode($rawBatch, true);
                                                $batchIds =
                                                    json_last_error() === JSON_ERROR_NONE && is_array($decoded)
                                                        ? $decoded
                                                        : [];
                                            } else {
                                                $batchIds = [];
                                            }

                                            $batch_names = DB::table('batches')
                                                ->whereIn('batches.id', $batchIds)
                                                ->get();

                                            $writing_name = DB::table('writting_modules')
                                                ->where('writting_modules.id', $question->writing_module_id)
                                                ->first();
                                        @endphp
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Batch</span>
                                            <span class="tb-meta-value">
                                                @forelse ($batch_names as $b)
                                                    {{ $b->name }}{{ !$loop->last ? ', ' : '' }}
                                                    @if ($loop->iteration % 2 == 0 && !$loop->last)
                                                        <br>
                                                    @endif
                                                @empty
                                                    —
                                                @endforelse
                                            </span>
                                        </div>
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Day</span>
                                            <span class="tb-meta-value">{{ $day_name ? $day_name->day : '—' }}</span>
                                        </div>
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Module</span>
                                            <span
                                                class="tb-meta-value">{{ $writing_name ? $writing_name->name : '—' }}</span>
                                        </div>
                                        <div class="tb-meta-item">
                                            <span class="tb-meta-label">Created</span>
                                            <span
                                                class="tb-meta-value">{{ \Carbon\Carbon::parse($question->created_at)->format('d M Y') }}</span>
                                        </div>
                                    </div>

                                    {{-- Right: back button --}}
                                    <div class="tb-right">
                                        <a href="{{ route('writing_question_module.list') }}" class="btn-back">
                                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <polyline points="9,2 4,7 9,12" />
                                            </svg>
                                            Back
                                        </a>
                                    </div>

                                </div>

                                {{-- ── TASK 1 ── --}}
                                <div class="task-card">
                                    <div class="task-header t1-hdr">
                                        <span class="task-num t1-num">Task 1</span>
                                        <span class="task-hdr-text">{{ $question->task1_title }}</span>
                                        <span class="task-time-pill">20 min</span>
                                    </div>

                                    <div class="task-body">

                                        <div class="vf-row">
                                            <div class="vf-group">
                                                <span class="vf-label">Title</span>
                                                <span class="vf-value">{{ $question->task1_title ?: '—' }}</span>
                                            </div>
                                            <div class="vf-group">
                                                <span class="vf-label">Time Note</span>
                                                <span class="vf-value">{{ $question->task1_time_note ?: '—' }}</span>
                                            </div>
                                        </div>

                                        <hr class="vf-divider">

                                        <div class="vf-group">
                                            <span class="vf-label">Instruction / Question Text</span>
                                            <div class="vf-instruction">{{ $question->task1_instruction }}</div>
                                        </div>

                                        @if ($question->task1_give_reasons)
                                            <div class="vf-group">
                                                <span class="vf-label">Give Reasons</span>
                                                <div class="vf-reasons">{{ $question->task1_give_reasons }}</div>
                                            </div>
                                        @endif

                                        <div class="vf-group">
                                            <span class="vf-label">Word Requirement</span>
                                            @if ($question->task1_word_req)
                                                <span class="word-req-pill">
                                                    <svg width="12" height="12" viewBox="0 0 12 12"
                                                        fill="none">
                                                        <circle cx="6" cy="6" r="5" stroke="currentColor"
                                                            stroke-width="1.3" />
                                                        <polyline points="3.5,6.2 5,7.8 8.5,4.5" stroke="currentColor"
                                                            stroke-width="1.3" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    {{ $question->task1_word_req }}
                                                </span>
                                            @else
                                                <span class="vf-value muted">Not specified</span>
                                            @endif
                                        </div>

                                        <hr class="vf-divider">

                                        <div class="vf-group">
                                            <span class="vf-label">Images</span>
                                            @php
                                                $t1imgs = json_decode($question->task1_images, true) ?? [];
                                            @endphp
                                            @if (count($t1imgs))
                                                <div class="img-grid">
                                                    @foreach ($t1imgs as $img)
                                                        <div class="img-card"
                                                            onclick="openLightbox('{{ asset('/public/writing/task1/' . basename($img)) }}')">
                                                            <img src="{{ asset('/public/writing/task1/' . basename($img)) }}"
                                                                alt="Task 1 image">
                                                            <div class="img-overlay">
                                                                <svg width="28" height="28" viewBox="0 0 24 24"
                                                                    fill="none" stroke="currentColor"
                                                                    stroke-width="1.8" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <circle cx="11" cy="11" r="7" />
                                                                    <line x1="16.5" y1="16.5" x2="22"
                                                                        y2="22" />
                                                                    <line x1="11" y1="8" x2="11"
                                                                        y2="14" />
                                                                    <line x1="8" y1="11" x2="14"
                                                                        y2="11" />
                                                                </svg>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="no-image">
                                                    <svg width="16" height="16" viewBox="0 0 16 16"
                                                        fill="none" stroke="currentColor" stroke-width="1.4"
                                                        stroke-linecap="round">
                                                        <rect x="1" y="1" width="14" height="14" rx="3" />
                                                        <circle cx="5.5" cy="5.5" r="1.5" />
                                                        <polyline points="1,11 5,7 8,10 11,7 15,11" />
                                                    </svg>
                                                    No images uploaded
                                                </span>
                                            @endif
                                        </div>

                                    </div>
                                </div>

                                {{-- ── TASK 2 ── --}}
                                @if ($question->task2_title)
                                    <div class="task-card">
                                        <div class="task-header t2-hdr">
                                            <span class="task-num t2-num">Task 2</span>
                                            <span class="task-hdr-text">{{ $question->task2_title }}</span>
                                            <span class="task-time-pill">40 min</span>
                                        </div>

                                        <div class="task-body">

                                            <div class="vf-row">
                                                <div class="vf-group">
                                                    <span class="vf-label">Title</span>
                                                    <span class="vf-value">{{ $question->task2_title ?: '—' }}</span>
                                                </div>
                                                <div class="vf-group">
                                                    <span class="vf-label">Time Note</span>
                                                    <span class="vf-value">{{ $question->task2_time_note ?: '—' }}</span>
                                                </div>
                                            </div>

                                            @if ($question->task2_topic_note)
                                                <div class="vf-group">
                                                    <span class="vf-label">Topic Note</span>
                                                    <span class="vf-value">{{ $question->task2_topic_note }}</span>
                                                </div>
                                            @endif

                                            <hr class="vf-divider">

                                            <div class="vf-group">
                                                <span class="vf-label">Instruction / Question Text</span>
                                                <div class="vf-instruction">{{ $question->task2_instruction }}</div>
                                            </div>

                                            @if ($question->task2_give_reasons)
                                                <div class="vf-group">
                                                    <span class="vf-label">Give Reasons</span>
                                                    <div class="vf-reasons">{{ $question->task2_give_reasons }}</div>
                                                </div>
                                            @endif

                                            <div class="vf-group">
                                                <span class="vf-label">Word Requirement</span>
                                                @if ($question->task2_word_req)
                                                    <span class="word-req-pill">
                                                        <svg width="12" height="12" viewBox="0 0 12 12"
                                                            fill="none">
                                                            <circle cx="6" cy="6" r="5"
                                                                stroke="currentColor" stroke-width="1.3" />
                                                            <polyline points="3.5,6.2 5,7.8 8.5,4.5" stroke="currentColor"
                                                                stroke-width="1.3" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </svg>
                                                        {{ $question->task2_word_req }}
                                                    </span>
                                                @else
                                                    <span class="vf-value muted">Not specified</span>
                                                @endif
                                            </div>

                                            <hr class="vf-divider">

                                            <div class="vf-group">
                                                <span class="vf-label">Images</span>
                                                @php
                                                    $t2imgs = json_decode($question->task2_images, true) ?? [];
                                                @endphp
                                                @if (count($t2imgs))
                                                    <div class="img-grid">
                                                        @foreach ($t2imgs as $img)
                                                            <div class="img-card"
                                                                onclick="openLightbox('{{ asset('/public/writing/task2/' . basename($img)) }}')">
                                                                <img src="{{ asset('/public/writing/task2/' . basename($img)) }}"
                                                                    alt="Task 2 image">
                                                                <div class="img-overlay">
                                                                    <svg width="28" height="28"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="1.8"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <circle cx="11" cy="11" r="7" />
                                                                        <line x1="16.5" y1="16.5"
                                                                            x2="22" y2="22" />
                                                                        <line x1="11" y1="8"
                                                                            x2="11" y2="14" />
                                                                        <line x1="8" y1="11"
                                                                            x2="14" y2="11" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="no-image">
                                                        <svg width="16" height="16" viewBox="0 0 16 16"
                                                            fill="none" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round">
                                                            <rect x="1" y="1" width="14" height="14"
                                                                rx="3" />
                                                            <circle cx="5.5" cy="5.5" r="1.5" />
                                                            <polyline points="1,11 5,7 8,10 11,7 15,11" />
                                                        </svg>
                                                        No images uploaded
                                                    </span>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Lightbox --}}
    {{-- <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <img id="lightbox-img" src="" alt="">
    </div>

    <script>
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('open');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    </script> --}}
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <button class="lightbox-close" onclick="closeLightbox()">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                stroke-width="2.2" stroke-linecap="round">
                <line x1="3" y1="3" x2="17" y2="17" />
                <line x1="17" y1="3" x2="3" y2="17" />
            </svg>
        </button>
        <div class="lightbox-inner" onclick="event.stopPropagation()">
            <img id="lightbox-img" src="" alt="">
        </div>
    </div>

    <style>
        .lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(8, 14, 22, 0.95);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .lightbox.open {
            display: flex;
        }

        .lightbox-close {
            all: unset;
            position: fixed;
            top: 16px;
            right: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .15s;
            z-index: 10000;
        }

        .lightbox-close:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .lightbox-inner {
            max-width: 100%;
            max-height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #lightbox-img {
            display: block;
            width: auto;
            height: auto;
            max-width: calc(100vw - 48px);
            max-height: calc(100vh - 48px);
            object-fit: contain;
            border-radius: 6px;
        }
    </style>

    <script>
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('open');
            document.body.style.overflow = '';
            document.getElementById('lightbox-img').src = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
@endsection
