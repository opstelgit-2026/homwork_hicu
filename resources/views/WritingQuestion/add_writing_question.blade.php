@extends('master.master')

@section('title')
    {{ __('Writing Question Create') }}
@endsection

<link rel="preconnect" href="https://fonts.googleapis.com">
<link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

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

    /* Toolbar */
    .wq-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
        padding: 16px 20px;
        background: #fff;
        border-radius: var(--r);
        border: 1px solid var(--rule);
        box-shadow: var(--shadow);
        flex-wrap: wrap;
    }

    .wq-toolbar-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--ocean);
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-right: 4px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 20px;
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        font-weight: 600;
        border: 1.5px solid transparent;
        cursor: pointer;
        transition: all .18s;
    }

    .btn-add {
        background: var(--ocean);
        color: #fff;
        border-color: var(--ocean);
    }

    .btn-add:hover {
        background: var(--ocean2);
    }

    .btn-remove {
        background: #fff2f2;
        color: var(--crimson);
        border-color: var(--crimson);
    }

    .btn-remove:hover {
        background: #ffe5e5;
    }

    .btn-submit {
        margin-left: auto;
        background: var(--amber);
        color: #fff;
        border-color: var(--amber);
        padding: 10px 28px;
        font-size: 0.92rem;
        box-shadow: 0 4px 16px rgba(192, 122, 40, .28);
    }

    .btn-submit:hover {
        background: var(--amber2);
        box-shadow: 0 6px 20px rgba(232, 153, 58, .36);
        transform: translateY(-1px);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .btn-submit:disabled {
        opacity: .65;
        cursor: not-allowed;
        transform: none !important;
    }

    /* Task Card */
    .task-card {
        background: #fff;
        border-radius: var(--r);
        border: 1.5px solid var(--rule);
        box-shadow: var(--shadow);
        margin-bottom: 22px;
        overflow: hidden;
        transition: box-shadow .2s, border-color .2s;
    }

    .task-card:hover {
        box-shadow: var(--shadow-lg);
    }

    .task-card.has-errors {
        border-color: var(--crimson) !important;
        box-shadow: 0 0 0 3px rgba(179, 48, 48, .12) !important;
    }

    .task-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 22px;
        cursor: pointer;
        user-select: none;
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

    .collapse-arrow {
        font-size: 0.9rem;
        color: var(--ocean);
        transition: transform .22s;
        margin-left: 4px;
    }

    .task-card.collapsed .collapse-arrow {
        transform: rotate(-90deg);
    }

    .task-body {
        padding: 24px 22px 20px;
        display: grid;
        gap: 18px;
    }

    .task-card.collapsed .task-body {
        display: none;
    }

    /* Form */
    .fg {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .fl {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #7a7670;
    }

    .badge-opt {
        font-size: 0.68rem;
        font-weight: 600;
        background: #e8f5ee;
        color: var(--jade);
        border-radius: 10px;
        padding: 2px 8px;
        margin-left: 6px;
        vertical-align: middle;
    }

    .badge-req {
        font-size: 0.68rem;
        font-weight: 600;
        background: #fdecea;
        color: var(--crimson);
        border-radius: 10px;
        padding: 2px 8px;
        margin-left: 6px;
        vertical-align: middle;
    }

    .fi,
    .fta {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.93rem;
        color: var(--ink);
        background: var(--paper);
        border: 1.5px solid var(--rule);
        border-radius: 8px;
        padding: 10px 13px;
        transition: border .15s, box-shadow .15s, background .15s;
        width: 100%;
    }

    .fi:focus,
    .fta:focus {
        outline: none;
        border-color: var(--ocean);
        box-shadow: 0 0 0 3px rgba(29, 79, 124, .1);
        background: #fff;
    }

    .fta {
        resize: vertical;
        min-height: 90px;
        line-height: 1.65;
    }

    /* Validation styles */
    .fi.input-error,
    .fta.input-error {
        border-color: var(--crimson) !important;
        box-shadow: 0 0 0 3px rgba(179, 48, 48, .12) !important;
        background: #fff9f9 !important;
    }

    .fi.input-valid,
    .fta.input-valid {
        border-color: var(--jade) !important;
        box-shadow: 0 0 0 3px rgba(30, 122, 80, .08) !important;
    }

    .jq-err-msg {
        font-size: 0.77rem;
        color: var(--crimson);
        font-weight: 500;
        margin-top: 3px;
        display: none;
        gap: 4px;
        align-items: center;
    }

    .jq-err-msg.show {
        display: flex;
    }

    /* Char counter */
    .char-counter {
        font-size: 0.72rem;
        color: #aba49b;
        text-align: right;
        margin-top: 2px;
        transition: color .2s;
    }

    .char-counter.warn {
        color: var(--amber);
        font-weight: 600;
    }

    .char-counter.limit {
        color: var(--crimson);
        font-weight: 700;
    }

    /* Validation banner */
    .val-banner {
        display: none;
        background: #fff2f2;
        border: 1.5px solid var(--crimson);
        border-radius: 10px;
        padding: 14px 20px;
        margin-bottom: 18px;
        color: var(--crimson);
        font-size: 0.9rem;
        font-weight: 600;
        gap: 10px;
        align-items: flex-start;
    }

    .val-banner.show {
        display: flex;
    }

    .val-banner ul {
        margin: 6px 0 0 18px;
        font-weight: 400;
        font-size: 0.85rem;
        line-height: 1.9;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    @media(max-width:600px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }

    /* Upload */
    .upload-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    @media(max-width:600px) {
        .upload-grid {
            grid-template-columns: 1fr;
        }
    }

    .drop-zone {
        position: relative;
        border: 2px dashed var(--rule);
        border-radius: 10px;
        padding: 22px 16px;
        text-align: center;
        background: var(--paper);
        cursor: pointer;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all .18s;
    }

    .drop-zone:hover,
    .drop-zone.drag {
        border-color: var(--ocean);
        background: #edf3fa;
    }

    .drop-zone.has-file {
        border-color: var(--jade);
        background: #edf7f3;
    }

    .drop-zone input[type=file] {
        position: absolute;
        inset: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .drop-icon {
        font-size: 2rem;
    }

    .drop-txt {
        font-size: 0.88rem;
        color: #7a7670;
        font-weight: 500;
    }

    .drop-hint {
        font-size: 0.74rem;
        color: #aba49b;
    }

    .img-preview-box {
        border: 1.5px solid var(--rule);
        border-radius: 10px;
        background: var(--paper);
        min-height: 120px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px;
        overflow: hidden;
    }

    .img-preview-box.empty {
        color: #b5b0a8;
        flex-direction: column;
        font-size: 0.85rem;
    }

    .img-thumb {
        position: relative;
        width: 130px;
        height: 100px;
        border-radius: 8px;
        overflow: hidden;
        border: 1.5px solid var(--rule);
        box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
    }

    .img-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .img-thumb .rm {
        position: absolute;
        top: 4px;
        right: 4px;
        background: rgba(179, 48, 48, .85);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: .7rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background .15s;
    }

    .img-thumb .rm:hover {
        background: var(--crimson);
    }

    /* Preview */
    .pv-wrap {
        background: #fff;
        border-radius: var(--r);
        border: 1.5px solid var(--rule);
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-top: 8px;
    }

    .pv-hdr {
        background: var(--ink);
        color: #fff;
        padding: 14px 24px;
        font-family: 'DM Serif Display', serif;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .pv-body {
        padding: 28px 32px;
    }

    .pv-task {
        padding-bottom: 26px;
        margin-bottom: 26px;
        border-bottom: 1.5px solid var(--cream);
    }

    .pv-task:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .pv-title {
        font-family: 'DM Serif Display', serif;
        font-size: 1.4rem;
        color: var(--ocean);
        margin-bottom: 3px;
    }

    .pv-time {
        font-size: 0.87rem;
        color: var(--amber);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .pv-topic {
        font-size: 0.95rem;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .pv-box {
        background: var(--paper);
        border-left: 4px solid var(--ocean);
        border-radius: 0 8px 8px 0;
        padding: 14px 18px;
        font-style: italic;
        font-size: 0.97rem;
        line-height: 1.7;
        margin-bottom: 8px;
        color: var(--ink);
    }

    .pv-reasons {
        background: var(--paper);
        border-left: 4px solid var(--amber);
        border-radius: 0 8px 8px 0;
        padding: 14px 18px;
        font-size: 0.93rem;
        line-height: 1.7;
        margin-bottom: 12px;
        color: var(--ink);
    }

    .pv-reasons-lbl {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--amber);
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 5px;
    }

    .pv-img {
        max-width: 100%;
        max-height: 260px;
        border-radius: 8px;
        border: 1px solid var(--rule);
        margin-top: 10px;
        display: block;
    }

    .pv-word {
        font-size: 0.85rem;
        color: #7a7670;
        font-weight: 600;
        margin-top: 10px;
    }

    /* Toast */
    .toast {
        position: fixed;
        bottom: 26px;
        right: 26px;
        color: #fff;
        padding: 13px 22px;
        border-radius: 10px;
        font-size: 0.92rem;
        font-weight: 500;
        box-shadow: 0 8px 28px rgba(0, 0, 0, .2);
        opacity: 0;
        transform: translateY(12px);
        transition: all .3s;
        z-index: 9999;
        pointer-events: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .toast-err {
        background: var(--crimson);
    }

    .toast-ok {
        background: var(--jade);
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0)
        }

        20% {
            transform: translateX(-6px)
        }

        40% {
            transform: translateX(6px)
        }

        60% {
            transform: translateX(-4px)
        }

        80% {
            transform: translateX(4px)
        }
    }

    .shake {
        animation: shake .5s ease;
    }

    .form-rows {
        display: flex;
        gap: 16px;
        margin-left: auto;
    }

    .form-groups {
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
        /* width: 180px; */
    }

    .labels {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }

    .dots {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #9a9388;
        transition: background 0.15s;
    }

    .label-texts {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: #9a9388;
        transition: color 0.15s;
    }

    .select-wrapper {
        position: relative;
    }

    .select-wrapper select {
        width: 100%;
        padding: 10px 36px 10px 12px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.92rem;
        font-weight: 500;
        color: #0f1923;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        transition: all 0.2s ease;
    }

    .select-wrapper select:focus {
        border-color: #5a67d8;
        box-shadow: 0 0 0 2px rgba(90, 103, 216, 0.2);
        outline: none;
    }

    .select-wrapper .arrow {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .error {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
        font-size: 0.7rem;
        color: #b33030;
        font-weight: 500;
        white-space: nowrap;
        display: none;
        /* initially hidden */
    }

    .error svg {
        flex-shrink: 0;
    }
</style>

@section('content')
    <div class="pc-container">
        <div class="pc-content">

            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        {{-- <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                                <li class="breadcrumb-item" aria-current="page">Writing Question Create</li>
                            </ul>
                        </div> --}}
                        <div class="col-md-12">
                            <div class="row align-items-center justify-content-between">
                                <div class="col-auto">
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="">Home</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                                        <li class="breadcrumb-item" aria-current="page">Writing Question Create</li>
                                    </ul>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('writing_question_module.list') }}"
                                        style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;
                      border-radius:8px;font-family:'DM Sans',sans-serif;font-size:0.875rem;
                      font-weight:600;background:#f3f4f6;color:#0f1923;border:1.5px solid #e0ddd8;
                      text-decoration:none;transition:background .15s;"
                                        onmouseover="this.style.background='#e8e5e0'"
                                        onmouseout="this.style.background='#f3f4f6'">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <polyline points="9,2 4,7 9,12" />
                                        </svg>
                                        Back
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card table-card">
                        <div class="card-body p-0">
                            <div class="wq-wrap">

                                {{-- Error Banner --}}
                                <div class="val-banner" id="val-banner">
                                    <span>⚠️</span>
                                    <div>
                                        <div>Please fix the following errors before submitting:</div>
                                        <ul id="val-banner-list"></ul>
                                    </div>
                                </div>

                                {{-- Form --}}
                                <form id="wq-form" method="POST" action="{{ route('writing_question_module.store') }}"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf

                                    {{-- <div class="wq-toolbar">
                                    <span class="wq-toolbar-label">Tasks</span>
                                    <button type="button" class="btn btn-add" id="btn-t2" onclick="toggleTask2()">
                                        ＋ Add Task 2
                                    </button>

                                    <input type="text">
                                    <input type="text">
                                    <button type="submit" class="btn btn-submit" id="btn-submit">
                                        ✅ Submit Questions
                                    </button>
                                </div> --}}

                                    <div class="wq-toolbar"
                                        style="display:flex;align-items:center;gap:0;background:#fff;border-radius:14px;border:1.5px solid #e5e1d8;overflow:hidden;margin-bottom:24px;">

                                        {{-- Left: Add Task 2 --}}
                                        <div
                                            style="display:flex;align-items:center;padding:14px 18px;border-right:1.5px solid #e5e1d8;flex-shrink:0;align-self:stretch;">
                                            <button type="button" id="btn-t2" onclick="toggleTask2()"
                                                style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:9px;
                   font-family:'DM Sans',sans-serif;font-size:0.875rem;font-weight:600;
                   background:#1d4f7c;color:#fff;border:none;cursor:pointer;white-space:nowrap;transition:background .15s;"
                                                onmouseover="this.style.background='#256098'"
                                                onmouseout="this.style.background='#1d4f7c'">
                                                <svg width="13" height="13" viewBox="0 0 14 14" fill="none"
                                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                                    <line x1="7" y1="1" x2="7" y2="13" />
                                                    <line x1="1" y1="7" x2="13" y2="7" />
                                                </svg>
                                                Add Task 2
                                            </button>
                                        </div>



                                        <div class="form-rows" style="padding: 0px 0px 18px;">
                                            <div class="form-groups">
                                                <div class="label">
                                                    <span class="dot" id="dot-day"></span>
                                                    <span class="label-text" id="lbl-day">Select Batch</span>
                                                </div>
                                                <div class="select-wrapper">
                                                    <select name="batch_id[]" id="batch-select"
                                                        onchange="onSelectChange(this,'dot-day','lbl-day','err-day')"
                                                        required>
                                                        <option value="">Choose a batch…</option>
                                                        @foreach ($batch as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <svg class="arrow" width="12" height="12" viewBox="0 0 12 12">
                                                        <path d="M2.5 4.5L6 8L9.5 4.5" stroke="#9a9388" stroke-width="1.6"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <div class="error" id="err-batch">
                                                    <svg width="10" height="10" viewBox="0 0 12 12">
                                                        <circle cx="6" cy="6" r="5" stroke="#b33030"
                                                            stroke-width="1.3" />
                                                        <line x1="6" y1="3.5" x2="6"
                                                            y2="6.5" stroke="#b33030" stroke-width="1.3"
                                                            stroke-linecap="round" />
                                                        <circle cx="6" cy="8.5" r=".65" fill="#b33030" />
                                                    </svg>
                                                    Batch is required
                                                </div>
                                            </div>
                                            <!-- Day Select -->
                                            <div class="form-groups">
                                                <div class="label">
                                                    <span class="dot" id="dot-day"></span>
                                                    <span class="label-text" id="lbl-day">Select Day</span>
                                                </div>
                                                <div class="select-wrapper">
                                                    <select name="day_id" id="day-select"
                                                        onchange="onSelectChange(this,'dot-day','lbl-day','err-day')"
                                                        required>
                                                        <option value="">Choose a day…</option>
                                                        @foreach ($days as $day)
                                                            <option value="{{ $day->id }}">{{ $day->day }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <svg class="arrow" width="12" height="12"
                                                        viewBox="0 0 12 12">
                                                        <path d="M2.5 4.5L6 8L9.5 4.5" stroke="#9a9388" stroke-width="1.6"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <div class="error" id="err-day">
                                                    <svg width="10" height="10" viewBox="0 0 12 12">
                                                        <circle cx="6" cy="6" r="5" stroke="#b33030"
                                                            stroke-width="1.3" />
                                                        <line x1="6" y1="3.5" x2="6"
                                                            y2="6.5" stroke="#b33030" stroke-width="1.3"
                                                            stroke-linecap="round" />
                                                        <circle cx="6" cy="8.5" r=".65" fill="#b33030" />
                                                    </svg>
                                                    Day is required
                                                </div>
                                            </div>

                                            <!-- Writing Module Select -->
                                            <div class="form-groups">
                                                <div class="labels">
                                                    <span class="dots" id="dot-module"></span>
                                                    <span class="label-texts" id="lbl-module">Writing Module</span>
                                                </div>
                                                <div class="select-wrapper">
                                                    <select name="writing_module_id" id="module-select"
                                                        onchange="onSelectChange(this,'dot-module','lbl-module','err-module')"
                                                        required>
                                                        <option value="">Choose a module…</option>
                                                        @foreach ($writing_module as $module)
                                                            <option value="{{ $module->id }}">{{ $module->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <svg class="arrow" width="12" height="12"
                                                        viewBox="0 0 12 12">
                                                        <path d="M2.5 4.5L6 8L9.5 4.5" stroke="#9a9388" stroke-width="1.6"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <div class="error" id="err-module">
                                                    <svg width="10" height="10" viewBox="0 0 12 12">
                                                        <circle cx="6" cy="6" r="5" stroke="#b33030"
                                                            stroke-width="1.3" />
                                                        <line x1="6" y1="3.5" x2="6"
                                                            y2="6.5" stroke="#b33030" stroke-width="1.3"
                                                            stroke-linecap="round" />
                                                        <circle cx="6" cy="8.5" r=".65" fill="#b33030" />
                                                    </svg>
                                                    Module is required
                                                </div>
                                            </div>

                                        </div>



                                        {{-- Right: Submit --}}
                                        <div
                                            style="padding:14px 18px;flex-shrink:0;align-self:stretch;display:flex;align-items:center;">
                                            <button type="submit" id="btn-submit"
                                                style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:9px;
                   font-family:'DM Sans',sans-serif;font-size:0.875rem;font-weight:600;
                   background:#c07a28;color:#fff;border:none;cursor:pointer;white-space:nowrap;transition:background .15s;"
                                                onmouseover="this.style.background='#e8993a'"
                                                onmouseout="this.style.background='#c07a28'">
                                                <svg width="14" height="14" viewBox="0 0 15 15" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <polyline points="2.5,8 6,11.5 12.5,4" />
                                                </svg>
                                                Submit
                                            </button>
                                        </div>

                                    </div>

                                    <div id="c1"></div>
                                    <div id="c2"></div>

                                </form>

                                {{-- Live Preview --}}
                                <div id="pv-section" class="pv-wrap" style="display:none;">
                                    <div class="pv-hdr">👁 Live Preview</div>
                                    <div class="pv-body" id="pv-body"></div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <div id="toast" class="toast"></div>

    <script>
        /* ═══════════════════════════════════════════════════════════
                                                       STATE
                                                    ═══════════════════════════════════════════════════════════ */
        let T1 = null,
            T2 = null;
        const fileStore = {
            1: new DataTransfer(),
            2: new DataTransfer()
        };

        const DEF = {
            1: {
                title: 'TASK 1',
                timeNote: 'You should spend about 20 minutes on this task.',
                topicNote: '',
                instruction: '',
                // giveReasons: '',
                wordReq: 'Write at least 150 words.',
            },
            2: {
                title: 'TASK 2',
                timeNote: 'You should spend about 40 minutes on this task.',
                topicNote: 'Write about the following topic:',
                instruction: '',
                giveReasons: 'Give reasons for your answer and include any relevant examples from your own knowledge or experience.',
                wordReq: 'Write at least 250 words.',
            }
        };

        function mkTask(n) {
            return {
                n,
                ...DEF[n],
                imgs: [],
                col: false
            };
        }

        /* ═══════════════════════════════════════════════════════════
           VALIDATION RULES
           image validation নেই — শুধু text field গুলো
        ═══════════════════════════════════════════════════════════ */
        const RULES = {
            1: [{
                    key: 'title',
                    label: 'Task 1 Title',
                    required: false,
                    minLength: 2,
                    maxLength: 255
                },
                {
                    key: 'time_note',
                    label: 'Task 1 Time Note',
                    required: false,
                    minLength: 3,
                    maxLength: 255
                },
                {
                    key: 'instruction',
                    label: 'Task 1 Instruction',
                    required: true,
                    minLength: 10,
                    maxLength: 5000
                },
                {
                    key: 'give_reasons',
                    label: 'Task 1 Give Reasons',
                    required: false,
                    minLength: 5,
                    maxLength: 2000
                },
                {
                    key: 'word_req',
                    label: 'Task 1 Word Req',
                    required: false,
                    minLength: 3,
                    maxLength: 100
                },
            ],
            2: [{
                    key: 'title',
                    label: 'Task 2 Title',
                    required: true,
                    minLength: 2,
                    maxLength: 255
                },
                {
                    key: 'time_note',
                    label: 'Task 2 Time Note',
                    required: false,
                    minLength: 3,
                    maxLength: 255
                },
                {
                    key: 'topic_note',
                    label: 'Task 2 Topic Note',
                    required: false,
                    minLength: 3,
                    maxLength: 255
                },
                {
                    key: 'instruction',
                    label: 'Task 2 Instruction',
                    required: true,
                    minLength: 10,
                    maxLength: 5000
                },
                {
                    key: 'give_reasons',
                    label: 'Task 2 Give Reasons',
                    required: true,
                    minLength: 5,
                    maxLength: 2000
                },
                {
                    key: 'word_req',
                    label: 'Task 2 Word Req',
                    required: false,
                    minLength: 3,
                    maxLength: 100
                },
            ]
        };

        /* ═══════════════════════════════════════════════════════════
           VALIDATE ONE FIELD
        ═══════════════════════════════════════════════════════════ */
        function validateField(taskN, rule, value) {
            let msg = '';
            const v = (value || '').trim();

            if (rule.required && v === '') {
                msg = `${rule.label} is required.`;
            } else if (v !== '' && rule.minLength && v.length < rule.minLength) {
                msg = `${rule.label} must be at least ${rule.minLength} characters.`;
            } else if (v !== '' && rule.maxLength && v.length > rule.maxLength) {
                msg = `${rule.label} must not exceed ${rule.maxLength} characters.`;
            }

            const el = document.querySelector(`[name="task${taskN}[${rule.key}]"]`);
            if (!el) return msg === '';

            const errId = `err-t${taskN}-${rule.key.replace(/_/g,'-')}`;
            let errEl = document.getElementById(errId);
            if (!errEl) {
                errEl = document.createElement('div');
                errEl.id = errId;
                errEl.className = 'jq-err-msg';
                el.parentNode.appendChild(errEl);
            }

            if (msg) {
                el.classList.add('input-error');
                el.classList.remove('input-valid');
                errEl.innerHTML = `<span>⚠</span>&nbsp;${msg}`;
                errEl.classList.add('show');
            } else {
                el.classList.remove('input-error');
                if (v !== '') el.classList.add('input-valid');
                errEl.innerHTML = '';
                errEl.classList.remove('show');
            }

            return msg === '';
        }

        /* ═══════════════════════════════════════════════════════════
           VALIDATE ALL FIELDS FOR ONE TASK
        ═══════════════════════════════════════════════════════════ */
        function validateTask(taskN) {
            const t = taskN === 1 ? T1 : T2;
            if (!t) return true;

            let allOk = true;
            RULES[taskN].forEach(rule => {
                const el = document.querySelector(`[name="task${taskN}[${rule.key}]"]`);
                const val = el ? el.value : '';
                if (!validateField(taskN, rule, val)) allOk = false;
            });

            // Card border color
            const card = taskN === 2 ?
                document.getElementById('t2-card') :
                document.querySelector('#c1 .task-card');
            if (card) card.classList.toggle('has-errors', !allOk);

            return allOk;
        }

        /* ═══════════════════════════════════════════════════════════
           LIVE VALIDATION — blur + real-time error clear
        ═══════════════════════════════════════════════════════════ */
        function attachLiveValidation() {
            [1, 2].forEach(taskN => {
                if (!(taskN === 1 ? T1 : T2)) return;
                RULES[taskN].forEach(rule => {
                    const el = document.querySelector(`[name="task${taskN}[${rule.key}]"]`);
                    if (!el || el._val) return;
                    el._val = true;

                    el.addEventListener('blur', function() {
                        validateField(taskN, rule, this.value);
                    });

                    el.addEventListener('input', function() {
                        if (this.classList.contains('input-error')) {
                            validateField(taskN, rule, this.value);
                        }
                        updateCharCounter(this, rule);
                    });
                });
            });
        }

        /* ═══════════════════════════════════════════════════════════
           CHARACTER COUNTER
        ═══════════════════════════════════════════════════════════ */
        function updateCharCounter(el, rule) {
            if (!rule.maxLength) return;
            const cid = 'cc_' + el.name.replace(/[\[\]]/g, '_');
            let cEl = document.getElementById(cid);
            if (!cEl) {
                cEl = document.createElement('div');
                cEl.id = cid;
                el.parentNode.appendChild(cEl);
            }
            const len = el.value.length;
            const pct = len / rule.maxLength;
            cEl.textContent = `${len} / ${rule.maxLength}`;
            cEl.className = 'char-counter' + (pct >= 1 ? ' limit' : pct >= 0.85 ? ' warn' : '');
        }

        function initCharCounters() {
            [1, 2].forEach(taskN => {
                if (!(taskN === 1 ? T1 : T2)) return;
                RULES[taskN].forEach(rule => {
                    const el = document.querySelector(`[name="task${taskN}[${rule.key}]"]`);
                    if (el) updateCharCounter(el, rule);
                });
            });
        }

        /* ═══════════════════════════════════════════════════════════
           ERROR BANNER
        ═══════════════════════════════════════════════════════════ */
        function collectErrors() {
            const errors = [];
            [1, 2].forEach(taskN => {
                if (!(taskN === 1 ? T1 : T2)) return;
                RULES[taskN].forEach(rule => {
                    const el = document.querySelector(`[name="task${taskN}[${rule.key}]"]`);
                    const val = (el ? el.value : '').trim();
                    if (rule.required && val === '') {
                        errors.push(`Task ${taskN} → ${rule.label} is required.`);
                    } else if (val !== '' && rule.minLength && val.length < rule.minLength) {
                        errors.push(
                            `Task ${taskN} → ${rule.label} must be at least ${rule.minLength} chars.`);
                    } else if (val !== '' && rule.maxLength && val.length > rule.maxLength) {
                        errors.push(
                            `Task ${taskN} → ${rule.label} must not exceed ${rule.maxLength} chars.`);
                    }
                });
            });
            return errors;
        }

        function showBanner(errors) {
            const banner = document.getElementById('val-banner');
            const list = document.getElementById('val-banner-list');
            if (!errors.length) {
                banner.classList.remove('show');
                return;
            }
            list.innerHTML = errors.map(e => `<li>${e}</li>`).join('');
            banner.classList.add('show');
            banner.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        /* ═══════════════════════════════════════════════════════════
           TOGGLE TASK 2
        ═══════════════════════════════════════════════════════════ */
        function toggleTask2() {
            const btn = document.getElementById('btn-t2');
            if (T2) {
                T2 = null;
                fileStore[2] = new DataTransfer();
                btn.innerHTML = '＋ Add Task 2';
                btn.className = 'btn btn-add';
            } else {
                T2 = mkTask(2);
                btn.innerHTML = '✕ Remove Task 2';
                btn.className = 'btn btn-remove';
                setTimeout(() => document.getElementById('c2').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                }), 80);
            }
            renderAll();
        }

        /* ═══════════════════════════════════════════════════════════
           FIELD SETTERS
        ═══════════════════════════════════════════════════════════ */
        function set(n, f, v) {
            const t = n === 1 ? T1 : T2;
            if (!t) return;
            t[f] = v;
            renderPreview();
        }

        function toggleCol(n) {
            const t = n === 1 ? T1 : T2;
            if (t) {
                t.col = !t.col;
                renderAll();
            }
        }

        /* ═══════════════════════════════════════════════════════════
           IMAGE HANDLING
        ═══════════════════════════════════════════════════════════ */
        function onUpload(n, inp) {
            const t = n === 1 ? T1 : T2;
            if (!t) return;
            Array.from(inp.files).forEach(f => {
                fileStore[n].items.add(f);
                const r = new FileReader();
                r.onload = e => {
                    t.imgs.push({
                        src: e.target.result,
                        name: f.name
                    });
                    renderAll();
                };
                r.readAsDataURL(f);
            });
            inp.value = '';
        }

        function rmImg(n, i) {
            const t = n === 1 ? T1 : T2;
            if (!t) return;
            const dt = new DataTransfer();
            Array.from(fileStore[n].files).forEach((f, idx) => {
                if (idx !== i) dt.items.add(f);
            });
            fileStore[n] = dt;
            t.imgs.splice(i, 1);
            renderAll();
        }

        /* ═══════════════════════════════════════════════════════════
           ESCAPE
        ═══════════════════════════════════════════════════════════ */
        function esc(s) {
            return String(s)
                .replace(/&/g, '&amp;').replace(/"/g, '&quot;')
                .replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        /* ═══════════════════════════════════════════════════════════
           BUILD CARD HTML
        ═══════════════════════════════════════════════════════════ */
        function cardHTML(t) {
            const n = t.n;
            const is2 = n === 2;

            const thumbs = t.imgs.map((img, i) =>
                `<div class="img-thumb">
           <img src="${img.src}" alt="">
           <button type="button" class="rm" onclick="rmImg(${n},${i})">✕</button>
         </div>`
            ).join('');

            const previewBox = t.imgs.length ?
                `<div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;width:100%;">${thumbs}</div>` :
                `<div style="font-size:1.8rem;opacity:.2;">🖼️</div><div>No images yet</div>`;

            return `
<div class="task-card${t.col ? ' collapsed' : ''}" ${is2 ? 'id="t2-card"' : ''}>

  <div class="task-header ${is2 ? 't2-hdr' : 't1-hdr'}" onclick="toggleCol(${n})">
    <span class="task-num ${is2 ? 't2-num' : 't1-num'}">Task ${n}</span>
    <span class="task-hdr-text">
      ${t.title || (is2 ? '<em style="opacity:.5;font-style:italic;">Untitled</em>' : 'Task 1')}
    </span>
    <span class="task-time-pill">${is2 ? '40 min' : '20 min'}</span>
    <span class="collapse-arrow">▾</span>
  </div>

  <div class="task-body">

    <div class="form-row">
      <div class="fg">
        <label class="fl">Task Title
          ${is2 ? '<span class="badge-req">Required</span>' : '<span class="badge-opt">Optional</span>'}
        </label>
        <input class="fi" name="task${n}[title]"
               ${is2 ? 'id="t2-title-input"' : ''}
               value="${esc(t.title)}"
               oninput="set(${n},'title',this.value)"
               placeholder="${is2 ? 'Enter Task 2 title (required)' : 'e.g. TASK 1'}"
               maxlength="255">
      </div>
      <div class="fg">
        <label class="fl">Time Note <span class="badge-opt">Optional</span></label>
        <input class="fi" name="task${n}[time_note]"
               value="${esc(t.timeNote)}"
               oninput="set(${n},'timeNote',this.value)"
               placeholder="You should spend about X minutes..."
               maxlength="255">
      </div>
    </div>

    ${is2 ? `
                                                        <div class="fg">
                                                          <label class="fl">Topic Note <span class="badge-opt">Optional</span></label>
                                                          <input class="fi" name="task${n}[topic_note]"
                                                                 value="${esc(t.topicNote)}"
                                                                 oninput="set(${n},'topicNote',this.value)"
                                                                 placeholder="Write about the following topic:"
                                                                 maxlength="255">
                                                        </div>` : ''}

    <div class="fg">
      <label class="fl">Instruction / Question Text <span class="badge-req">Required</span></label>
      <textarea class="fta" name="task${n}[instruction]"
                rows="5"
                oninput="set(${n},'instruction',this.value)"
                placeholder="Enter the full question or instruction here..."
                maxlength="5000">${esc(t.instruction)}</textarea>
    </div>

    {{-- ★ Give Reasons — instruction এর পরে ★ --}}
    <div class="fg">
      <label class="fl">Give Reasons <span class="badge-opt">Optional</span></label>
      <textarea class="fta" name="task${n}[give_reasons]"
                rows="3"
                oninput="set(${n},'giveReasons',this.value)"
                placeholder="Give reasons for your answer and include any relevant examples from your own knowledge or experience."
                maxlength="2000">${esc(t.giveReasons || '')}</textarea>
    </div>

    <div class="form-row">
      <div class="fg">
        <label class="fl">Word Requirement <span class="badge-opt">Optional</span></label>
        <input class="fi" name="task${n}[word_req]"
               value="${esc(t.wordReq)}"
               oninput="set(${n},'wordReq',this.value)"
               placeholder="Write at least X words."
               maxlength="100">
      </div>
    </div>

    <div class="fg">
      <label class="fl">Upload Chart / Image <span class="badge-opt">Optional</span></label>
      <div class="upload-grid">
        <div class="drop-zone${t.imgs.length ? ' has-file' : ''}"
             ondragover="this.classList.add('drag')"
             ondragleave="this.classList.remove('drag')"
             ondrop="this.classList.remove('drag')">
          <input type="file" accept="image/*" multiple onchange="onUpload(${n},this)">
          <div class="drop-icon">${t.imgs.length ? '🖼️' : '📎'}</div>
          <div class="drop-txt">${t.imgs.length ? t.imgs.length + ' image(s) selected' : 'Click or drag to upload'}</div>
          <div class="drop-hint">PNG, JPG, GIF — multiple allowed</div>
        </div>
        <div class="img-preview-box${t.imgs.length ? '' : ' empty'}">
          ${previewBox}
        </div>
      </div>
    </div>

  </div>
</div>`;
        }

        /* ═══════════════════════════════════════════════════════════
           RENDER
        ═══════════════════════════════════════════════════════════ */
        function renderAll() {
            document.getElementById('c1').innerHTML = T1 ? cardHTML(T1) : '';
            document.getElementById('c2').innerHTML = T2 ? cardHTML(T2) : '';
            attachLiveValidation();
            initCharCounters();
            renderPreview();
        }

        function renderPreview() {
            const sec = document.getElementById('pv-section');
            const body = document.getElementById('pv-body');
            const active = [T1, T2].filter(Boolean);
            if (!active.length) {
                sec.style.display = 'none';
                return;
            }
            sec.style.display = 'block';

            body.innerHTML = active.map(t => {
                const imgs = t.imgs.map(i => `<img class="pv-img" src="${i.src}" alt="">`).join('');
                const lines = t.instruction.replace(/\n/g, '<br>');
                const reasons = (t.giveReasons || '').replace(/\n/g, '<br>');
                const topic = (t.n === 2 && t.topicNote) ?
                    `<div class="pv-topic">${esc(t.topicNote)}</div>` : '';
                const reasonsHtml = reasons ?
                    `<div class="pv-reasons">
                 <div class="pv-reasons-lbl">Give Reasons</div>
                 ${reasons}
               </div>` : '';
                return `
<div class="pv-task">
  <div class="pv-title">${t.title || '<em style="opacity:.4">No title</em>'}</div>
  <div class="pv-time">${esc(t.timeNote)}</div>
  ${topic}
  <div class="pv-box">${lines || '<em style="opacity:.4">No instruction yet…</em>'}</div>
  ${reasonsHtml}
  ${imgs}
  <div class="pv-word">${esc(t.wordReq)}</div>
</div>`;
            }).join('');
        }

        /* ═══════════════════════════════════════════════════════════
           FORM SUBMIT
        ═══════════════════════════════════════════════════════════ */
        document.getElementById('wq-form').addEventListener('submit', function(e) {
            e.preventDefault();

            /* 1. Task 2 চাই */
            if (!T2) {
                const btn = document.getElementById('btn-t2');
                btn.classList.add('shake');
                setTimeout(() => btn.classList.remove('shake'), 600);
                document.querySelector('.wq-toolbar').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                showToast('⚠️ Task 2 is required — please add it.', 'err');
                return;
            }

            /* 2. Collapsed cards expand করো */
            if (T1 && T1.col) {
                T1.col = false;
                renderAll();
            }
            if (T2 && T2.col) {
                T2.col = false;
                renderAll();
            }

            /* 3. Validate */
            const ok1 = validateTask(1);
            const ok2 = validateTask(2);

            if (!ok1 || !ok2) {
                const errors = collectErrors();
                showBanner(errors);
                showToast('⚠️ Please fix all errors before submitting.', 'err');
                const firstErr = document.querySelector('.input-error');
                if (firstErr) {
                    firstErr.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    setTimeout(() => firstErr.focus(), 300);
                }
                return;
            }

            /* 4. Banner hide */
            document.getElementById('val-banner').classList.remove('show');

            /* 5. FormData — files manually attach করো */
            const fd = new FormData(this);
            Array.from(fileStore[1].files).forEach(f => fd.append('task1[images][]', f));
            Array.from(fileStore[2].files).forEach(f => fd.append('task2[images][]', f));

            /* 6. Loading */
            const submitBtn = document.getElementById('btn-submit');
            submitBtn.innerHTML = 'Submit…';
            submitBtn.disabled = true;

            /* 7. Fetch */
            fetch(this.action, {
                    method: 'POST',
                    body: fd,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => {
                    if (res.redirected) {
                        window.location.href = res.url;
                        return;
                    }
                    return res.text();
                })
                .then(html => {
                    if (html) {
                        document.open();
                        document.write(html);
                        document.close();
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('❌ Something went wrong. Try again.', 'err');
                    submitBtn.innerHTML = '✅ Submit Questions';
                    submitBtn.disabled = false;
                });
        });

        /* ═══════════════════════════════════════════════════════════
           TOAST
        ═══════════════════════════════════════════════════════════ */
        function showToast(msg, type) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.className = 'toast ' + (type === 'err' ? 'toast-err' : 'toast-ok');
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3500);
        }

        /* ═══════════════════════════════════════════════════════════
           INIT
        ═══════════════════════════════════════════════════════════ */
        T1 = mkTask(1);
        renderAll();

        @if (session('success'))
            setTimeout(() => showToast('✅ {{ session('success') }}', 'ok'), 400);
        @endif
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // $(document).ready(function() {

        //     $("form").on("submit", function(e) {
        //         let isValid = true;

        //         let day = $("#day-select").val();
        //         let module = $("#module-select").val();

        //         // Remove old error messages
        //         $(".error-msg").remove();

        //         if (day === "") {
        //             isValid = false;
        //             $("#day-select").after(
        //                 '<span class="error-msg" style="color:red;padding:20px;font-size:12px;">Day is Required</span>'
        //             );
        //         }

        //         if (module === "") {
        //             isValid = false;
        //             $("#module-select").after(
        //                 '<span class="error-msg" style="color:red;padding:20px;font-size:12px;">Module is Required</span>'
        //             );
        //         }

        //         if (!isValid) {
        //             e.preventDefault(); // stop form submit
        //         }
        //     });

        // });
        $(document).ready(function() {

            $("form").on("submit", function(e) {
                let isValid = true;

                let day = $("#day-select").val();
                let batch = $("#batch-select").val();
                let module = $("#module-select").val();

                // Hide all errors first
                $(".error").hide();

                if (day === "") {
                    isValid = false;
                    $("#err-day").show();
                }

                if (batch === "") {
                    isValid = false;
                    $("#err-batch").show();
                }

                if (module === "") {
                    isValid = false;
                    $("#err-module").show();
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });

        });
    </script>
@endsection
