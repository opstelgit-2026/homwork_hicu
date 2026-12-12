<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IELTS Writing Interface</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background-color: #fcfcfc;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* --- HEADER STYLING --- */
        .top-bar {
            background-color: #f4c2c2;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .timer,
        .audio-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .timer svg,
        .audio-status svg {
            width: 20px;
            height: 20px;
        }

        .finish-btn {
            background-color: transparent;
            border: 2px solid #333;
            padding: 8px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .finish-btn:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* --- MAIN CONTENT AREA --- */
        .main-content {
            flex: 1;
            padding: 20px 40px;
            overflow-y: auto;
            padding-bottom: 84px;
        }

        .task-view {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .task-view.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .instruction-box {
            border: 1px solid #b3b3b3;
            background-color: #f9f9f9;
            padding: 15px 20px;
            border-radius: 4px;
            margin-bottom: 25px;
        }

        .instruction-box h2 {
            margin: 0 0 10px 0;
            font-size: 20px;
            font-weight: normal;
        }

        .instruction-box p {
            margin: 0;
            font-size: 14px;
            color: #333;
        }

        .split-layout {
            display: flex;
            gap: 30px;
        }

        .prompt-side {
            flex: 1;
            font-size: 14px;
            line-height: 1.6;
            color: #000;
        }

        .prompt-side strong {
            display: block;
            margin-bottom: 15px;
        }

        .chart-placeholder {
            width: 100%;
            border: 1px solid #ccc;
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            padding: 10px;
        }

        .chart-placeholder img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .input-side {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* FIX 1: Textarea scrolls instead of growing */
        textarea {
            width: 100%;
            height: 450px;
            padding: 15px;
            border: 1px solid #b3b3b3;
            font-size: 15px;
            line-height: 1.5;
            resize: none;
            /* no manual resize */
            overflow-y: auto;
            /* scroll when content overflows */
            outline: none;
        }

        .word-count {
            margin-top: 8px;
            font-size: 13px;
            color: #555;
        }

        /* --- FOOTER NAVIGATION --- */
        .bottom-nav {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 15px 40px;
            border-top: 1px solid #e0e0e0;
            background-color: #fff;
        }

        .nav-left-tabs {
            display: flex;
            gap: 25px;
        }

        .nav-indicator {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            user-select: none;
        }

        .nav-indicator:hover {
            opacity: 0.8;
        }

        .nav-indicator .task-name {
            color: #555;
        }

        .nav-indicator .task-num {
            border: 1px solid #ccc;
            padding: 2px 7px;
            color: #333;
        }

        .nav-indicator.active .task-name {
            color: #008000;
        }

        .nav-indicator.active .task-num {
            border-color: #999;
        }

        .nav-indicator .inactive-text {
            color: #333;
        }

        .nav-indicator .inactive-sub {
            color: #888;
            font-weight: normal;
        }

        .nav-arrows {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            justify-content: flex-end;
        }

        .arrow-btn {
            width: 40px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: #fff;
            font-size: 18px;
        }

        .arrow-btn.dark {
            background-color: #2b3036;
            cursor: pointer;
        }

        .arrow-btn.light {
            background-color: #6c757d;
            cursor: default;
        }

        .nav-right-container {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        /* ================= Modal ================= */
        #start-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            font-family: Arial, sans-serif;
        }

        .bottom-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
        }

        /* ---- FOOTER ---- */
        .bottom-nav {
            flex-shrink: 0;
            bottom: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            z-index: 100;
        }

        /* ---- PREV / NEXT BUTTONS ---- */
        /* ---- FOOTER ---- */
        .bottom-nav {
            position: fixed;
            flex-shrink: 0;
            /* ✅ fixed এর বদলে এটা */
            height: 64px;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            z-index: 100;

        }

        /* ---- PREV / NEXT BUTTONS ---- */
        .nav-arrow-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            border: 1.5px solid #d1d5db;
            background: #f9fafb;
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 110px;
            justify-content: center;
        }

        .nav-arrow-btn:hover {
            border-color: #4f46e5;
            color: #4f46e5;
            background: #eef2ff;
        }

        .nav-arrow-btn.active {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
        }

        .nav-arrow-btn.active:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .nav-arrow-btn.disabled {
            opacity: 0.35;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ---- CENTER TABS ---- */
        .nav-tabs-center {
            display: flex;
            align-items: center;
            background: #f3f4f6;
            border-radius: 12px;
            padding: 5px 6px;
            border: 1px solid #e5e7eb;
        }

        .nav-tab {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 22px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .nav-tab:hover {
            background: #e5e7eb;
        }

        .nav-tab.active {
            background: #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.10);
        }

        .tab-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #6b7280;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .nav-tab.active .tab-num {
            background: #4f46e5;
            color: #ffffff;
        }

        .tab-label {
            font-size: 13px;
            font-weight: 500;
            color: #6b7280;
            transition: color 0.2s ease;
        }

        .nav-tab.active .tab-label {
            color: #1f2937;
            font-weight: 600;
        }

        .tab-divider {
            width: 1px;
            height: 20px;
            background: #d1d5db;
            margin: 0 2px;
        }

        .sv-page {
            max-width: 820px;
            margin: 0 auto;
            padding: 0 16px 60px;
        }

        .sv-page-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 0 20px;
            border-bottom: 1px solid #e4eaf2;
            margin-bottom: 28px;
        }

        .sv-page-header .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #6c757d;
            text-decoration: none;
            padding: 6px 14px;
            border: 1px solid #d0d7e2;
            border-radius: 6px;
            background: #fff;
            transition: all .15s;
            flex-shrink: 0;
        }

        .sv-page-header .back-btn:hover {
            background: #f0f5ff;
            border-color: #93b4f0;
            color: #1967d2;
        }

        .sv-page-header h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
            flex: 1;
        }

        .sv-module-badge {
            display: inline-flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .sv-module-badge .pb {
            display: inline-block;
            padding: 3px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .sv-module-badge .pb.p1 {
            background: #e8f0fe;
            color: #1967d2;
        }

        .sv-module-badge .pb.p2 {
            background: #e6f4ea;
            color: #188038;
        }

        .sv-module-badge .pb.p3 {
            background: #fef7e0;
            color: #b06000;
        }

        .sv-part {
            background: #fff;
            border: 1px solid #e4eaf2;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .05);
        }

        .sv-part-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 22px;
            border-bottom: 1px solid #e4eaf2;
        }

        .sv-part-num {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .sv-part-num.p1 {
            background: #1967d2;
        }

        .sv-part-num.p2 {
            background: #188038;
        }

        .sv-part-num.p3 {
            background: #b06000;
        }

        .sv-part-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .sv-part-label.p1 {
            color: #1967d2;
        }

        .sv-part-label.p2 {
            color: #188038;
        }

        .sv-part-label.p3 {
            color: #b06000;
        }

        .sv-part-body {
            padding: 20px 22px 22px;
        }

        /* ── Shared elements ── */
        .vw-disc-header {
            display: block;
            font-weight: 700;
            font-size: 15px;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        .vw-disc-sub {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            background: #fef7e0;
            color: #b06000;
            padding: 2px 10px;
            border-radius: 4px;
            margin-bottom: 12px;
        }

        .vw-disc-sub.example-badge {
            background: #e2e8f0;
            color: #718096;
        }

        /* ── Part 1: group card wrapping title + bullets ── */
        .vw-group {
            background: #f8fafc;
            border: 1px solid #e4eaf2;
            border-radius: 8px;
            padding: 10px 14px;
            margin-top: 10px;
            margin-bottom: 4px;
        }

        .vw-group-title {
            display: block;
            font-weight: 700;
            color: #1a1a2e;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .vw-bullet {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 3px 0 3px 4px;
            color: #2d3748;
            font-size: 14px;
            line-height: 1.7;
        }

        .vw-bullet::before {
            content: "›";
            color: #4a90e2;
            flex-shrink: 0;
            font-size: 16px;
        }

        .vw-spacer {
            height: 10px;
        }

        /* ── Part 2 specific ── */
        .vw-p2-card {
            border: 1px solid #e0e7ff;
            border-radius: 10px;
            padding: 14px 18px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(74, 144, 226, .10);
            margin-bottom: 12px;
        }

        .vw-p2-title {
            display: block;
            font-weight: 700;
            font-size: 16px;
            color: #1a1a2e;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e0e7ff;
        }

        .vw-p2-instruction {
            display: block;
            color: #5f6d7e;
            font-style: italic;
            font-size: 13px;
            padding: 7px 12px;
            background: #f0f5ff;
            border-left: 3px solid #93b4f0;
            border-radius: 0 5px 5px 0;
            margin-bottom: 12px;
            line-height: 1.65;
        }

        .vw-should-say {
            display: block;
            font-weight: 700;
            color: #4a90e2;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-top: 10px;
            margin-bottom: 6px;
        }

        .vw-and {
            display: block;
            color: #856404;
            font-style: italic;
            font-size: 14px;
            padding: 7px 14px;
            background: #fffbf0;
            border-left: 3px solid #ffc107;
            border-radius: 0 5px 5px 0;
            margin-top: 10px;
        }

        .sv-empty {
            text-align: center;
            padding: 40px 20px;
            color: #adb5bd;
            font-size: 14px;
            font-style: italic;
        }
    </style>

</head>

<body>

    <div class="top-bar">
        <div class="top-bar-left">
            <div class="timer">
                ⏳
                <span id="timer-text">60 : 00 minutes remaining</span>
            </div>
        </div>
        <button class="finish-btn" id="finish-btn">
            Finish Test →
        </button>
    </div>


    <form id="exam-form" action="{{ route('SpeakingTest.speaking_test_store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf

        <input type="hidden" class="id" name="student_id" value="{{ $student_id }}">
        <input type="hidden" class="test_id" name="test_id" value="{{ $speaking_module_id }}">
        <input type="hidden" class="day_id" name="day_id" value="{{ $day_assign_module_day_id }}">
        <main class="main-content">

            <!-- TASK 1 -->
            <div id="task1-view" class="task-view active">
                <div class="instruction-box">
                    <h2>Part 1</h2>
                    <p>The examiner asks you about yourself, your home, work or studies and other familiar topics.</p>
                </div>
                <div class="split-layout">
                    <div class="prompt-side">

                        {{-- <strong> The graph below gives information on the numbers of participants for different
                            activities at one social centre in Melbourne, Australia for the period 2000 to
                            2020.</strong>
                        <strong>
                            Summarise the information by selecting and reporting the main features, and make comparisons
                            where relevant.</strong>

                        <strong>Write at least 150 words.</strong>

                        <div class="chart-placeholder">
                            <img src="{{ asset('/public/image/zero_one_reading.jpg') }}" alt="Task 1 Bar Chart">
                        </div> --}}
                        @if ($module->part1_questions)
                            <div class="sv-part">
                                <div class="sv-part-header">
                                    <span class="sv-part-num p1">1</span>
                                    <span class="sv-part-label p1">Part 1 — Introduction &amp; Interview</span>
                                </div>
                                <div class="sv-part-body" id="sv-p1-body"></div>
                            </div>
                        @endif
                    </div>
                    {{-- <div class="input-side">
                        <textarea id="task1-input" name="part_one_attempted" placeholder="Write your Task 1 Speaking answer here..."></textarea>
                        <div class="word-count">Word Count: <span id="count1">0</span></div>
                        <input type="hidden" id="part1" name="part_one_word_count">
                    </div> --}}
                    <div class="input-side">
                        <textarea style="display: none;" id="task1-input" placeholder="Write your Task 1 Speaking answer here..."></textarea>
                        {{-- <div class="word-count">Word Count: <span id="count1">0</span></div>
                        <input type="hidden" id="part1" name="part_one_word_count"> --}}

                        {{-- Audio Recorder --}}
                        <div class="audio-recorder-box"
                            style="margin-top: 14px; border: 1px solid #ddd; border-radius: 10px; padding: 16px; background: #fff;">

                            <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                                <div id="rec-dot"
                                    style="width:10px; height:10px; border-radius:50%; background:#ccc; transition:background 0.3s;">
                                </div>
                                <span id="rec-label" style="font-size:13px; color:#666;">Ready to record</span>
                                <span id="rec-timer"
                                    style="margin-left:auto; font-size:13px; font-weight:600; color:#333;">00:00</span>
                            </div>

                            <div id="waveform"
                                style="height:48px; background:#f5f5f5; border-radius:8px; margin-bottom:12px; display:flex; align-items:center; justify-content:center; gap:2px; overflow:hidden; padding:0 8px;">
                                <span id="wave-placeholder" style="font-size:12px; color:#aaa;">Press record to
                                    start</span>
                            </div>

                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                <button type="button" id="btn-record"
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:pointer; font-size:13px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="red">
                                        <circle cx="12" cy="12" r="8" />
                                    </svg> Record
                                </button>
                                <button type="button" id="btn-stop" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                    </svg> Stop
                                </button>
                                <button type="button" id="btn-play" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="5,3 19,12 5,21" />
                                    </svg> Play
                                </button>
                                <button type="button" id="btn-clear" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14H6L5 6" />
                                    </svg> Clear
                                </button>
                            </div>

                            <div id="audio-player-wrap" style="display:none; margin-top:12px;">
                                <audio id="audio-player" controls style="width:100%; border-radius:8px;"></audio>
                            </div>

                            {{-- Hidden input — audio file submit হবে --}}
                            <input type="hidden" id="audio-base64" name="speaking_audio_part_one">
                            <p id="rec-ready-msg" style="display:none; margin-top:8px; font-size:12px; color:green;">
                                Recording ready — will be submitted with form.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TASK 2 -->
            <div id="task2-view" class="task-view">
                <div class="instruction-box">
                    <h2>Part 2</h2>
                    <p>You will have to talk about the topic for one to two minutes. You have one minute to think about
                        what you are going to say. You can make some notes to help you if you wish.</p>
                </div>
                <div class="split-layout">
                    <div class="prompt-side">
                        @if ($module->part2_questions)
                            <div class="sv-part">
                                <div class="sv-part-header">
                                    <span class="sv-part-num p2">2</span>
                                    <span class="sv-part-label p2">Part 2 — Individual Long Turn</span>
                                </div>
                                <div class="sv-part-body" id="sv-p2-body"></div>
                            </div>
                        @endif
                    </div>

                    {{-- <div class="input-side">
                        <textarea id="task2-input" name="part_two_attempted" placeholder="Write your Task 2 speaking answer here..."></textarea>
                        <div class="word-count">Word Count: <span id="count2">0</span></div>
                        <input type="hidden" id="part2" name="part_two_word_count">
                    </div> --}}
                    <div class="input-side">
                        <textarea style="display: none;" id="task2-input" placeholder="Write your Task 1 Speaking answer here..."></textarea>
                        {{-- <div class="word-count">Word Count: <span id="count1">0</span></div>
                        <input type="hidden" id="part1" name="part_one_word_count"> --}}

                        {{-- Audio Recorder --}}
                        <div class="audio-recorder-box"
                            style="margin-top: 14px; border: 1px solid #ddd; border-radius: 10px; padding: 16px; background: #fff;">

                            <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                                <div id="rec-dot-two"
                                    style="width:10px; height:10px; border-radius:50%; background:#ccc; transition:background 0.3s;">
                                </div>
                                <span id="rec-label-two" style="font-size:13px; color:#666;">Ready to record</span>
                                <span id="rec-timer-two"
                                    style="margin-left:auto; font-size:13px; font-weight:600; color:#333;">00:00</span>
                            </div>

                            <div id="waveform-two"
                                style="height:48px; background:#f5f5f5; border-radius:8px; margin-bottom:12px; display:flex; align-items:center; justify-content:center; gap:2px; overflow:hidden; padding:0 8px;">
                                <span id="wave-placeholder-two" style="font-size:12px; color:#aaa;">Press record to
                                    start</span>
                            </div>

                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                <button type="button" id="btn-record-two"
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:pointer; font-size:13px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="red">
                                        <circle cx="12" cy="12" r="8" />
                                    </svg> Record
                                </button>
                                <button type="button" id="btn-stop-two" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                    </svg> Stop
                                </button>
                                <button type="button" id="btn-play-two" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="5,3 19,12 5,21" />
                                    </svg> Play
                                </button>
                                <button type="button" id="btn-clear-two" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14H6L5 6" />
                                    </svg> Clear
                                </button>
                            </div>

                            <div id="audio-player-wrap-two" style="display:none; margin-top:12px;">
                                <audio id="audio-player-two" controls style="width:100%; border-radius:8px;"></audio>
                            </div>

                            {{-- Hidden input — audio file submit হবে --}}
                            <input type="hidden" id="audio-base64-two" name="speaking_audio_part_two">
                            <p id="rec-ready-msg-two"
                                style="display:none; margin-top:8px; font-size:12px; color:green;">
                                Recording ready — will be submitted with form.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TASK 3 -->
            <div id="task3-view" class="task-view">
                <div class="instruction-box">
                    <h2>Part 3</h2>
                    <p></p>
                </div>
                <div class="split-layout">
                    <div class="prompt-side">
                        @if ($module->part3_questions)
                            <div class="sv-part">
                                <div class="sv-part-header">
                                    <span class="sv-part-num p3">3</span>
                                    <span class="sv-part-label p3">Part 3 — Two-way Discussion</span>
                                </div>
                                <div class="sv-part-body" id="sv-p3-body"></div>
                            </div>
                        @endif
                    </div>

                    {{-- <div class="input-side">
                        <textarea id="task3-input" name="part_three_attempted" placeholder="Write your Task 3 speaking answer here..."></textarea>
                        <div class="word-count">Word Count: <span id="count3">0</span></div>
                        <input type="hidden" id="part3" name="part_three_word_count">
                    </div> --}}
                    <div class="input-side">
                        <textarea style="display: none;" id="task3-input" placeholder="Write your Task 1 Speaking answer here..."></textarea>
                        {{-- <div class="word-count">Word Count: <span id="count1">0</span></div>
                        <input type="hidden" id="part1" name="part_one_word_count"> --}}

                        {{-- Audio Recorder --}}
                        <div class="audio-recorder-box"
                            style="margin-top: 14px; border: 1px solid #ddd; border-radius: 10px; padding: 16px; background: #fff;">

                            <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                                <div id="rec-dot-three"
                                    style="width:10px; height:10px; border-radius:50%; background:#ccc; transition:background 0.3s;">
                                </div>
                                <span id="rec-label-three" style="font-size:13px; color:#666;">Ready to record</span>
                                <span id="rec-timer-three"
                                    style="margin-left:auto; font-size:13px; font-weight:600; color:#333;">00:00</span>
                            </div>

                            <div id="waveform-three"
                                style="height:48px; background:#f5f5f5; border-radius:8px; margin-bottom:12px; display:flex; align-items:center; justify-content:center; gap:2px; overflow:hidden; padding:0 8px;">
                                <span id="wave-placeholder-three" style="font-size:12px; color:#aaa;">Press record to
                                    start</span>
                            </div>

                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                <button type="button" id="btn-record-three"
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:pointer; font-size:13px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="red">
                                        <circle cx="12" cy="12" r="8" />
                                    </svg> Record
                                </button>
                                <button type="button" id="btn-stop-three" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                        <rect x="4" y="4" width="16" height="16" rx="2" />
                                    </svg> Stop
                                </button>
                                <button type="button" id="btn-play-three" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="5,3 19,12 5,21" />
                                    </svg> Play
                                </button>
                                <button type="button" id="btn-clear-three" disabled
                                    style="display:flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; border:1px solid #ccc; background:transparent; cursor:not-allowed; font-size:13px; color:#aaa;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14H6L5 6" />
                                    </svg> Clear
                                </button>
                            </div>

                            <div id="audio-player-wrap-three" style="display:none; margin-top:12px;">
                                <audio id="audio-player-three" controls
                                    style="width:100%; border-radius:8px;"></audio>
                            </div>

                            {{-- Hidden input — audio file submit হবে --}}
                            <input type="hidden" id="audio-base64-three" name="speaking_audio_part_three">
                            <p id="rec-ready-msg-three"
                                style="display:none; margin-top:8px; font-size:12px; color:green;">
                                Recording ready — will be submitted with form.</p>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </form>

    <!-- PROFESSIONAL FOOTER -->
    <footer class="bottom-nav">
        <button id="btn-prev" class="nav-arrow-btn disabled">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6" />
            </svg>
            <span>Previous</span>
        </button>

        <div class="nav-tabs-center">
            <div id="tab-task1" class="nav-tab active" onclick="showTask1()">
                <span class="tab-num">1</span>
                <span class="tab-label">Part 1</span>
            </div>
            <div class="tab-divider"></div>
            <div id="tab-task2" class="nav-tab" onclick="showTask2()">
                <span class="tab-num">2</span>
                <span class="tab-label">Part 2</span>
            </div>
            <div class="tab-divider"></div>
            <div id="tab-task3" class="nav-tab" onclick="showTask3()">
                <span class="tab-num">3</span>
                <span class="tab-label">Part 3</span>
            </div>
        </div>

        <button id="btn-next" class="nav-arrow-btn active">
            <span>Next</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6" />
            </svg>
        </button>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // document.addEventListener("DOMContentLoaded", function() {
        //     const modal = document.getElementById('start-modal');
        //     const startBtn = document.getElementById('start-exam-btn');

        //     const audio = document.getElementById('exam-audio');
        //     const timerText = document.getElementById('timer-text');
        //     const finishBtn = document.getElementById('finish-btn');
        //     const audioStatusText = document.getElementById('audio-status-text');

        //     let timerInterval = null;
        //     let timeInSeconds = 60 * 60; // 60 minutes
        //     let examStarted = false;

        //     /* Page Load */
        //     window.onload = function() {
        //         modal.style.display = 'flex';
        //     };

        //     startBtn.addEventListener('click', function() {

        //         const studentId = $('#student-id').val().trim();
        //         $('.id').val(studentId);

        //         if (studentId === '') {
        //             alert('Please enter your ID');
        //             return;
        //         }

        //         $.ajax({
        //             url: "{{ route('student_module.exits') }}",
        //             type: "GET",
        //             data: {
        //                 student_id: studentId,
        //                 _token: $('meta[name="csrf-token"]').attr('content')
        //             },
        //             success: function(response) {

        //                 console.log("Server response:", Object.keys(response).length > 0 ?
        //                     response : "Empty response");

        //                 if (Object.keys(response).length > 0) {
        //                     console.log("Student ID is valid. Starting exam...");
        //                     $('#error-message').html('');

        //                     examStarted = true;
        //                     modal.style.display = 'none';

        //                     timerInterval = setInterval(function() {

        //                         if (timeInSeconds > 0) {
        //                             timeInSeconds--;

        //                             const minutes = Math.floor(timeInSeconds / 60);
        //                             const seconds = timeInSeconds % 60;

        //                             timerText.textContent =
        //                                 `${minutes} : ${seconds.toString().padStart(2, '0')} minutes remaining`;

        //                         } else {
        //                             endExam();
        //                         }

        //                     }, 1000);

        //                 } else {
        //                     $('#error-message').html('<strong>Invalid Student ID!</strong>');
        //                 }

        //             },
        //             error: function() {
        //                 $('#error-message').html(
        //                     '<strong>Server Error! Please try again.</strong>');
        //             }
        //         });

        //     });

        //     document.getElementById("finish-btn").addEventListener("click", function() {
        //         Swal.fire({
        //             title: 'Finish Exam?',
        //             text: "You won't be able to change your answers!",
        //             icon: 'warning',
        //             showCancelButton: true,
        //             confirmButtonColor: '#4CAF50',
        //             cancelButtonColor: '#d33',
        //             confirmButtonText: 'Yes, submit it!',
        //             cancelButtonText: 'Cancel'
        //         }).then((result) => {
        //             if (result.isConfirmed) {
        //                 document.getElementById("exam-form").submit();
        //                 endExam();
        //             }
        //         });
        //     });

        //     function endExam() {
        //         clearInterval(timerInterval);
        //         // audio.pause();
        //         // audioStatusText.textContent = "Audio stopped";
        //     }

        // });
        document.addEventListener("DOMContentLoaded", function() {

            const timerText = document.getElementById('timer-text');
            const finishBtn = document.getElementById('finish-btn');

            let timerInterval = null;
            let timeInSeconds = 60 * 60; // 60 minutes

            /* Page load -> start timer */
            startTimer();

            function startTimer() {
                timerInterval = setInterval(function() {

                    if (timeInSeconds > 0) {

                        timeInSeconds--;

                        const minutes = Math.floor(timeInSeconds / 60);
                        const seconds = timeInSeconds % 60;

                        timerText.textContent =
                            `${minutes} : ${seconds.toString().padStart(2, '0')} minutes remaining`;

                    } else {
                        endExam();
                        // document.getElementById("exam-form").submit();
                            timerText.innerHTML = `
                        <span style="color:red; font-weight:bold;">
                            Time Over. If you have answered everything, click Finish Test to submit.
                            If not, complete it and then click Finish Test to submit.
                            Next time, try to finish the exam within the time limit.
                        </span>
                    `;
                    }

                }, 1000);
            }

            /* Finish button */
            finishBtn.addEventListener("click", function() {

                Swal.fire({
                    title: 'Finish Exam?',
                    text: "You won't be able to change your answers!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4CAF50',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, submit it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {

                    if (result.isConfirmed) {
                        endExam();
                        document.getElementById("exam-form").submit();
                    }

                });

            });

            function endExam() {
                clearInterval(timerInterval);
            }

        });
    </script>

    {{-- <script>
        function countWords(text) {
            return text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
        }

        document.getElementById('task1-input').addEventListener('input', function() {
            document.getElementById('count1').textContent = countWords(this.value);
            document.getElementById('part1').value = countWords(this.value);
        });

        document.getElementById('task2-input').addEventListener('input', function() {
            document.getElementById('count2').textContent = countWords(this.value);
            document.getElementById('part2').value = countWords(this.value);
        });

        document.getElementById('task3-input').addEventListener('input', function() {
            document.getElementById('count3').textContent = countWords(this.value);
            document.getElementById('part3').value = countWords(this.value);
        });

        // =====================
        // NAVIGATION
        // =====================
        let currentTask = 1;

        function updateArrows() {
            const prev = document.getElementById('btn-prev');
            const next = document.getElementById('btn-next');

            // PREV button
            if (currentTask === 1) {
                prev.classList.remove('active');
                prev.classList.add('disabled');
                prev.onclick = null;
            } else {
                prev.classList.add('active');
                prev.classList.remove('disabled');
                prev.onclick = function() {
                    if (currentTask === 2) showTask1();
                    else if (currentTask === 3) showTask2();
                };
            }

            // NEXT button
            if (currentTask === 3) {
                next.classList.remove('active');
                next.classList.add('disabled');
                next.onclick = null;
            } else {
                next.classList.add('active');
                next.classList.remove('disabled');
                next.onclick = function() {
                    if (currentTask === 1) showTask2();
                    else if (currentTask === 2) showTask3();
                };
            }
        }

        function showTask1() {
            currentTask = 1;
            document.getElementById('task1-view').classList.add('active');
            document.getElementById('task2-view').classList.remove('active');
            document.getElementById('task3-view').classList.remove('active');
            document.getElementById('tab-task1').classList.add('active');
            document.getElementById('tab-task2').classList.remove('active');
            document.getElementById('tab-task3').classList.remove('active');
            updateArrows();
        }

        function showTask2() {
            currentTask = 2;
            document.getElementById('task2-view').classList.add('active');
            document.getElementById('task1-view').classList.remove('active');
            document.getElementById('task3-view').classList.remove('active');
            document.getElementById('tab-task2').classList.add('active');
            document.getElementById('tab-task1').classList.remove('active');
            document.getElementById('tab-task3').classList.remove('active');
            updateArrows();
        }

        function showTask3() {
            currentTask = 3;
            document.getElementById('task3-view').classList.add('active');
            document.getElementById('task1-view').classList.remove('active');
            document.getElementById('task2-view').classList.remove('active');
            document.getElementById('tab-task3').classList.add('active');
            document.getElementById('tab-task1').classList.remove('active');
            document.getElementById('tab-task2').classList.remove('active');
            updateArrows();
        }

        // Initialize arrows on page load
        updateArrows();
    </script> --}}
    <script>
        function countWords(text) {
            return text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
        }

        document.getElementById('task1-input').addEventListener('input', function() {
            document.getElementById('count1').textContent = countWords(this.value);
            document.getElementById('part1').value = countWords(this.value);
        });

        document.getElementById('task2-input').addEventListener('input', function() {
            document.getElementById('count2').textContent = countWords(this.value);
            document.getElementById('part2').value = countWords(this.value);
        });

        document.getElementById('task3-input').addEventListener('input', function() {
            document.getElementById('count3').textContent = countWords(this.value);
            document.getElementById('part3').value = countWords(this.value);
        });

        // =====================
        // NAVIGATION
        // Part 2 is always the starting/default view.
        // Part 1 has no question set, so it's not a real destination —
        // clicking its tab just shows a message instead of switching.
        // Part 2 and Part 3 are the only required, navigable parts.
        // =====================
        let currentTask = 2;

        function updateArrows() {
            const prev = document.getElementById('btn-prev');
            const next = document.getElementById('btn-next');

            // PREV button — Part 2 is the first real part, so Prev is disabled there
            if (currentTask === 2) {
                prev.classList.remove('active');
                prev.classList.add('disabled');
                prev.onclick = null;
            } else {
                prev.classList.add('active');
                prev.classList.remove('disabled');
                prev.onclick = function() {
                    showTask2();
                };
            }

            // NEXT button
            if (currentTask === 3) {
                next.classList.remove('active');
                next.classList.add('disabled');
                next.onclick = null;
            } else {
                next.classList.add('active');
                next.classList.remove('disabled');
                next.onclick = function() {
                    showTask3();
                };
            }
        }

        // Part 1 tab click — no real switch, just an info message.
        // Part 1 tab click — no real switch, just an info message.
        function showTask1() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'Part 1 not required',
                    text: 'This test has no Part 1 question. It starts directly with Part 2 and Part 3.',
                    confirmButtonColor: '#4f46e5'
                });
            } else {
                alert('This test has no Part 1 question. It starts directly with Part 2 and Part 3.');
            }
            // Stay on the current task — Part 1 is never actually shown.
        }

        function showTask2() {
            currentTask = 2;
            document.getElementById('task2-view').classList.add('active');
            document.getElementById('task1-view').classList.remove('active');
            document.getElementById('task3-view').classList.remove('active');
            document.getElementById('tab-task2').classList.add('active');
            document.getElementById('tab-task1').classList.remove('active');
            document.getElementById('tab-task3').classList.remove('active');
            updateArrows();
        }

        function showTask3() {
            currentTask = 3;
            document.getElementById('task3-view').classList.add('active');
            document.getElementById('task1-view').classList.remove('active');
            document.getElementById('task2-view').classList.remove('active');
            document.getElementById('tab-task3').classList.add('active');
            document.getElementById('tab-task1').classList.remove('active');
            document.getElementById('tab-task2').classList.remove('active');
            updateArrows();
        }

        // Initialize: start on Part 2, arrows reflect that
        document.getElementById('task2-view').classList.add('active');
        document.getElementById('task1-view').classList.remove('active');
        document.getElementById('task3-view').classList.remove('active');
        document.getElementById('tab-task2').classList.add('active');
        document.getElementById('tab-task1').classList.remove('active');
        document.getElementById('tab-task3').classList.remove('active');
        updateArrows();
    </script>
    <script>
        (function() {
            'use strict';

            var RAW = {
                p1: @json($module->part1_questions ?? ''),
                p2: @json($module->part2_questions ?? ''),
                p3: @json($module->part3_questions ?? '')
            };

            function esc(s) {
                return String(s || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
            }

            /* ── Normalize raw string from DB ──
               Handles all possible line-break encodings:
               1. Literal \n (already correct)
               2. \\n  (double-escaped from JSON)
               3. \r\n (Windows line endings)
               4. * without preceding newline → insert newline before *
               5. EXAMPLE without preceding newline → insert newline before EXAMPLE
            */
            function normalize(raw) {
                if (!raw) return '';
                var s = String(raw);
                // Step 1: fix escape sequences from JSON transport
                s = s.replace(/\\r\\n/g, '\n');
                s = s.replace(/\\n/g, '\n');
                s = s.replace(/\\r/g, '');
                // Step 2: fix Windows line endings
                s = s.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
                // Step 3: inject newline before EXAMPLE if missing
                s = s.replace(/([^\n])EXAMPLE/g, '$1\nEXAMPLE');
                // Step 4: inject newline AFTER EXAMPLE if next char is not newline
                s = s.replace(/EXAMPLE([^\n])/g, 'EXAMPLE\n$1');
                // Step 5: inject newline before every "* " bullet if missing
                s = s.replace(/([^\n])\* /g, '$1\n* ');
                // Step 6: inject newline before "You should say:" if missing
                s = s.replace(/([^\n])(You should say:)/gi, '$1\n$2');
                // Step 7: "and explain" always on own line (not "and where/when" inside bullets)
                s = s.replace(/([^\n])(and explain)/gi, '$1\n$2');
                // Step 8: collapse 3+ newlines to max 2
                s = s.replace(/\n{3,}/g, '\n\n');
                return s.trim();
            }

            /* ════════════════════════════════════════════════════
               PART 1 RENDERER
               ─────────────────────────────────────────────────
               Raw format:
                 [optional intro text]        → vw-disc-header
                 EXAMPLE                      → example-badge
                 Topic Name                   → vw-group opens, title inside
                 * bullet text                → vw-bullet (inside same group)
                 * bullet text
                 (blank line)                 → group closes, spacer
                 Topic Name 2                 → new group opens
                 * bullet ...
               ─────────────────────────────────────────────────
               KEY FIX: topic line opens a vw-group div and keeps
               groupOpen=true so bullets land INSIDE that group.
            ════════════════════════════════════════════════════ */
            function renderP1(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';

                var lines = raw.trim().split('\n');
                var html = '';
                var intro = [];
                var start = 0;
                var groupOpen = false;

                /* 1. Collect optional intro lines (before EXAMPLE or first bullet) */
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === 'EXAMPLE' || /^\*\s/.test(t)) {
                        start = i;
                        break;
                    }
                    if (t !== '') intro.push(t);
                    start = i + 1;
                }
                if (intro.length) {
                    html += '<span class="vw-disc-header">' + esc(intro.join(' ')) + '</span>';
                }

                /* 2. Main loop */
                for (var j = start; j < lines.length; j++) {
                    var t2 = lines[j].trim();

                    /* blank line → close group + spacer */
                    if (t2 === '') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }

                    /* EXAMPLE badge → close group first */
                    if (t2 === 'EXAMPLE') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<span class="vw-disc-sub example-badge">Example</span>';
                        continue;
                    }

                    /* bullet → must be inside a group */
                    if (/^\*\s/.test(t2)) {
                        if (!groupOpen) {
                            /* orphan bullet: open a group without a title */
                            html += '<div class="vw-group">';
                            groupOpen = true;
                        }
                        html += '<div class="vw-bullet">' + esc(t2.slice(2)) + '</div>';
                        continue;
                    }

                    /* Topic title line:
                       - close any previous group
                       - open a new group
                       - write the title INSIDE
                       - keep groupOpen = true  ← so bullets go inside this group */
                    if (groupOpen) {
                        html += '</div>';
                        groupOpen = false;
                    }
                    html += '<div class="vw-group">' +
                        '<span class="vw-group-title">' + esc(t2) + '</span>';
                    groupOpen = true; /* intentionally NOT closed here */
                }

                if (groupOpen) html += '</div>';
                return html;
            }

            /* ════════════════════════════════════════════════════
               PART 2 RENDERER
               ─────────────────────────────────────────────────
               Raw format:
                 Describe the topic card      → vw-p2-title  (first plain line)
                 You will have to talk about… → vw-p2-instruction (next plain lines)
                 (blank line)
                 You should say:              → vw-should-say
                 * bullet                     → vw-bullet
                 and explain why…             → vw-and
               ─────────────────────────────────────────────────
               Everything from "You should say:" onwards lives
               inside ONE vw-p2-card that wraps the whole block.
               Plain lines after the title are instructions shown
               as a blue italic bar INSIDE the card.
            ════════════════════════════════════════════════════ */
            function renderP2(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';

                var lines = raw.trim().split('\n');
                var html = '';
                var cardOpen = false; /* vw-p2-card open? */
                var titleDone = false; /* first plain line consumed as title? */

                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();

                    /* blank line → close card if open, add spacer */
                    if (t === '') {
                        if (cardOpen) {
                            html += '</div>';
                            cardOpen = false;
                            titleDone = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }

                    /* open card on first non-blank line if not already open */
                    if (!cardOpen) {
                        html += '<div class="vw-p2-card">';
                        cardOpen = true;
                        titleDone = false;
                    }

                    /* "You should say:" keyword */
                    if (t.toLowerCase() === 'you should say:') {
                        html += '<span class="vw-should-say">You should say:</span>';
                        continue;
                    }

                    /* "and …" line */
                    if (/^and\s/i.test(t)) {
                        html += '<span class="vw-and">' + esc(t) + '</span>';
                        continue;
                    }

                    /* bullet */
                    if (/^\*\s/.test(t)) {
                        html += '<div class="vw-bullet">' + esc(t.slice(2)) + '</div>';
                        continue;
                    }

                    /* plain text:
                       first occurrence  → card title (bold heading)
                       subsequent ones   → instruction (blue italic bar) */
                    if (!titleDone) {
                        html += '<span class="vw-p2-title">' + esc(t) + '</span>';
                        titleDone = true;
                    } else {
                        html += '<span class="vw-p2-instruction">' + esc(t) + '</span>';
                    }
                }

                if (cardOpen) html += '</div>';
                return html;
            }

            /* ════════════════════════════════════════════════════
               PART 3 RENDERER (unchanged — was already correct)
            ════════════════════════════════════════════════════ */
            function renderP3(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';

                var lines = raw.trim().split('\n');
                var html = '';
                var hd = false;
                var groupOpen = false;

                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();

                    if (t === '') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }
                    if (!hd && t.toLowerCase().startsWith('discussion topics')) {
                        html += '<span class="vw-disc-header">' + esc(t) + '</span>';
                        hd = true;
                        continue;
                    }
                    if (t.indexOf('&') !== -1 && !/^\*/.test(t) && t.length < 120) {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<span class="vw-disc-sub">' + esc(t) + '</span>';
                        continue;
                    }
                    if (/^\*\s/.test(t)) {
                        if (!groupOpen) {
                            html += '<div class="vw-group">';
                            groupOpen = true;
                        }
                        html += '<div class="vw-bullet">' + esc(t.slice(2)) + '</div>';
                        continue;
                    }
                    if (groupOpen) {
                        html += '</div>';
                        groupOpen = false;
                    }
                    html += '<div class="vw-group"><span class="vw-group-title">' + esc(t) + '</span>';
                    groupOpen = true;
                }

                if (groupOpen) html += '</div>';
                return html;
            }

            /* Mount */
            function mount(id, html) {
                var el = document.getElementById(id);
                if (el) el.innerHTML = html;
            }

            mount('sv-p1-body', renderP1(normalize(RAW.p1)));
            mount('sv-p2-body', renderP2(normalize(RAW.p2)));
            mount('sv-p3-body', renderP3(normalize(RAW.p3)));

        })();
    </script>
    <script>
        (function() {
            let mediaRecorder, audioChunks = [],
                audioBlob = null,
                timerInterval, seconds = 0,
                animFrame;
            let analyser, dataArray, bars = [];

            const dot = document.getElementById('rec-dot');
            const label = document.getElementById('rec-label');
            const timer = document.getElementById('rec-timer');
            const waveform = document.getElementById('waveform');
            const btnRecord = document.getElementById('btn-record');
            const btnStop = document.getElementById('btn-stop');
            const btnPlay = document.getElementById('btn-play');
            const btnClear = document.getElementById('btn-clear');
            const playerWrap = document.getElementById('audio-player-wrap');
            const player = document.getElementById('audio-player');
            const readyMsg = document.getElementById('rec-ready-msg');
            const audioInput = document.getElementById('audio-base64');

            function setBtn(btn, enabled) {
                btn.disabled = !enabled;
                btn.style.cursor = enabled ? 'pointer' : 'not-allowed';
                btn.style.color = enabled ? '#333' : '#aaa';
            }

            function pad(n) {
                return String(n).padStart(2, '0');
            }

            function startTimer() {
                seconds = 0;
                timerInterval = setInterval(() => {
                    seconds++;
                    timer.textContent = pad(Math.floor(seconds / 60)) + ':' + pad(seconds % 60);
                }, 10);
            }

            function buildBars() {
                waveform.innerHTML = '';
                bars = [];
                for (let i = 0; i < 40; i++) {
                    const b = document.createElement('div');
                    b.style.cssText = 'width:3px; border-radius:2px; background:#ddd; min-height:4px; height:4px;';
                    waveform.appendChild(b);
                    bars.push(b);
                }
            }

            function animateWave() {
                if (!analyser) return;
                analyser.getByteFrequencyData(dataArray);
                const step = Math.floor(dataArray.length / bars.length);
                bars.forEach((b, i) => {
                    const val = dataArray[i * step] || 0;
                    b.style.height = Math.max(4, Math.round((val / 255) * 44)) + 'px';
                    b.style.background = val > 100 ? '#1D9E75' : '#ddd';
                });
                animFrame = requestAnimationFrame(animateWave);
            }

            btnRecord.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        audio: true
                    });
                    const ctx = new(window.AudioContext || window.webkitAudioContext)();
                    analyser = ctx.createAnalyser();
                    analyser.fftSize = 256;
                    dataArray = new Uint8Array(analyser.frequencyBinCount);
                    ctx.createMediaStreamSource(stream).connect(analyser);

                    mediaRecorder = new MediaRecorder(stream);
                    audioChunks = [];
                    mediaRecorder.ondataavailable = e => audioChunks.push(e.data);
                    mediaRecorder.onstop = () => {
                        audioBlob = new Blob(audioChunks, {
                            type: 'audio/webm'
                        });
                        const url = URL.createObjectURL(audioBlob);
                        player.src = url;
                        playerWrap.style.display = 'block';
                        readyMsg.style.display = 'block';
                        dot.style.background = '#1D9E75';
                        label.textContent = 'Recording complete';
                        cancelAnimationFrame(animFrame);
                        bars.forEach(b => {
                            b.style.height = '4px';
                            b.style.background = '#ddd';
                        });
                        stream.getTracks().forEach(t => t.stop());

                        /* Base64 convert করে hidden input এ রাখো */
                        const reader = new FileReader();
                        reader.onloadend = () => {
                            audioInput.value = reader.result;
                        };
                        reader.readAsDataURL(audioBlob);

                        setBtn(btnPlay, true);
                        setBtn(btnClear, true);
                        setBtn(btnStop, false);
                    };

                    mediaRecorder.start();
                    buildBars();
                    animateWave();
                    startTimer();
                    dot.style.background = '#E24B4A';
                    label.textContent = 'Recording...';
                    setBtn(btnRecord, false);
                    setBtn(btnStop, true);
                } catch (e) {
                    label.textContent = 'Microphone access denied';
                }
            });

            btnStop.addEventListener('click', () => {
                if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                    mediaRecorder.stop();
                    clearInterval(timerInterval);
                }
            });

            btnPlay.addEventListener('click', () => {
                player.play();
            });

            btnClear.addEventListener('click', () => {
                audioBlob = null;
                audioInput.value = '';
                player.src = '';
                playerWrap.style.display = 'none';
                readyMsg.style.display = 'none';
                waveform.innerHTML = '<span style="font-size:12px;color:#aaa;">Press record to start</span>';
                dot.style.background = '#ccc';
                label.textContent = 'Ready to record';
                timer.textContent = '00:00';
                setBtn(btnRecord, true);
                setBtn(btnStop, false);
                setBtn(btnPlay, false);
                setBtn(btnClear, false);
            });
        })();
    </script>
    <script>
        (function() {
            let mediaRecorder, audioChunks = [],
                audioBlob = null,
                timerInterval, seconds = 0,
                animFrame;
            let analyser, dataArray, bars = [];

            const dot = document.getElementById('rec-dot-two');
            const label = document.getElementById('rec-label-two');
            const timer = document.getElementById('rec-timer-two');
            const waveform = document.getElementById('waveform-two');
            const btnRecord = document.getElementById('btn-record-two');
            const btnStop = document.getElementById('btn-stop-two');
            const btnPlay = document.getElementById('btn-play-two');
            const btnClear = document.getElementById('btn-clear-two');
            const playerWrap = document.getElementById('audio-player-wrap-two');
            const player = document.getElementById('audio-player-two');
            const readyMsg = document.getElementById('rec-ready-msg-two');
            const audioInput = document.getElementById('audio-base64-two');

            function setBtn(btn, enabled) {
                btn.disabled = !enabled;
                btn.style.cursor = enabled ? 'pointer' : 'not-allowed';
                btn.style.color = enabled ? '#333' : '#aaa';
            }

            function pad(n) {
                return String(n).padStart(2, '0');
            }

            function startTimer() {
                seconds = 0;
                timerInterval = setInterval(() => {
                    seconds++;
                    timer.textContent = pad(Math.floor(seconds / 60)) + ':' + pad(seconds % 60);
                }, 1000);
            }

            function buildBars() {
                waveform.innerHTML = '';
                bars = [];
                for (let i = 0; i < 40; i++) {
                    const b = document.createElement('div');
                    b.style.cssText = 'width:3px; border-radius:2px; background:#ddd; min-height:4px; height:4px;';
                    waveform.appendChild(b);
                    bars.push(b);
                }
            }

            function animateWave() {
                if (!analyser) return;
                analyser.getByteFrequencyData(dataArray);
                const step = Math.floor(dataArray.length / bars.length);
                bars.forEach((b, i) => {
                    const val = dataArray[i * step] || 0;
                    b.style.height = Math.max(4, Math.round((val / 255) * 44)) + 'px';
                    b.style.background = val > 100 ? '#1D9E75' : '#ddd';
                });
                animFrame = requestAnimationFrame(animateWave);
            }

            btnRecord.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        audio: true
                    });
                    const ctx = new(window.AudioContext || window.webkitAudioContext)();
                    analyser = ctx.createAnalyser();
                    analyser.fftSize = 256;
                    dataArray = new Uint8Array(analyser.frequencyBinCount);
                    ctx.createMediaStreamSource(stream).connect(analyser);

                    mediaRecorder = new MediaRecorder(stream);
                    audioChunks = [];
                    mediaRecorder.ondataavailable = e => audioChunks.push(e.data);
                    mediaRecorder.onstop = () => {
                        audioBlob = new Blob(audioChunks, {
                            type: 'audio/webm'
                        });
                        const url = URL.createObjectURL(audioBlob);
                        player.src = url;
                        playerWrap.style.display = 'block';
                        readyMsg.style.display = 'block';
                        dot.style.background = '#1D9E75';
                        label.textContent = 'Recording complete';
                        cancelAnimationFrame(animFrame);
                        bars.forEach(b => {
                            b.style.height = '4px';
                            b.style.background = '#ddd';
                        });
                        stream.getTracks().forEach(t => t.stop());

                        /* Base64 convert করে hidden input এ রাখো */
                        const reader = new FileReader();
                        reader.onloadend = () => {
                            audioInput.value = reader.result;
                        };
                        reader.readAsDataURL(audioBlob);

                        setBtn(btnPlay, true);
                        setBtn(btnClear, true);
                        setBtn(btnStop, false);
                    };

                    mediaRecorder.start();
                    buildBars();
                    animateWave();
                    startTimer();
                    dot.style.background = '#E24B4A';
                    label.textContent = 'Recording...';
                    setBtn(btnRecord, false);
                    setBtn(btnStop, true);
                } catch (e) {
                    label.textContent = 'Microphone access denied';
                }
            });

            btnStop.addEventListener('click', () => {
                if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                    mediaRecorder.stop();
                    clearInterval(timerInterval);
                }
            });

            btnPlay.addEventListener('click', () => {
                player.play();
            });

            btnClear.addEventListener('click', () => {
                audioBlob = null;
                audioInput.value = '';
                player.src = '';
                playerWrap.style.display = 'none';
                readyMsg.style.display = 'none';
                waveform.innerHTML = '<span style="font-size:12px;color:#aaa;">Press record to start</span>';
                dot.style.background = '#ccc';
                label.textContent = 'Ready to record';
                timer.textContent = '00:00';
                setBtn(btnRecord, true);
                setBtn(btnStop, false);
                setBtn(btnPlay, false);
                setBtn(btnClear, false);
            });
        })();
    </script>
    <script>
        (function() {
            let mediaRecorder, audioChunks = [],
                audioBlob = null,
                timerInterval, seconds = 0,
                animFrame;
            let analyser, dataArray, bars = [];

            const dot = document.getElementById('rec-dot-three');
            const label = document.getElementById('rec-label-three');
            const timer = document.getElementById('rec-timer-three');
            const waveform = document.getElementById('waveform-three');
            const btnRecord = document.getElementById('btn-record-three');
            const btnStop = document.getElementById('btn-stop-three');
            const btnPlay = document.getElementById('btn-play-three');
            const btnClear = document.getElementById('btn-clear-three');
            const playerWrap = document.getElementById('audio-player-wrap-three');
            const player = document.getElementById('audio-player-three');
            const readyMsg = document.getElementById('rec-ready-msg-three');
            const audioInput = document.getElementById('audio-base64-three');

            function setBtn(btn, enabled) {
                btn.disabled = !enabled;
                btn.style.cursor = enabled ? 'pointer' : 'not-allowed';
                btn.style.color = enabled ? '#333' : '#aaa';
            }

            function pad(n) {
                return String(n).padStart(2, '0');
            }

            function startTimer() {
                seconds = 0;
                timerInterval = setInterval(() => {
                    seconds++;
                    timer.textContent = pad(Math.floor(seconds / 60)) + ':' + pad(seconds % 60);
                }, 1000);
            }

            function buildBars() {
                waveform.innerHTML = '';
                bars = [];
                for (let i = 0; i < 40; i++) {
                    const b = document.createElement('div');
                    b.style.cssText = 'width:3px; border-radius:2px; background:#ddd; min-height:4px; height:4px;';
                    waveform.appendChild(b);
                    bars.push(b);
                }
            }

            function animateWave() {
                if (!analyser) return;
                analyser.getByteFrequencyData(dataArray);
                const step = Math.floor(dataArray.length / bars.length);
                bars.forEach((b, i) => {
                    const val = dataArray[i * step] || 0;
                    b.style.height = Math.max(4, Math.round((val / 255) * 44)) + 'px';
                    b.style.background = val > 100 ? '#1D9E75' : '#ddd';
                });
                animFrame = requestAnimationFrame(animateWave);
            }

            btnRecord.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        audio: true
                    });
                    const ctx = new(window.AudioContext || window.webkitAudioContext)();
                    analyser = ctx.createAnalyser();
                    analyser.fftSize = 256;
                    dataArray = new Uint8Array(analyser.frequencyBinCount);
                    ctx.createMediaStreamSource(stream).connect(analyser);

                    mediaRecorder = new MediaRecorder(stream);
                    audioChunks = [];
                    mediaRecorder.ondataavailable = e => audioChunks.push(e.data);
                    mediaRecorder.onstop = () => {
                        audioBlob = new Blob(audioChunks, {
                            type: 'audio/webm'
                        });
                        const url = URL.createObjectURL(audioBlob);
                        player.src = url;
                        playerWrap.style.display = 'block';
                        readyMsg.style.display = 'block';
                        dot.style.background = '#1D9E75';
                        label.textContent = 'Recording complete';
                        cancelAnimationFrame(animFrame);
                        bars.forEach(b => {
                            b.style.height = '4px';
                            b.style.background = '#ddd';
                        });
                        stream.getTracks().forEach(t => t.stop());

                        /* Base64 convert করে hidden input এ রাখো */
                        const reader = new FileReader();
                        reader.onloadend = () => {
                            audioInput.value = reader.result;
                        };
                        reader.readAsDataURL(audioBlob);

                        setBtn(btnPlay, true);
                        setBtn(btnClear, true);
                        setBtn(btnStop, false);
                    };

                    mediaRecorder.start();
                    buildBars();
                    animateWave();
                    startTimer();
                    dot.style.background = '#E24B4A';
                    label.textContent = 'Recording...';
                    setBtn(btnRecord, false);
                    setBtn(btnStop, true);
                } catch (e) {
                    label.textContent = 'Microphone access denied';
                }
            });

            btnStop.addEventListener('click', () => {
                if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                    mediaRecorder.stop();
                    clearInterval(timerInterval);
                }
            });

            btnPlay.addEventListener('click', () => {
                player.play();
            });

            btnClear.addEventListener('click', () => {
                audioBlob = null;
                audioInput.value = '';
                player.src = '';
                playerWrap.style.display = 'none';
                readyMsg.style.display = 'none';
                waveform.innerHTML = '<span style="font-size:12px;color:#aaa;">Press record to start</span>';
                dot.style.background = '#ccc';
                label.textContent = 'Ready to record';
                timer.textContent = '00:00';
                setBtn(btnRecord, true);
                setBtn(btnStop, false);
                setBtn(btnPlay, false);
                setBtn(btnClear, false);
            });
        })();
    </script>
    <script>
        // Disable Right Click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        // Disable Keyboard Shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+C, Ctrl+U, Ctrl+S, Ctrl+A
            if (e.ctrlKey && ['c', 'u', 's', 'a', 'p'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }

            // Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+Shift+C (DevTools)
            if (e.ctrlKey && e.shiftKey && ['i', 'j', 'c', 'k'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }

            // F12 (DevTools)
            if (e.key === 'F12') {
                e.preventDefault();
            }

            // F5 / Ctrl+R (Refresh — optional)
            // if (e.key === 'F5' || (e.ctrlKey && e.key === 'r')) {
            //     e.preventDefault();
            // }
        });
    </script>
    <script>
        // Disable Copy, Cut, Paste
        document.addEventListener('copy', function(e) {
            e.preventDefault();
        });

        document.addEventListener('cut', function(e) {
            e.preventDefault();
        });

        document.addEventListener('paste', function(e) {
            e.preventDefault();
        });

        // Disable Ctrl+C, Ctrl+X, Ctrl+V, Ctrl+A
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && ['c', 'x', 'v', 'a'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }
        });
    </script>
</body>

</html>
