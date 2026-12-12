<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listening Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background-color: #f5f5f5;
        }

        /* ── Highlight Toolbar ── */
        #hlt-bar {
            display: none;
            position: fixed;
            z-index: 99999;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .18), 0 1px 4px rgba(0, 0, 0, .10);
            padding: 5px 0;
            gap: 0;
            flex-direction: column;
            align-items: stretch;
            pointer-events: auto;
            min-width: 140px;
            border: 1px solid #e5e7eb;
        }

        #hlt-bar button {
            display: flex;
            align-items: center;
            gap: 9px;
            height: 36px;
            padding: 0 16px;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: transparent;
            color: #1f2937;
            text-align: left;
            width: 100%;
            transition: background .1s;
            letter-spacing: 0.1px;
        }

        #hlt-bar button:hover {
            background: #f3f4f6;
        }

        #hlt-bar button svg {
            flex-shrink: 0;
            color: #6b7280;
        }

        #hlt-bar button[data-color="#FFE600"] svg {
            color: #d97706;
        }

        #hlt-bar .hlt-clear svg {
            color: #6b7280;
        }

        #hlt-bar .hlt-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 4px 0;
        }

        /* Top Bar */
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

        /* Main Content */
        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        /* Part Header */
        .part-header {
            background-color: white;
            border: 2px solid #ccc;
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 30px;
        }

        .part-header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .part-header p {
            font-size: 16px;
            color: #666;
        }

        /* Questions Section */
        .questions-section {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .questions-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .instructions {
            /* font-style: italic; */
            /* color: #555; */
            margin-bottom: 12px;
            font-size: 16px;
             font-family: Arial;
            /* font-weight: 700; */
        }

        .word-limit {
            margin-bottom: 20px;
            font-size: 15px;
        }

        .word-limit strong {
            font-weight: 700;
        }

        .form-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-field {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
        }

        .form-field label {
            font-weight: 600;
            min-width: 180px;
            font-size: 15px;
        }

        .form-field input {
            border: none;
            border-bottom: 2px dotted #999;
            padding: 4px 8px;
            font-size: 15px;
            min-width: 200px;
            outline: none;
        }

        .form-field input:focus {
            border-bottom-color: #333;
        }

        .section-subtitle {
            font-weight: 700;
            margin: 25px 0 15px 0;
            font-size: 16px;
        }

        .info-text {
            margin-bottom: 12px;
            font-size: 15px;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            border-top: 2px solid #ddd;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .part-pagination {
            display: flex;
            gap: 100px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .part-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .part-item.active {
            color: #00aa00;
        }

        .question-numbers {
            display: flex;
            gap: 8px;
        }

        .question-num {
            width: 32px;
            height: 32px;
            border: 2px solid #999;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            background-color: white;
            transition: all 0.2s;
        }

        .question-num:hover {
            background-color: #f0f0f0;
        }

        .question-num.active {
            background-color: #333;
            color: white;
            border-color: #333;
        }

        .nav-arrows {
            display: flex;
            gap: 10px;
        }

        .nav-arrow {
            width: 42px;
            height: 42px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .nav-arrow:hover {
            background-color: #555;
        }

        .nav-arrow:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .content-wrapper {
            padding-bottom: 80px;
        }

        .part-content {
            display: none;
        }

        .part-content.active {
            display: block;
        }

        .page-indicator {
            font-size: 14px;
            color: #666;
            margin-left: 5px;
        }

        /* ================= Modal ================= */
        #start-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        #start-modal .modal-content {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 400px;
            width: 90%;
        }

        #start-modal input {
            padding: 8px 12px;
            font-size: 16px;
            width: 100%;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        #start-modal button {
            padding: 10px 25px;
            font-size: 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        #start-modal button:hover {
            background: #1d4ed8;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .custom-table th,
        .custom-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            vertical-align: middle;
            /* font-weight: bold; */
        }

        .custom-table th {
            background-color: #f5f5f5;
        }


        .inline-input {
            width: 120px;
            border: none;
            border-bottom: 1px solid #000;
            outline: none;
            margin: 0 5px;
        }

        .q-number {
            /* font-weight: 700; */
            margin-left: 5px;
        }

        .question-box {
            margin-top: 30px;
            font-family: Arial, sans-serif;
        }

        .question-box h3 {
            margin-bottom: 15px;
        }



        .info-list {
            margin-bottom: 25px;
            line-height: 28px;
        }

        .workshop-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
        }

        .workshop-item label {
            font-weight: 600;
        }

        .workshop-item select {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            cursor: pointer;
        }

        .question-box {
            margin-top: 20px;
            font-family: Arial, sans-serif;
        }

        .info-list {
            margin-bottom: 20px;
            line-height: 24px;
        }


        .workshop-item {
            margin-bottom: 12px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #f9f9f9;
        }

        .workshop-title {
            /* font-weight: 600; */
            margin-bottom: 6px;
        }

        .options-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .options-inline label {
            display: flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <!-- ── Highlight Toolbar ── -->
    <div id="hlt-bar">
        <button data-color="#FFE600">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
            </svg>
            Highlight
        </button>
        <div class="hlt-divider"></div>
        <button class="hlt-clear" data-color="clear">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L3 14.67V21h6.33l10.06-10.06a5.5 5.5 0 0 0 0-7.78z" />
                <line x1="16" y1="8" x2="2" y2="22" />
            </svg>
            Clear
        </button>
    </div>

    <div class="top-bar">
        <div class="top-bar-left">
            <div class="timer">
                ⏳
                <span id="timer-text">30 : 00 minutes remaining</span>
            </div>
            <div class="audio-status">
                🔊
                <span id="audio-status-text">Audio is stopped</span>
            </div>
        </div>

        <button class="finish-btn" id="finish-btn">
            Finish Test →
        </button>
    </div>

    <!-- Audio -->
    <audio id="exam-audio" src="{{ asset('public/audio/Listening_test_17.mp3') }}"></audio>
    @include('ListeningTestModule.partials.pre-test-onboarding')



    <!-- Main Content -->
     <form id="exam-form" action="{{ route('ListeningTest.listening_test_store') }}" method="POST">
        @csrf
        <input type="hidden" class="test_id" name="test_id" value="{{ $listening_module_id }}">
        <input type="hidden" class="day_id" name="day_id" value="{{ $day_assign_module_day_id }}">
        <div class="container">
            <div class="content-wrapper">
                <!-- Part 1 -->
                <div class="part-content active" data-part="1">
                    <div class="part-header">
                        <h1>Part 1</h1>
                        <p>Questions 1–10</p>
                    </div>

                    <div class="questions-section">
                        <h2 class="questions-title">Questions 1–10</h2>

                        <p class="instructions">Complete the notes below.</p>
                        <p class="word-limit">Write <strong>ONE WORD AND/OR A NUMBER</strong> for each answer.</p>

                        <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000;padding:25px;max-width:800px;margin:0px">
                            <h3 class="form-title" style="text-align: center; margin-bottom: 20px;">Bankside Recruitment Agency</h3>

                            <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.8;">
                                <li style="margin-bottom: 8px;">Address of agency: 497 Eastside, Docklands</li>
                                <li style="margin-bottom: 8px;">
                                    Name of agent: Becky 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">1</span>
                                    <input type="text" id="q1" name="q1" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                </li>
                                <li style="margin-bottom: 8px;">Phone number: 07866 510333</li>
                                <li style="margin-bottom: 8px;">
                                    Best to call her in the 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">2</span>
                                    <input type="text" id="q2" name="q2" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                </li>
                            </ul>

                            <h4 style="margin-top: 20px; margin-bottom: 10px; font-weight: bold;">Typical jobs</h4>
                            <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.8;">
                                <li style="margin-bottom: 8px;">Clerical and admin roles, mainly in the finance industry</li>
                                <li style="margin-bottom: 8px;">
                                    Must have good 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">3</span>
                                    <input type="text" id="q3" name="q3" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     skills
                                </li>
                                <li style="margin-bottom: 8px;">
                                    Jobs are usually for at least one 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">4</span>
                                    <input type="text" id="q4" name="q4" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                </li>
                                <li style="margin-bottom: 8px;">
                                    Pay is usually £ 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">5</span>
                                    <input type="text" id="q5" name="q5" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     per hour
                                </li>
                            </ul>

                            <h4 style="margin-top: 20px; margin-bottom: 10px; font-weight: bold;">Registration process</h4>
                            <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.8;">
                                <li style="margin-bottom: 8px;">
                                    Wear a 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">6</span>
                                    <input type="text" id="q6" name="q6" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     to the interview
                                </li>
                                <li style="margin-bottom: 8px;">
                                    Must bring your 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">7</span>
                                    <input type="text" id="q7" name="q7" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     to the interview
                                </li>
                                <li style="margin-bottom: 8px;">
                                    They will ask questions about each applicant's 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">8</span>
                                    <input type="text" id="q8" name="q8" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                </li>
                            </ul>

                            <h4 style="margin-top: 20px; margin-bottom: 10px; font-weight: bold;">Advantages of using an agency</h4>
                            <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.8;">
                                <li style="margin-bottom: 8px;">
                                    The 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">9</span>
                                    <input type="text" id="q9" name="q9" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     you receive at interview will benefit you
                                </li>
                                <li style="margin-bottom: 8px;">Will get access to vacancies which are not advertised</li>
                                <li style="margin-bottom: 8px;">
                                    Less 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">10</span>
                                    <input type="text" id="q10" name="q10" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     is involved in applying for jobs
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Part 2 -->
                <div class="part-content" data-part="2">
                    <div class="part-header">
                        <h1>Part 2</h1>
                        <p>Questions 11–20</p>
                    </div>

                    <div class="questions-section">
                        <h2 class="questions-title">Questions 11–14</h2>
                        <p class="instructions">Choose the correct letter, <strong>A, B or C</strong>.</p>

                        <h3 class="form-title" style="text-align: center; margin-top: 20px; margin-bottom: 20px;">Matthews Island Holidays</h3>

                        <div style="margin-top: 25px;">
                            <!-- Question 11 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    11 According to the speaker, the company
                                </p>
                                <div style="margin-left: 30px;">
                                    <label for="q11a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q11a" name="q11" value="A"> A.
                                        has been in business for longer than most of its competitors.
                                    </label>
                                    <label for="q11b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q11b" name="q11" value="B"> B.
                                        arranges holidays to more destinations than its competitors.
                                    </label>
                                    <label for="q11c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q11c" name="q11" value="C"> C.
                                        has more customers than its competitors.
                                    </label>
                                </div>
                            </div>

                            <!-- Question 12 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    12 Where can customers meet the tour manager before travelling to the Isle of Man?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label for="q12a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q12a" name="q12" value="A"> A.
                                        Liverpool
                                    </label>
                                    <label for="q12b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q12b" name="q12" value="B"> B.
                                        Heysham
                                    </label>
                                    <label for="q12c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q12c" name="q12" value="C"> C.
                                        Luton
                                    </label>
                                </div>
                            </div>

                            <!-- Question 13 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    13 How many lunches are included in the price of the holiday?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label for="q13a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q13a" name="q13" value="A"> A.
                                        three
                                    </label>
                                    <label for="q13b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q13b" name="q13" value="B"> B.
                                        four
                                    </label>
                                    <label for="q13c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q13c" name="q13" value="C"> C.
                                        five
                                    </label>
                                </div>
                            </div>

                            <!-- Question 14 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    14 Customers have to pay extra for
                                </p>
                                <div style="margin-left: 30px;">
                                    <label for="q14a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q14a" name="q14" value="A"> A.
                                        guaranteeing themselves a larger room.
                                    </label>
                                    <label for="q14b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q14b" name="q14" value="B"> B.
                                        booking at short notice.
                                    </label>
                                    <label for="q14c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q14c" name="q14" value="C"> C.
                                        transferring to another date.
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h2 class="questions-title" style="margin-top: 40px;">Questions 15–20</h2>
                        <p class="instructions">Complete the table below.</p>
                        <p class="word-limit">Write <strong>ONE WORD AND/OR A NUMBER</strong> for each answer.</p>

                        <h3 class="form-title" style="text-align: center; margin-top: 20px; margin-bottom: 20px;">Timetable for Isle of Man holiday</h3>

                        <table class="custom-table" style="width:100%; border-collapse:collapse; font-family:Arial, sans-serif; font-size:14px; margin-top: 15px;">
                            <thead>
                                <tr>
                                    <th style="border:1px solid #ccc; padding:10px; width:15%;"></th>
                                    <th style="border:1px solid #ccc; padding:10px; width:35%;">Activity</th>
                                    <th style="border:1px solid #ccc; padding:10px; width:50%;">Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;"><strong>Day 1</strong></td>
                                    <td style="border:1px solid #ccc; padding:10px;">Arrive</td>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        <ul style="list-style-type: disc; margin-left: 15px; padding: 0;">
                                            <li style="margin-bottom: 5px;">Introduction by manager</li>
                                            <li style="margin-bottom: 5px;">
                                                Hotel dining room has view of the 
                                                <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 3px; margin-right: 3px;">15</span>
                                                <input type="text" id="q15" name="q15" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;"><strong>Day 2</strong></td>
                                    <td style="border:1px solid #ccc; padding:10px;">Tynwald Exhibition and Peel</td>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        Tynwald may have been founded in 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 3px; margin-right: 3px;">16</span>
                                        <input type="text" id="q16" name="q16" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:120px; outline:none;">
                                         not 979.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;"><strong>Day 3</strong></td>
                                    <td style="border:1px solid #ccc; padding:10px;">Trip to Snaefell</td>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        <ul style="list-style-type: disc; margin-left: 15px; padding: 0;">
                                            <li style="margin-bottom: 5px;">Travel along promenade in a tram;</li>
                                            <li style="margin-bottom: 5px;">train to Laxey;</li>
                                            <li style="margin-bottom: 5px;">
                                                train to the 
                                                <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 3px; margin-right: 3px;">17</span>
                                                <input type="text" id="q17" name="q17" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                                 of Snaefell
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;"><strong>Day 4</strong></td>
                                    <td style="border:1px solid #ccc; padding:10px;">Free day</td>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        Company provides a 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 3px; margin-right: 3px;">18</span>
                                        <input type="text" id="q18" name="q18" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                         for local transport and heritage sites.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;"><strong>Day 5</strong></td>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        Take the 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 3px; margin-right: 3px;">19</span>
                                        <input type="text" id="q19" name="q19" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:120px; outline:none;">
                                         railway train from Douglas to Port Erin
                                    </td>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        Free time, then coach to Castletown - former 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 3px; margin-right: 3px;">20</span>
                                        <input type="text" id="q20" name="q20" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                         has old castle.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;"><strong>Day 6</strong></td>
                                    <td style="border:1px solid #ccc; padding:10px;">Leave</td>
                                    <td style="border:1px solid #ccc; padding:10px;">Leave the island by ferry or plane</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Part 3 -->
                <div class="part-content" data-part="3">
                    <div class="part-header">
                        <h1>Part 3</h1>
                        <p>Questions 21–30</p>
                    </div>

                    <div class="questions-section">
                        <h2 class="questions-title">Questions 21–26</h2>
                        <p class="instructions">What did findings of previous research claim about the personality traits a child is likely to have because of their position in the family?</p>
                        <p class="instructions">Choose the correct letter, <strong>A-H</strong>, next to Questions <strong>21-26</strong>.</p>

                        <div class="question-box" style="font-family:Arial; max-width:600px;">
                            <h3 style="text-align: center;">Personality Traits</h3>
                            <div style="border:1px solid #ddd; padding:15px; border-radius:8px; margin-bottom:20px; line-height: 1.6;">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                                    <div>A. outgoing</div>
                                    <div>E. introverted</div>
                                    <div>B. selfish</div>
                                    <div>F. co-operative</div>
                                    <div>C. independent</div>
                                    <div>G. caring</div>
                                    <div>D. attention-seeking</div>
                                    <div>H. competitive</div>
                                </div>
                            </div>

                            <h3>Position in family</h3>
                            
                            <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:10px; margin-top: 15px;">
                                <span><strong>21</strong> the eldest child</span>
                                <select name="q21" id="q21" style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px;">
                                    <option value="">21</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:10px;">
                                <span><strong>22</strong> a middle child</span>
                                <select name="q22" id="q22" style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px;">
                                    <option value="">22</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:10px;">
                                <span><strong>23</strong> the youngest child</span>
                                <select name="q23" id="q23" style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px;">
                                    <option value="">23</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:10px;">
                                <span><strong>24</strong> a twin</span>
                                <select name="q24" id="q24" style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px;">
                                    <option value="">24</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:10px;">
                                <span><strong>25</strong> an only child</span>
                                <select name="q25" id="q25" style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px;">
                                    <option value="">25</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:10px;">
                                <span><strong>26</strong> a child with much older siblings</span>
                                <select name="q26" id="q26" style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px;">
                                    <option value="">26</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>
                        </div>

                        <h2 class="questions-title" style="margin-top: 40px;">Questions 27 and 28</h2>
                        <p class="instructions">Choose the correct letter, <strong>A, B or C</strong>.</p>

                        <div style="margin-top: 25px;">
                            <!-- Question 27 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    27 What do the speakers say about the evidence relating to birth order and academic success?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label for="q27a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q27a" name="q27" value="A"> A.
                                        There is conflicting evidence about whether oldest children perform best in intelligence tests.
                                    </label>
                                    <label for="q27b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q27b" name="q27" value="B"> B.
                                        There is little doubt that birth order has less influence on academic achievement than socio-economic status.
                                    </label>
                                    <label for="q27c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q27c" name="q27" value="C"> C.
                                        Some studies have neglected to include important factors such as family size.
                                    </label>
                                </div>
                            </div>

                            <!-- Question 28 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    28 What does Ruth think is surprising about the difference in oldest children's academic performance?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label for="q28a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q28a" name="q28" value="A"> A.
                                        It is mainly thanks to their roles as teachers for their younger siblings.
                                    </label>
                                    <label for="q28b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q28b" name="q28" value="B"> B.
                                        The advantages they have only lead to a slightly higher level of achievement.
                                    </label>
                                    <label for="q28c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="q28c" name="q28" value="C"> C.
                                        The extra parental attention they receive at a young age makes little difference.
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h2 class="questions-title" style="margin-top: 40px;">Questions 29 and 30</h2>
                        <p class="instructions">Choose <strong>TWO</strong> letters, <strong>A-E</strong>.</p>
                        <p class="instructions" style="font-weight:600; margin-bottom:15px; margin-top: 15px;">
                            29-30 Which TWO experiences of sibling rivalry do the speakers agree has been valuable for them?
                        </p>

                        <div style="margin-top:20px; margin-left: 20px;">
                            <div id="q29-options">
                                <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q29a" name="q29" value="A" class="radio-like">
                                    <input type="checkbox" id="q30a" name="q30" value="A" style="display: none;">
                                    <input type="hidden" name="q29" value="" checked>
                                    <input type="hidden" name="q30" value="" checked>
                                    A. learning to share
                                </label>

                                <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q29b" name="q29" value="B" class="radio-like">
                                    <input type="checkbox" id="q30b" name="q30" value="B" style="display: none;">
                                    B. learning to stand up for oneself
                                </label>

                                <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q29c" name="q29" value="C" class="radio-like">
                                    <input type="checkbox" id="q30c" name="q30" value="C" style="display: none;">
                                    C. learning to be a good loser
                                </label>

                                <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q29d" name="q29" value="D" class="radio-like">
                                    <input type="checkbox" id="q30d" name="q30" value="D" style="display: none;">
                                    D. learning to be tolerant
                                </label>

                                <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q29e" name="q29" value="E" class="radio-like">
                                    <input type="checkbox" id="q30e" name="q30" value="E" style="display: none;">
                                    E. learning to say sorry
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Part 4 -->
                <div class="part-content" data-part="4">
                    <div class="part-header">
                        <h1>Part 4</h1>
                        <p>Questions 31–40</p>
                    </div>

                    <div class="questions-section">
                        <h2 class="questions-title">Questions 31–40</h2>

                        <p class="instructions">Complete the notes below.</p>

                        <p class="word-limit">Write <strong>ONE WORD ONLY</strong> for each answer.</p>

                        <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000;padding:25px;max-width:800px;margin:0px">
                            <h3 class="form-title" style="text-align: center; margin-bottom: 20px;">The Eucalyptus Tree in Australia</h3>

                            <h4 style="margin-bottom: 10px; font-weight: bold;">Importance</h4>
                            <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.8; margin-bottom: 20px;">
                                <li style="margin-bottom: 8px;">
                                    it provides 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">31</span>
                                    <input type="text" id="q31" name="q31" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     and food for a wide range of species
                                </li>
                                <li style="margin-bottom: 8px;">
                                    its leaves provide 
                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">32</span>
                                    <input type="text" id="q32" name="q32" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                     which is used to make a disinfectant
                                </li>
                            </ul>

                            <h4 style="margin-bottom: 10px; font-weight: bold;">Reasons for present decline in number</h4>
                            
                            <h5 style="margin-left: 10px; margin-bottom: 8px; font-weight: bold;">A) Diseases</h5>
                            <ul style="list-style-type: disc; margin-left: 30px; line-height: 1.8; margin-bottom: 15px;">
                                <li style="margin-bottom: 8px;">
                                    <strong>(i) 'Mundulla Yellows'</strong>
                                    <ul style="list-style-type: circle; margin-left: 20px;">
                                        <li style="margin-bottom: 6px;">
                                            Cause:
                                            <ul style="list-style-type: square; margin-left: 20px;">
                                                <li style="margin-bottom: 4px;">
                                                    lime used for making 
                                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">33</span>
                                                    <input type="text" id="q33" name="q33" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                                     was absorbed
                                                </li>
                                                <li style="margin-bottom: 4px;">trees were unable to take in necessary iron through their roots</li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li style="margin-bottom: 8px;">
                                    <strong>(ii) 'Bell-miner Associated Die-back'</strong>
                                    <ul style="list-style-type: circle; margin-left: 20px;">
                                        <li style="margin-bottom: 6px;">
                                            Cause:
                                            <ul style="list-style-type: square; margin-left: 20px;">
                                                <li style="margin-bottom: 4px;">
                                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">34</span>
                                                    <input type="text" id="q34" name="q34" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                                     feed on eucalyptus leaves
                                                </li>
                                                <li style="margin-bottom: 4px;">they secrete a substance containing sugar</li>
                                                <li style="margin-bottom: 4px;">bell-miner birds are attracted by this and keep away other species</li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>

                            <h5 style="margin-left: 10px; margin-bottom: 8px; font-weight: bold;">B) Bushfires</h5>
                            <ul style="list-style-type: disc; margin-left: 30px; line-height: 1.8;">
                                <li style="margin-bottom: 8px;">
                                    <strong>William Jackson's theory:</strong>
                                    <ul style="list-style-type: circle; margin-left: 20px;">
                                        <li style="margin-bottom: 6px;">
                                            high-frequency bushfires have impact on vegetation, resulting in the growth of 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">35</span>
                                            <input type="text" id="q35" name="q35" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                        </li>
                                        <li style="margin-bottom: 6px;">
                                            mid-frequency bushfires result in the growth of eucalyptus forests, because they:
                                            <ul style="list-style-type: square; margin-left: 20px;">
                                                <li style="margin-bottom: 4px;">
                                                    make more 
                                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">36</span>
                                                    <input type="text" id="q36" name="q36" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                                     available to the trees
                                                </li>
                                                <li style="margin-bottom: 4px;">
                                                    maintain the quality of the 
                                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">37</span>
                                                    <input type="text" id="q37" name="q37" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                                </li>
                                            </ul>
                                        </li>
                                        <li style="margin-bottom: 6px;">
                                            low-frequency bushfires result in the growth of '
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">38</span>
                                            <input type="text" id="q38" name="q38" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                             rainforest', which is:
                                            <ul style="list-style-type: square; margin-left: 20px;">
                                                <li style="margin-bottom: 4px;">
                                                    a 
                                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">39</span>
                                                    <input type="text" id="q39" name="q39" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                                     ecosystem
                                                </li>
                                                <li style="margin-bottom: 4px;">
                                                    an ideal environment for the 
                                                    <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">40</span>
                                                    <input type="text" id="q40" name="q40" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                                     of the bell-miner
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
<!-- Bottom Navigation -->
    <div class="bottom-nav">
        <div class="part-pagination">
            <div class="part-item active" data-part="1">
                <span>Part 1</span>
                <div class="question-numbers" id="part1-questions">
                    <div class="question-num active" data-question="1">1</div>
                    <div class="question-num" data-question="2">2</div>
                    <div class="question-num" data-question="3">3</div>
                    <div class="question-num" data-question="4">4</div>
                    <div class="question-num" data-question="5">5</div>
                    <div class="question-num" data-question="6">6</div>
                    <div class="question-num" data-question="7">7</div>
                    <div class="question-num" data-question="8">8</div>
                    <div class="question-num" data-question="9">9</div>
                    <div class="question-num" data-question="10">10</div>
                </div>
                <span class="page-indicator" style="display: none;">1 of 10</span>
            </div>

            <div class="part-item" data-part="2">
                <span>Part 2</span>
                <div class="question-numbers" id="part2-questions" style="display: none;">
                    <div class="question-num" data-question="11">11</div>
                    <div class="question-num" data-question="12">12</div>
                    <div class="question-num" data-question="13">13</div>
                    <div class="question-num" data-question="14">14</div>
                    <div class="question-num" data-question="15">15</div>
                    <div class="question-num" data-question="16">16</div>
                    <div class="question-num" data-question="17">17</div>
                    <div class="question-num" data-question="18">18</div>
                    <div class="question-num" data-question="19">19</div>
                    <div class="question-num" data-question="20">20</div>
                </div>
                <span class="page-indicator">11 of 20</span>
            </div>

            <div class="part-item" data-part="3">
                <span>Part 3</span>
                <div class="question-numbers" id="part3-questions" style="display: none;">
                    <div class="question-num" data-question="21">21</div>
                    <div class="question-num" data-question="22">22</div>
                    <div class="question-num" data-question="23">23</div>
                    <div class="question-num" data-question="24">24</div>
                    <div class="question-num" data-question="25">25</div>
                    <div class="question-num" data-question="26">26</div>
                    <div class="question-num" data-question="27">27</div>
                    <div class="question-num" data-question="28">28</div>
                    <div class="question-num" data-question="29">29</div>
                    <div class="question-num" data-question="30">30</div>
                </div>
                <span class="page-indicator">21 of 30</span>
            </div>

            <div class="part-item" data-part="4">
                <span>Part 4</span>
                <div class="question-numbers" id="part4-questions" style="display: none;">
                    <div class="question-num" data-question="31">31</div>
                    <div class="question-num" data-question="32">32</div>
                    <div class="question-num" data-question="33">33</div>
                    <div class="question-num" data-question="34">34</div>
                    <div class="question-num" data-question="35">35</div>
                    <div class="question-num" data-question="36">36</div>
                    <div class="question-num" data-question="37">37</div>
                    <div class="question-num" data-question="38">38</div>
                    <div class="question-num" data-question="39">39</div>
                    <div class="question-num" data-question="40">40</div>
                </div>
                <span class="page-indicator">31 of 40</span>
            </div>
        </div>

        <div class="nav-arrows">
            <button class="nav-arrow" id="prev-btn">←</button>
            <button class="nav-arrow" id="next-btn">→</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const syncPairs = [
            ["q29a", "q30a"],
            ["q29b", "q30b"],
            ["q29c", "q30c"],
            ["q29d", "q30d"],
            ["q29e", "q30e"]
        ];

        syncPairs.forEach(([fromId, toId]) => {
            const fromEl = document.getElementById(fromId);
            const toEl = document.getElementById(toId);
            if (fromEl && toEl) {
                fromEl.addEventListener("change", function() {
                    toEl.checked = this.checked;
                });
            }
        });
    </script>
    <script>
        function limitCheckboxSelection(containerId, limit) {

            const boxes = document.querySelectorAll(`#${containerId} .radio-like`);

            boxes.forEach(box => {
                box.addEventListener('change', function() {

                    const checked = document.querySelectorAll(
                        `#${containerId} .radio-like:checked`
                    );

                    if (checked.length >= limit) {
                        boxes.forEach(b => {
                            if (!b.checked) {
                                b.disabled = true;
                            }
                        });
                    } else {
                        boxes.forEach(b => b.disabled = false);
                    }

                });
            });
        }

        // Apply for multiple sections
        limitCheckboxSelection("q29-options", 2);
    </script>
    <script>
        // document.addEventListener("DOMContentLoaded", function() {
        //     const modal = document.getElementById('start-modal');
        //     const startBtn = document.getElementById('start-exam-btn');
        //     const audio = document.getElementById('exam-audio');
        //     const timerText = document.getElementById('timer-text');
        //     const finishBtn = document.getElementById('finish-btn');
        //     const audioStatusText = document.getElementById('audio-status-text');

        //     let timerInterval = null;
        //     let timeInSeconds = 30 * 60; // 50 minutes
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
        //                     response : "Empty response"); // Debugging log

        //                 if (Object.keys(response).length > 0) {
        //                     console.log("Student ID is valid. Starting exam...");
        //                     // Clear error message
        //                     $('#error-message').html('');

        //                     // ✅ Start Exam
        //                     examStarted = true;
        //                     modal.style.display = 'none';
        //                     audio.play();
        //                     audioStatusText.textContent = "Audio is playing...";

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

        //                     // ❌ Show error using jQuery HTML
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
        //     /* End Exam Function */
        //     function endExam() {
        //         clearInterval(timerInterval);
        //         audio.pause();
        //         audioStatusText.textContent = "Audio stopped";

        //     }


        // });
        document.addEventListener("DOMContentLoaded", function() {

            const audio = document.getElementById('exam-audio');
            const timerText = document.getElementById('timer-text');
            const finishBtn = document.getElementById('finish-btn');
            const audioStatusText = document.getElementById('audio-status-text');

            let timerInterval = null;
            let timeInSeconds = 30 * 60; // 30 minutes

            /* Page Load → Audio Play + Timer Start */
            window.onload = function() {

                audio.play().catch(() => {
                    console.log("Autoplay blocked by browser");
                });

                audioStatusText.textContent = "Audio is playing...";

                timerInterval = setInterval(function() {

                    if (timeInSeconds > 0) {

                        timeInSeconds--;

                        const minutes = Math.floor(timeInSeconds / 60);
                        const seconds = timeInSeconds % 60;

                        timerText.textContent =
                            `${minutes} : ${seconds.toString().padStart(2,'0')} minutes remaining`;

                    } else {

                        endExam();

                        //document.getElementById("exam-form").submit();
                    }

                }, 1000);

            };

            /* Finish Button */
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

            /* End Exam */
            function endExam() {

                clearInterval(timerInterval);

                audio.pause();
                audio.currentTime = 0;

                audioStatusText.textContent = "Audio stopped";

            }

        });
    </script>


    <script>
        let currentPart = 1;
        const totalParts = 4;

        // Initialize navigation
        updateNavigation();

        // -----------------------
        // Part navigation clicks
        // -----------------------
        document.querySelectorAll('.part-item').forEach(item => {
            item.addEventListener('click', function() {
                const part = parseInt(this.getAttribute('data-part'));
                navigateToPart(part);
            });
        });

        // -----------------------
        // Arrow navigation
        // -----------------------
        document.getElementById('prev-btn').addEventListener('click', function() {
            if (currentPart > 1) navigateToPart(currentPart - 1);
        });

        document.getElementById('next-btn').addEventListener('click', function() {
            if (currentPart < totalParts) navigateToPart(currentPart + 1);
        });

        // -----------------------
        // Bottom question numbers click
        // -----------------------
        document.querySelectorAll('.question-num').forEach(num => {
            num.addEventListener('click', function(e) {
                e.preventDefault();
                const questionNumber = parseInt(this.getAttribute('data-question'), 10);

                // Determine part
                let part = 1;
                if (questionNumber >= 1 && questionNumber <= 10) part = 1;
                else if (questionNumber >= 11 && questionNumber <= 20) part = 2;
                else if (questionNumber >= 21 && questionNumber <= 30) part = 3;
                else if (questionNumber >= 31 && questionNumber <= 40) part = 4;

                // Navigate to part if needed
                if (part !== currentPart) navigateToPart(part);

                // Highlight active question number
                document.querySelectorAll('.question-num').forEach(qn => qn.classList.remove('active'));
                this.classList.add('active');

                // Scroll input or radio into view
                const inputField = document.getElementById(`q${questionNumber}`) || document.getElementById(
                    `q${questionNumber}a`);
                if (inputField) {
                    setTimeout(() => {
                        inputField.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        inputField.focus({
                            preventScroll: true
                        });
                    }, 50); // small delay to ensure part is visible
                }

                // Scroll bottom nav to center active question
                this.scrollIntoView({
                    behavior: 'smooth',
                    inline: 'center'
                });
            });
        });


        // -----------------------
        // Input focus highlights bottom nav
        // -----------------------
        document.querySelectorAll('.questions-section input').forEach(input => {
            input.addEventListener('focus', function() {
                const questionNumber = parseInt(this.id.replace('q', ''), 10);

                // Determine part
                let part = 1;
                if (questionNumber >= 1 && questionNumber <= 10) part = 1;
                else if (questionNumber >= 11 && questionNumber <= 20) part = 2;
                else if (questionNumber >= 21 && questionNumber <= 30) part = 3;
                else if (questionNumber >= 31 && questionNumber <= 40) part = 4;

                // Only auto-switch if necessary
                if (part !== currentPart) navigateToPart(part);

                // Highlight active question number
                document.querySelectorAll('.question-num').forEach(qn => qn.classList.remove('active'));
                const activeQuestion = document.querySelector(
                    `.question-num[data-question="${questionNumber}"]`);
                if (activeQuestion) {
                    activeQuestion.classList.add('active');
                    // Scroll bottom nav smoothly
                    activeQuestion.scrollIntoView({
                        behavior: 'smooth',
                        inline: 'center'
                    });
                }

                // Smooth scroll input into view
                const container = document.querySelector('.container');
                if (container) {
                    setTimeout(() => {
                        const inputRect = input.getBoundingClientRect();
                        const containerRect = container.getBoundingClientRect();

                        let scrollTop = container.scrollTop + (inputRect.top - containerRect.top) -
                            container.clientHeight / 2 + input.clientHeight / 2;

                        scrollTop = Math.max(0, Math.min(scrollTop, container.scrollHeight -
                            container.clientHeight));

                        container.scrollTo({
                            top: scrollTop,
                            behavior: 'smooth'
                        });
                    }, 50);
                }
            });
        });

        // -----------------------
        // Functions
        // -----------------------
        function navigateToPart(part) {
            currentPart = part;

            // Hide all parts
            document.querySelectorAll('.part-content').forEach(content => content.classList.remove('active'));

            // Show selected part
            document.querySelector(`.part-content[data-part="${part}"]`).classList.add('active');

            // Update part items
            document.querySelectorAll('.part-item').forEach(item => item.classList.remove('active'));
            document.querySelector(`.part-item[data-part="${part}"]`).classList.add('active');

            // Show/hide question numbers based on part
            document.querySelectorAll('.question-numbers').forEach(qn => qn.style.display = 'none');
            document.querySelectorAll('.page-indicator').forEach(pi => pi.style.display = 'inline');

            const currentPartQuestions = document.querySelector(`#part${part}-questions`);
            if (currentPartQuestions) {
                currentPartQuestions.style.display = 'flex';
                const indicator = document.querySelector(`.part-item[data-part="${part}"] .page-indicator`);
                if (indicator) indicator.style.display = 'none';
            }

            updateNavigation();

            // Scroll to top of container
            const container = document.querySelector('.container');
            if (container) {
                container.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            } else {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        }

        function updateNavigation() {
            document.getElementById('prev-btn').disabled = currentPart === 1;
            document.getElementById('next-btn').disabled = currentPart === totalParts;
        }
    </script>
    <!-- ══════════════════════════════════════════════════════
         HIGHLIGHTER — standalone, place last
         Any text selected anywhere in <body> shows toolbar.
         Works on normal, bold, strong, label, span — all.
    ══════════════════════════════════════════════════════ -->
    <script>
        (function() {
            'use strict';

            var bar = document.getElementById('hlt-bar');
            var saved = null; /* saved Range clone */

            /* ─────────────────────────────────────────
               1. POSITION toolbar above the selection
            ───────────────────────────────────────── */
            function showBar() {
                var sel = window.getSelection();
                if (!sel || !sel.rangeCount) return;

                bar.style.visibility = 'hidden';
                bar.style.display = 'flex';

                var rect = sel.getRangeAt(0).getBoundingClientRect();
                var bw = bar.offsetWidth;
                var bh = bar.offsetHeight;

                /* Center above selection; keep inside viewport */
                var left = rect.left + rect.width / 2 - bw / 2;
                left = Math.max(6, Math.min(left, window.innerWidth - bw - 6));

                var top = rect.top - bh - 10;
                if (top < 6) top = rect.bottom + 10; /* flip below if no room above */

                bar.style.left = left + 'px';
                bar.style.top = top + 'px';
                bar.style.position = 'fixed';
                bar.style.visibility = 'visible';
            }

            function hideBar() {
                bar.style.display = 'none';
                saved = null;
            }

            /* ─────────────────────────────────────────
               2. COLLECT every Text node inside Range
                  Works across ANY element boundary:
                  <p>, <strong>, <b>, <label>, <span>…
                  Also handles element containers (label with input).
            ───────────────────────────────────────── */
            function textNodesInRange(range) {
                var root = range.commonAncestorContainer;

                /* Single text node — most common case */
                if (root.nodeType === Node.TEXT_NODE) return [root];

                /* Expand root up if it's an element (label, span, div) */
                var searchRoot = root;

                var nodes = [];
                var walker = document.createTreeWalker(searchRoot, NodeFilter.SHOW_TEXT, null, false);
                var node;

                while ((node = walker.nextNode())) {
                    /* Skip text inside actual text inputs / textareas */
                    var par = node.parentElement;
                    if (par) {
                        var pt = par.tagName,
                            ptype = (par.type || '').toLowerCase();
                        if (pt === 'TEXTAREA' || pt === 'SELECT') continue;
                        if (pt === 'INPUT' && ptype !== 'radio' && ptype !== 'checkbox') continue;
                    }

                    /* Use range.intersectsNode if available (modern browsers) */
                    if (typeof range.intersectsNode === 'function') {
                        if (!range.intersectsNode(node)) continue;
                    } else {
                        var nr = document.createRange();
                        nr.selectNodeContents(node);
                        var endsBeforeRange = (nr.compareBoundaryPoints(Range.END_TO_START, range) <= 0);
                        var startsAfterRange = (nr.compareBoundaryPoints(Range.START_TO_END, range) >= 0);
                        if (endsBeforeRange || startsAfterRange) continue;
                    }

                    nodes.push(node);
                }

                return nodes;
            }

            /* ─────────────────────────────────────────
               3. WRAP one text node (or sub-range) in <mark>
            ───────────────────────────────────────── */
            function wrapNode(node, from, to, color) {
                if (!node || !node.parentNode) return;

                /* Clamp */
                from = from == null ? 0 : from;
                to = to == null ? node.length : to;
                if (from >= to) return;

                /* Split at end FIRST so `from` index stays valid */
                if (to < node.length) node.splitText(to);

                /* Split at start */
                var target = node;
                if (from > 0) {
                    node.splitText(from);
                    target = node.nextSibling;
                }

                if (!target || !target.parentNode) return;

                var mark = document.createElement('mark');
                mark.dataset.hl = '1';
                mark.style.background = color;
                mark.style.color = 'inherit';
                mark.style.borderRadius = '2px';
                target.parentNode.insertBefore(mark, target);
                mark.appendChild(target);
            }

            /* ─────────────────────────────────────────
               4. CLEAR marks that overlap a Range
            ───────────────────────────────────────── */
            function clearMarks(range) {
                var marks = Array.from(document.querySelectorAll('mark[data-hl]'));

                marks.forEach(function(mark) {
                    if (!mark.parentNode) return;

                    /* Check overlap using intersectsNode (simplest & most reliable) */
                    var overlaps = false;
                    if (typeof range.intersectsNode === 'function') {
                        overlaps = range.intersectsNode(mark);
                    } else {
                        /* Fallback: mark overlaps selection if
                           mark.start < range.end  AND  mark.end > range.start */
                        var mr = document.createRange();
                        mr.selectNodeContents(mark);
                        /* mark ends before range starts → no overlap */
                        var markEndBeforeRangeStart = mr.compareBoundaryPoints(Range.START_TO_END, range) <= 0;
                        /* mark starts after range ends → no overlap */
                        var markStartAfterRangeEnd = mr.compareBoundaryPoints(Range.END_TO_START, range) >= 0;
                        overlaps = !markEndBeforeRangeStart && !markStartAfterRangeEnd;
                    }

                    if (!overlaps) return;

                    /* Unwrap: pull children out before mark, then remove mark */
                    var parent = mark.parentNode;
                    while (mark.firstChild) parent.insertBefore(mark.firstChild, mark);
                    parent.removeChild(mark);
                    parent.normalize();
                });
            }

            /* ─────────────────────────────────────────
               5. APPLY highlight to saved range
            ───────────────────────────────────────── */
            function doHighlight(color) {
                if (!saved) return;

                if (color === 'clear') {
                    /* For clear: expand selection to cover any marks that touch it.
                       Build a loose range that covers saved start→end, then clear all
                       marks whose text nodes fall anywhere inside. */
                    clearMarks(saved);
                    return;
                }

                /* For highlight:
                   1. Save sc/ec/so/eo BEFORE DOM changes
                   2. Clear existing marks in region
                   3. Re-walk and wrap */
                var sc = saved.startContainer,
                    so = saved.startOffset;
                var ec = saved.endContainer,
                    eo = saved.endOffset;

                clearMarks(saved);

                /* Re-collect text nodes after DOM change */
                var nodes = textNodesInRange(saved);

                nodes.forEach(function(node) {
                    var from = (node === sc && sc.nodeType === Node.TEXT_NODE) ? so : null;
                    var to = (node === ec && ec.nodeType === Node.TEXT_NODE) ? eo : null;
                    wrapNode(node, from, to, color);
                });
            }

            /* ─────────────────────────────────────────
               6. SHOW toolbar after mouse / touch select
            ───────────────────────────────────────── */
            function onSelectEnd(e) {
                if (bar.contains(e.target)) return;

                setTimeout(function() {
                    var sel = window.getSelection();
                    if (!sel || sel.isCollapsed || !sel.rangeCount) {
                        hideBar();
                        return;
                    }

                    /* Don't show inside text inputs / textareas (but DO show in labels with radio/checkbox) */
                    var anchor = sel.anchorNode;
                    var el = (anchor && anchor.nodeType === Node.TEXT_NODE) ? anchor.parentElement : anchor;
                    /* Only skip if the anchor is directly inside a text-type input */
                    if (el) {
                        var tag = el.tagName;
                        var type = (el.type || '').toLowerCase();
                        /* Skip only for text input, textarea, select — NOT radio/checkbox labels */
                        if (tag === 'TEXTAREA' || tag === 'SELECT') {
                            hideBar();
                            return;
                        }
                        if (tag === 'INPUT' && type !== 'radio' && type !== 'checkbox') {
                            hideBar();
                            return;
                        }
                    }

                    saved = sel.getRangeAt(0).cloneRange();
                    showBar();
                }, 20);
            }

            document.addEventListener('mouseup', onSelectEnd);
            document.addEventListener('touchend', onSelectEnd);

            /* ─────────────────────────────────────────
               7. TOOLBAR interaction
            ───────────────────────────────────────── */
            bar.addEventListener('mousedown', function(e) {
                e.preventDefault(); /* prevent selection loss on click */
            });

            bar.addEventListener('click', function(e) {
                var btn = e.target.closest('button[data-color]');
                if (!btn) return;
                doHighlight(btn.dataset.color);
                if (window.getSelection) window.getSelection().removeAllRanges();
                hideBar();
            });

            document.addEventListener('mousedown', function(e) {
                if (!bar.contains(e.target)) hideBar();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') hideBar();
            });

        }());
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
 <!-- ===== Onboarding ↔ Exam start gate (patch) ===== -->
    <script>
        (function() {
            var allowed = false;

            var audio = document.getElementById('exam-audio');
            var overlay = document.getElementById('pre-audio-overlay');
            var playBtn = document.getElementById('play-audio-btn');
            var statusText = document.getElementById('audio-status-text');

            // 1) Exam audio ke atke rakha — Play click na kora porjonto play() kichu korbe na
            if (audio) {
                var realPlay = audio.play.bind(audio);
                audio.play = function() {
                    if (!allowed) return Promise.resolve();
                    return realPlay();
                };
            }

            // 2) Timer ke atke rakha — interval er asol id thake, tai clearInterval() thik kaj kore
            var realSetInterval = window.setInterval;
            window.setInterval = function(fn, ms) {
                if (typeof fn === 'function') {
                    var original = fn;
                    fn = function() {
                        if (!allowed) return;
                        return original.apply(this, arguments);
                    };
                }
                return realSetInterval(fn, ms);
            };

            // 3) Play button — ekhan theke asol exam shuru
            if (playBtn) {
                playBtn.addEventListener('click', function() {
                    allowed = true;

                    if (overlay) overlay.style.display = 'none';

                    if (audio) {
                        audio.currentTime = 0;
                        audio.play().catch(function(err) {
                            console.log('Exam audio play blocked:', err);
                        });
                    }

                    if (statusText) statusText.textContent = 'Audio is playing...';
                });
            }

            // 4) Shuru howar age status text thik rakha
            window.addEventListener('load', function() {
                setTimeout(function() {
                    if (!allowed && statusText) statusText.textContent = 'Audio is stopped';
                }, 0);
            });
        })();
    </script>
      <script>
        (function() {
            const S = 'input, textarea, [contenteditable]';
            const off = el => {
                el.spellcheck = false;
                el.setAttribute('spellcheck', 'false');
                el.setAttribute('autocorrect', 'off');
                el.setAttribute('autocapitalize', 'off');
                el.setAttribute('autocomplete', 'off');
                el.setAttribute('data-gramm', 'false');
            };
            const run = () => {
                document.body.setAttribute('spellcheck', 'false');
                document.querySelectorAll(S).forEach(off);
            };
            run();
            new MutationObserver(run).observe(document.body, {
                childList: true,
                subtree: true
            });
            document.addEventListener('focusin', e => e.target.matches && e.target.matches(S) && off(e.target));
        })();
    </script>
</body>

</html>
