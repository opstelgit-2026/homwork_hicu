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
    <audio id="exam-audio" src="{{ asset('public/audio/Listening_test_10.mp3') }}"></audio>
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
                        <h2 class="questions-title">Questions 1–7</h2>

                        <p class="instructions">Complete the form below.
                        </p>
                        <p class="word-limit">Write <strong>ONE WORD AND/OR A NUMBER</strong> for each
                            answer.
                        </p>





                        <div
                            style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #ccc;padding:20px;width:650px;margin:0px">

                            <h3 class="form-title" style="text-align: center;">
                                Opportunities for voluntary work in Southoe village
                            </h3>

                            <label class="section-title">
                                <strong>Library</strong>
                            </label>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="padding-left: 15px;">
                                    Help with
                                    <span>1 <input type="text" id="q1" name="q1"></span>
                                    books (times to be arranged)
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="padding-left: 15px;">
                                    Help needed to keep
                                    <span>2 <input type="text" id="q2" name="q2"
                                            class="inline-input"></span>
                                    of books up to date
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="padding-left: 15px;">
                                    Library is in the
                                    <span>3 <input type="text" id="q3" name="q3"
                                            class="inline-input"></span>
                                    Room in the village hall
                                </p>
                            </div>

                            <label class="section-title" style="margin-top: 10px;">
                                <strong>Lunch club</strong>
                            </label>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="padding-left: 15px;">
                                    Help by providing
                                    <span>4 <input type="text" id="q4" name="q4"
                                            class="inline-input"></span>
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="padding-left: 15px;">
                                    Help with hobbies such as
                                    <span>5 <input type="text" id="q5" name="q5"
                                            class="inline-input"></span>
                                </p>
                            </div>

                            <label class="section-title" style="margin-top: 10px;">
                                <strong>Help for individuals needed next week</strong>
                            </label>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="padding-left: 15px;">
                                    Taking Mrs Carroll to
                                    <span>6 <input type="text" id="q6" name="q6"
                                            class="inline-input"></span>
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="padding-left: 15px;">
                                    Work in the
                                    <span>7 <input type="text" id="q7" name="q7"
                                            class="inline-input"></span>
                                    at Mr Selsbury's house
                                </p>
                            </div>

                        </div>

                        <br>
                        <br>
                        <h2 class="questions-title">Questions 8–10</h2>

                        <p class="instructions">Complete the table below.</p>

                        <p class="word-limit">
                            Write <strong>ONE WORD ONLY</strong> for each answer.
                        </p>


                        <table
                            style="width:100%; border-collapse:collapse; font-family:Arial, sans-serif; font-size:14px;">

                            <thead>
                                <tr>
                                    <th style="border:1px solid #ccc; padding:10px; text-align:center;">Date</th>
                                    <th style="border:1px solid #ccc; padding:10px; text-align:center;">Event</th>
                                    <th style="border:1px solid #ccc; padding:10px; text-align:center;">Location</th>
                                    <th style="border:1px solid #ccc; padding:10px; text-align:center;">Help needed
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        19 Oct
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        <span
                                            style="display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:50%;border:1px solid #333;font-size:12px;">
                                            8
                                        </span>
                                        <input type="text" id="q8" name="q8"
                                            style="border:none; border-bottom:2px dotted #999; padding:4px 6px; font-size:14px; width:120px; outline:none;">
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        Village hall
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        providing refreshments
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        18 Nov
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        dance
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        Village hall
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        checking
                                        <span
                                            style="display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:50%;border:1px solid #333;font-size:12px;">
                                            9
                                        </span>
                                        <input type="text" id="q9" name="q9"
                                            style="border:none; border-bottom:2px dotted #999; padding:4px 6px; font-size:14px; width:120px; outline:none;">
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border:1px solid #ccc; padding:10px;">
                                        31 Dec
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        New Year's Eve party
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        Mountfort Hotel
                                    </td>

                                    <td style="border:1px solid #ccc; padding:10px;">
                                        designing the
                                        <span
                                            style="display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:50%;border:1px solid #333;font-size:12px;">
                                            10
                                        </span>
                                        <input type="text" id="q10" name="q10"
                                            style="border:none; border-bottom:2px dotted #999; padding:4px 6px; font-size:14px; width:120px; outline:none;">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Part 2 -->
                <div class="part-content" data-part="2">
                    <div class="part-header">
                        <h1>Part 2</h1>
                        <p>Questions 11–20</p>
                    </div>

                    <div class="questions-section" style="font-family: Arial;">
                        <h2 class="questions-title">Questions 11–14</h2>
                        <p class="instructions">Choose the correct letter, <strong>A, B or C</strong>.</p>

                        <br>
                        <h3 class="form-title" style="margin-left: 40px;">
                            Oniton Hall
                        </h3>

                        <div style="margin-top: 30px;">

                            <!-- Question 11 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    11. Many past owners made changes to
                                </p>
                                <div style="margin-left: 30px;">

                                    <label for="11a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="hidden" name="q11" value="" checked>
                                        <input type="radio" id="11a" name="q11" value="A"> A. the
                                        gardens.
                                    </label>

                                    <label for="11b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="11b" name="q11" value="B"> B. the
                                        house.
                                    </label>

                                    <label for="11c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="11c" name="q11" value="C"> C. the
                                        farm.
                                    </label>

                                </div>
                            </div>

                            <!-- Question 12 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    12. Sir Edward Downes built Oniton Hall because he wanted
                                </p>
                                <div style="margin-left: 30px;">

                                    <label for="12a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="hidden" name="q12" value="" checked>
                                        <input type="radio" id="12a" name="q12" value="A"> A. a
                                        place for discussing politics.
                                    </label>

                                    <label for="12b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="12b" name="q12" value="B"> B. a
                                        place to display his wealth.
                                    </label>

                                    <label for="12c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="12c" name="q12" value="C"> C. a
                                        place for artists and writers.
                                    </label>

                                </div>
                            </div>

                            <!-- Question 13 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    13. Visitors can learn about the work of servants in the past from
                                </p>
                                <div style="margin-left: 30px;">

                                    <label for="13a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="hidden" name="q13" value="" checked>
                                        <input type="radio" id="13a" name="q13" value="A"> A. audio
                                        guides.
                                    </label>

                                    <label for="13b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="13b" name="q13" value="B"> B.
                                        photographs.
                                    </label>

                                    <label for="13c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="13c" name="q13" value="C"> C.
                                        people in costume.
                                    </label>

                                </div>
                            </div>

                            <!-- Question 14 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    14. What is new for children at Oniton Hall?
                                </p>
                                <div style="margin-left: 30px;">

                                    <label for="14a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="hidden" name="q14" value="" checked>
                                        <input type="radio" id="14a" name="q14" value="A"> A.
                                        clothes for dressing up
                                    </label>

                                    <label for="14b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="14b" name="q14" value="B"> B. mini
                                        tractors
                                    </label>

                                    <label for="14c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="14c" name="q14" value="C"> C. the
                                        adventure playground
                                    </label>

                                </div>
                            </div>

                        </div>
                        <br>


                        <h2 class="questions-title">Questions 15–20</h2>

                        <p class="instructions">Which activity is offered at each of the following locations on the
                            farm?
                        </p>
                        <p class="instructions">Choose the correct letter,<strong> A-H</strong>, next to Questions
                            <strong>15-20</strong>.
                        </p>



                        <div class="question-box" style="font-family:Arial; max-width:600px;">

                            <h3 style="text-align: center;">Activities</h3>
                            <div
                                style="
                        border:1px solid #ddd;
                        padding:12px;
                        border-radius:8px;
                        margin-bottom:20px; ">


                                A. shopping <br>
                                B. watching cows being milked <br>
                                C. seeing old farming equipment <br>
                                D. eating and drinking <br>
                                E. starting a trip <br>
                                F. seeing rare breeds of animals <br>
                                G. helping to look after animals <br>
                                H. using farming tools <br>
                            </div>

                            <h3>Locations on the farm</h3>

                            <!-- Item -->
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>15. dairy</span>
                                <select name="q15"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">15</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>16. large barn
                                </span>
                                <select name="q16"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">16</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>17. small barn</span>
                                <select name="q17"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">17</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="H">H</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>18. stables</span>
                                <select name="q18"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">18</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="H">H</option>

                                </select>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>19. shed</span>
                                <select name="q19"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">19</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="H">H</option>

                                </select>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>20. parkland</span>
                                <select name="q20"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">20</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="H">H</option>

                                </select>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Part 3 -->
                <div class="part-content" data-part="3">
                    <div class="part-header">
                        <h1>Part 3</h1>
                        <p>Questions 21–30</p>
                    </div>

                    <div class="questions-section" style="font-family: Arial;">

                        <h2 class="questions-title">Questions 21 and 22</h2>



                        <div style="margin-top:25px;">

                            <p style="font-weight:600; margin-bottom:15px;">
                                21-22. Which TWO things do the students agree they need to include in their reviews of
                                Romeo and Juliet?
                            </p>

                            <div id="q21-options">

                                <label for="q21a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q21a" name="q21" value="A"
                                        class="radio-like">
                                    <input type="checkbox" id="q22a" name="q22" value="A"
                                        style="display:none;">
                                    <input type="hidden" name="q21" value="" checked>
                                    <input type="hidden" name="q22" value="" checked>
                                    A. analysis of the text
                                </label>

                                <label for="q21b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q21b" name="q21" value="B"
                                        class="radio-like">
                                    <input type="checkbox" id="q22b" name="q22" value="B"
                                        style="display:none;">
                                    B. a summary of the plot
                                </label>

                                <label for="q21c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q21c" name="q21" value="C"
                                        class="radio-like">
                                    <input type="checkbox" id="q22c" name="q22" value="C"
                                        style="display:none;">
                                    C. a description of the theatre
                                </label>

                                <label for="q21d" style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q21d" name="q21" value="D"
                                        class="radio-like">
                                    <input type="checkbox" id="q22d" name="q22" value="D"
                                        style="display:none;">
                                    D. a personal reaction
                                </label>

                                <label for="q21e" style="display:block; margin-bottom:8px; cursor:pointer;">
                                    <input type="checkbox" id="q21e" name="q21" value="E"
                                        class="radio-like">
                                    <input type="checkbox" id="q22e" name="q22" value="E"
                                        style="display:none;">
                                    E. a reference to particular scenes
                                </label>

                            </div>

                        </div>
                        <br>

                        <h2 class="questions-title">Questions 23–27</h2>

                        <p class="instructions">Which opinion do the speakers give about each of the following aspects
                            of The Emporium's production of Romeo and Juliet?
                        </p>
                        <p class="instructions">Choose the correct letter,<strong> A-G</strong>, next to Questions
                            <strong>23-27</strong>.
                        </p>



                        <div class="question-box" style="font-family:Arial; max-width:600px;">

                            <h3 style="text-align: center;">Opinions</h3>
                            <div
                                style="
                        border:1px solid #ddd;
                        padding:12px;
                        border-radius:8px;
                        margin-bottom:20px; ">


                                A. They both expected this to be more traditional. <br>
                                B. They both thought this was original. <br>
                                C. They agree this created the right atmosphere. <br>
                                D. They agree this was a major strength. <br>
                                E. They were both disappointed by this. <br>
                                F. They disagree about why this was an issue. <br>
                                G. They disagree about how this could be improved. <br>
                            </div>

                            <h3>Aspects of the production</h3>

                            <!-- Item -->
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>23. the set</span>
                                <select name="q23"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">23</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>24. the lighting
                                </span>
                                <select name="q24"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">24</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>25. the costume design</span>
                                <select name="q25"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">25</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                </select>
                            </div>

                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>26. the music</span>
                                <select name="q26"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">26</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>

                                </select>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span>27. the actors' delivery</span>
                                <select name="q27"
                                    style="padding:5px 10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                                    <option value="">27</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>

                                </select>
                            </div>

                        </div>
                        <br>
                        <h2 class="questions-title">Questions 28-30</h2>
                        <p class="instructions">Choose the correct letter, <strong>A, B or C</strong>.</p>


                        <div style="margin-top: 30px;">

                            <!-- Question 28 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    28. The students think the story of Romeo and Juliet is still relevant for young
                                    people today because
                                </p>
                                <div style="margin-left: 30px;">

                                    <label for="28a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="hidden" name="q28" value="" checked>
                                        <input type="radio" id="28a" name="q28" value="A"> A. it
                                        illustrates how easily conflict can start.
                                    </label>

                                    <label for="28b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="28b" name="q28" value="B"> B. it
                                        deals with problems that families experience.
                                    </label>

                                    <label for="28c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="28c" name="q28" value="C"> C. it
                                        teaches them about relationships.
                                    </label>

                                </div>
                            </div>

                            <!-- Question 29 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    29. The students found watching Romeo and Juliet in another language
                                </p>
                                <div style="margin-left: 30px;">

                                    <label for="29a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="hidden" name="q29" value="" checked>
                                        <input type="radio" id="29a" name="q29" value="A"> A.
                                        frustrating.
                                    </label>

                                    <label for="29b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="29b" name="q29" value="B"> B.
                                        demanding.
                                    </label>

                                    <label for="29c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="29c" name="q29" value="C"> C.
                                        moving.
                                    </label>

                                </div>
                            </div>

                            <!-- Question 30 -->
                            <div style="margin-bottom: 25px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    30. Why do the students think Shakespeare's plays have such international appeal?
                                </p>
                                <div style="margin-left: 30px;">

                                    <label for="30a" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="hidden" name="q30" value="" checked>
                                        <input type="radio" id="30a" name="q30" value="A"> A. The
                                        stories are exciting.
                                    </label>

                                    <label for="30b" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="30b" name="q30" value="B"> B. There
                                        are recognisable characters.
                                    </label>

                                    <label for="30c" style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="radio" id="30c" name="q30" value="C"> C. They
                                        can be interpreted in many ways.
                                    </label>

                                </div>
                            </div>

                        </div>
                        <br>
                    </div>
                </div>

                <!-- Part 4 -->
                <div class="part-content" data-part="4">
                    <div class="part-header">
                        <h1>Part 4</h1>
                        <p>Questions 31–40</p>
                    </div>

                    <div class="questions-section" style="font-family:Arial;">
                        <h2 class="questions-title">Questions 31–40</h2>

                        <p class="instructions">Complete the notes below.</p>

                        <p class="word-limit">Write <strong>ONE WORD ONLY</strong> for each answer</p>

                        <h3 class="form-title" style="margin-top: 25px;">Pockets</h3>


                        <div style="margin-top: 20px;">
                            <p><strong>The Icelandic language</strong></p>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    has approximately <span>31 <input type="text" id="q31" name="q31"
                                            style="min-width: 200px;"></span>
                                    speakers
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    has a <span>32 <input type="text" id="q32" name="q32"
                                            style="min-width: 200px;"></span>
                                    that is still growing
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    has not changed a lot over the last thousand years
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    has its own words for computer-based concepts, such as web browser and
                                    <span>33 <input type="text" id="q33" name="q33"
                                            style="min-width: 200px;"></span>
                                </p>
                            </div>

                            <p><strong>Young speakers</strong></p>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    are big users of digital technology, such as
                                    <span>34 <input type="text" id="q34" name="q34"
                                            style="min-width: 200px;"></span>
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    are becoming <span>35 <input type="text" id="q35" name="q35"
                                            style="min-width: 200px;"></span>
                                    very quickly
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    are having discussions using only English while they are in the
                                    <span>36 <input type="text" id="q36" name="q36"
                                            style="min-width: 200px;"></span>
                                    at school
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    are better able to identify the content of a
                                    <span>37 <input type="text" id="q37" name="q37"
                                            style="min-width: 200px;"></span>
                                    in English than Icelandic
                                </p>
                            </div>

                            <p><strong>Technology and internet companies</strong></p>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    write very little in Icelandic because of the small number of speakers and because
                                    of how complicated its
                                    <span>38 <input type="text" id="q38" name="q38"
                                            style="min-width: 200px;"></span>
                                    is
                                </p>
                            </div>

                            <p><strong>The Icelandic government</strong></p>
                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    has set up a fund to support the production of more digital content in the language

                                </p>
                            </div>
                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    believes that Icelandic has a secure future

                                </p>
                            </div>
                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    is worried that young Icelanders may lose their
                                    <span>39 <input type="text" id="q39" name="q39"
                                            style="min-width: 200px;"></span>
                                    as Icelanders
                                </p>
                            </div>

                            <div class="form-field" style="margin-top: 10px;">
                                <p style="min-width: 100px; padding-left: 10px;">
                                    is worried about the consequences of children not being
                                    <span>40 <input type="text" id="q40" name="q40"
                                            style="min-width: 200px;"></span>
                                    in either Icelandic or English
                                </p>
                            </div>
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
            ["q21a", "q12a"],
            ["q21b", "q12b"],
            ["q21c", "q12c"],
            ["q21d", "q12d"],
            ["q21e", "q12e"],

        ];

        syncPairs.forEach(([fromId, toId]) => {
            document.getElementById(fromId).addEventListener("change", function() {
                if (this.checked) {
                    document.getElementById(toId).checked = true;
                } else {
                    document.getElementById(toId).checked = false; // optional: uncheck if from is unchecked
                }
            });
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
        limitCheckboxSelection("q21-options", 2);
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
