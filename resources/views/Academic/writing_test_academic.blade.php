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

        /* --- HEADER --- */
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

        .timer {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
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

        .finish-btn:hover { background-color: rgba(0,0,0,0.05); }

        /* --- MAIN --- */
        .main-content {
            flex: 1;
            padding: 20px 40px;
            overflow-y: auto;
            padding-bottom: 100px;
        }

        .task-view {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .task-view.active { display: block; }

        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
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

        .instruction-border {
            border: 1px solid #000;
            padding: 5px;
            display: inline-block;
            margin-bottom: 15px;
        }

        /* --- SPLIT LAYOUT --- */
        .split-layout {
            display: flex;
            gap: 0;
            height: calc(100vh - 220px);
            overflow: hidden;
        }

        .prompt-side {
            flex: 1;
            overflow-y: auto;
            padding: 24px 28px;
            border-right: 1.5px solid #e5e1d8;
            font-size: 14px;
            line-height: 1.6;
            color: #000;
            scrollbar-width: thin;
            scrollbar-color: #d4cfc7 transparent;
        }

        .prompt-side::-webkit-scrollbar { width: 5px; }
        .prompt-side::-webkit-scrollbar-track { background: transparent; }
        .prompt-side::-webkit-scrollbar-thumb { background: #d4cfc7; border-radius: 10px; }
        .prompt-side::-webkit-scrollbar-thumb:hover { background: #b5b0a8; }

        .prompt-side strong { display: block; margin-bottom: 15px; }

        .prompt-side img {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 8px;
            border: 1px solid #e5e1d8;
            margin-top: 12px;
        }

        /* --- INPUT SIDE --- */
        .input-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100%;
            padding: 20px 24px;
            overflow: hidden;
            background: #fafaf9;
        }

        /* --- Word count header --- */
        .wc-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
            flex-shrink: 0;
        }

        .wc-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #9a9388;
        }

        .wc-count {
            font-size: 0.82rem;
            font-weight: 600;
            color: #0f1923;
            transition: color .2s;
        }

        .wc-count.state-warning { color: #c07a28; }
        .wc-count.state-danger  { color: #b33030; }
        .wc-count.state-reached { color: #1e7a50; }

        /* --- Progress bar --- */
        .wc-bar-wrap {
            height: 5px;
            background: #e8e5e0;
            border-radius: 10px;
            margin-bottom: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .wc-bar {
            height: 100%;
            border-radius: 10px;
            background: #1d4f7c;
            transition: width .25s ease, background .25s;
            width: 0%;
        }

        .wc-bar.state-warning { background: #c07a28; }
        .wc-bar.state-danger  { background: #b33030; }
        .wc-bar.state-reached { background: #1e7a50; }

        /* --- Status note --- */
        .wc-note {
            font-size: 0.72rem;
            color: #b5b0a8;
            margin-bottom: 6px;
            flex-shrink: 0;
            transition: color .2s;
            min-height: 16px;
        }

        .wc-note.state-warning { color: #c07a28; font-weight: 600; }
        .wc-note.state-danger  { color: #b33030; font-weight: 600; }
        .wc-note.state-reached { color: #1e7a50; font-weight: 600; }

        /* --- Warning box --- */
        .wc-warning-box {
            display: none;
            align-items: flex-start;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            line-height: 1.5;
            flex-shrink: 0;
            margin-bottom: 8px;
        }

        .wc-warning-box.show      { display: flex; }
        .wc-warning-box.type-low  { background: #fff8ed; color: #c07a28; border: 1px solid #f5d89a; }
        .wc-warning-box.type-err  { background: #fff2f2; color: #b33030; border: 1px solid #f5b8b8; }
        .wc-warning-box.type-ok   { background: #edf7f3; color: #1e7a50; border: 1px solid #9fe1cb; }
        .wc-warning-box svg { flex-shrink: 0; margin-top: 1px; }

        /* --- Textarea --- */
        .input-side textarea {
            flex: 1;
            resize: none;
            width: 100%;
             min-height: 270px;
            font-size: 15px;
            line-height: 1.5;
            color: #0f1923;
            background: #fff;
            border: 1.5px solid #b3b3b3;
            border-radius: 8px;
            padding: 15px;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
            overflow-y: auto;
        }

        .input-side textarea:focus       { border-color: #1d4f7c; box-shadow: 0 0 0 3px rgba(29,79,124,.1); }
        .input-side textarea.border-warn { border-color: #c07a28 !important; box-shadow: 0 0 0 3px rgba(192,122,40,.12) !important; }
        .input-side textarea.border-err  { border-color: #b33030 !important; box-shadow: 0 0 0 3px rgba(179,48,48,.12) !important; }
        .input-side textarea.border-ok   { border-color: #1e7a50 !important; box-shadow: 0 0 0 3px rgba(30,122,80,.1) !important; }

        /* --- FOOTER --- */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            border-top: 1px solid #e0e0e0;
            background-color: #fff;
        }

        .nav-center-tabs {
            display: flex;
            gap: 30px;
            align-items: center;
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

        .nav-indicator:hover { opacity: 0.8; }
        .nav-indicator .task-name { color: #555; }
        .nav-indicator .task-num { border: 1px solid #ccc; padding: 2px 7px; color: #333; }
        .nav-indicator.active .task-name { color: #008000; }
        .nav-indicator.active .task-num { background-color: #2b3036; color: #fff; border-color: #2b3036; }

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

        .arrow-btn.dark  { background-color: #2b3036; cursor: pointer; }
        .arrow-btn.light { background-color: #6c757d; cursor: default; }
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

    <form id="exam-form" action="{{ route('WritingTest.writing_test_store') }}" method="POST">
        @csrf
        <input type="hidden" class="test_id" name="test_id" value="{{ $writing_module_id }}">
        <input type="hidden" class="test_id" name="writing_module_type_id" value="{{ $writing_type_module }}">
        <input type="hidden" class="day_id" name="day_id" value="{{ $day_assign_module_day_id }}">

        <main class="main-content">

            <!-- TASK 1 -->
            <div id="task1-view" class="task-view active">
                <div class="instruction-box">
                    <h2>Task 1</h2>
                    <p>You should spend about 20 minutes on this task.</p>
                </div>
                <div class="split-layout">
                    <div class="prompt-side">
                        <strong>{{ $question->task1_title }}</strong>
                        <p>{{ $question->task1_time_note }}</p>
                        <strong class="instruction-border">{{ $question->task1_instruction }}</strong>
                        @if ($question->task1_give_reasons)
                            <p>{{ $question->task1_give_reasons }}</p>
                        @endif
                        <p>{{ $question->task1_word_req }}</p>
                        @php $t1imgs = json_decode($question->task1_images, true) ?? []; @endphp
                        @if (count($t1imgs))
                            @foreach ($t1imgs as $img)
                                @if (file_exists(public_path('writing/task1/' . basename($img))))
                                    <img src="{{ asset('/public/writing/task1/' . basename($img)) }}" alt="Task 1 Image">
                                @endif
                            @endforeach
                        @endif
                    </div>

                    <div class="input-side">
                        <div class="wc-header">
                            <span class="wc-label">Your Answer</span>
                            <span class="wc-count" id="c1">0 / 150 words</span>
                        </div>
                        <div class="wc-bar-wrap"><div class="wc-bar" id="b1"></div></div>
                        <div class="wc-note" id="n1">Write at least 150 words</div>
                        <div class="wc-warning-box" id="w1"></div>
                        <textarea id="task1-input" name="part_one_attempted"
                            placeholder="Write your Task 1 answer here..."></textarea>
                        <input type="hidden" id="part1" name="part_one_word_count">
                    </div>
                </div>
            </div>

            <!-- TASK 2 -->
            <div id="task2-view" class="task-view">
                <div class="instruction-box">
                    <h2>Task 2</h2>
                    <p>You should spend about 40 minutes on this task.</p>
                </div>
                <div class="split-layout">
                    <div class="prompt-side">
                        <strong>{{ $question->task2_title }}</strong>
                        <p>{{ $question->task2_time_note }}</p>
                        <p>{{ $question->task2_topic_note }}</p>
                        <strong class="instruction-border">{{ $question->task2_instruction }}</strong>
                        @if ($question->task2_give_reasons)
                            <p>{{ $question->task2_give_reasons }}</p>
                        @endif
                        <p>{{ $question->task2_word_req }}</p>
                        @php $t2imgs = json_decode($question->task2_images, true) ?? []; @endphp
                        @if (count($t2imgs))
                            @foreach ($t2imgs as $img)
                                @if (file_exists(public_path('writing/task2/' . basename($img))))
                                    <img src="{{ asset('/public/writing/task2/' . basename($img)) }}" alt="Task 2 Image">
                                @endif
                            @endforeach
                        @endif
                    </div>

                    <div class="input-side">
                        <div class="wc-header">
                            <span class="wc-label">Your Answer</span>
                            <span class="wc-count" id="c2">0 / 250 words</span>
                        </div>
                        <div class="wc-bar-wrap"><div class="wc-bar" id="b2"></div></div>
                        <div class="wc-note" id="n2">Write at least 250 words</div>
                        <div class="wc-warning-box" id="w2"></div>
                        <textarea id="task2-input" name="part_two_attempted"
                            placeholder="Write your Task 2 answer here..."></textarea>
                        <input type="hidden" id="part2" name="part_two_word_count">
                    </div>
                </div>
            </div>

        </main>
    </form>

    <footer class="bottom-nav">
        <button id="btn-prev" class="arrow-btn light" onclick="showTask1()">←</button>
        <div class="nav-center-tabs">
            <div id="tab-task1" class="nav-indicator active" onclick="showTask1()">
                <span class="task-name">Part 1</span>
                <span class="task-num">1</span>
            </div>
            <div id="tab-task2" class="nav-indicator" onclick="showTask2()">
                <span class="task-name">Part 2</span>
                <span class="task-num">2</span>
            </div>
        </div>
        <button id="btn-next" class="arrow-btn dark" onclick="showTask2()">→</button>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        /* ── Timer + Finish ── */
        document.addEventListener("DOMContentLoaded", function () {
            const timerText = document.getElementById('timer-text');
            const finishBtn = document.getElementById('finish-btn');
            let timeInSeconds = 60 * 60;
            let timerInterval;

            function startTimer() {
                timerInterval = setInterval(function () {
                    if (timeInSeconds <= 0) {
                        clearInterval(timerInterval);
                        document.getElementById("exam-form").submit();
                        return;
                    }
                    timeInSeconds--;
                    const m = Math.floor(timeInSeconds / 60);
                    const s = timeInSeconds % 60;
                    if (timerText) {
                        timerText.textContent = m + " : " + s.toString().padStart(2, '0') + " minutes remaining";
                    }
                }, 1000);
            }

            startTimer();

            if (finishBtn) {
                finishBtn.addEventListener("click", function () {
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
                            clearInterval(timerInterval);
                            document.getElementById("exam-form").submit();
                        }
                    });
                });
            }
        });
    </script>

    <script>
        /* ── Word count + warnings ── */
        (function () {
            function words(str) {
                return str.trim() === '' ? 0 : str.trim().split(/\s+/).length;
            }

            var iWarn  = '<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M7 1.5L12.5 12H1.5L7 1.5Z" stroke="#c07a28" stroke-width="1.4" stroke-linejoin="round"/><line x1="7" y1="5.5" x2="7" y2="8.5" stroke="#c07a28" stroke-width="1.4" stroke-linecap="round"/><circle cx="7" cy="10" r=".65" fill="#c07a28"/></svg>';
            var iError = '<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5.5" stroke="#b33030" stroke-width="1.4"/><line x1="7" y1="4" x2="7" y2="7.5" stroke="#b33030" stroke-width="1.4" stroke-linecap="round"/><circle cx="7" cy="9.5" r=".65" fill="#b33030"/></svg>';
            var iOk    = '<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="5.5" stroke="#1e7a50" stroke-width="1.4"/><polyline points="4,7.2 6,9 10,5" stroke="#1e7a50" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';

            function setup(taId, cId, bId, nId, wId, hId, target) {
                var ta   = document.getElementById(taId);
                var disp = document.getElementById(cId);
                var bar  = document.getElementById(bId);
                var note = document.getElementById(nId);
                var wbox = document.getElementById(wId);
                var warn = Math.floor(target * 0.8);

                ta.addEventListener('input', function () {
                    var n      = words(this.value);
                    var pct    = Math.min(100, Math.round(n / target * 100));
                    var remain = target - n;
                    document.getElementById(hId).value = n;

                    /* reset states */
                    ['state-warning','state-danger','state-reached'].forEach(function(c){
                        disp.classList.remove(c);
                        bar.classList.remove(c);
                        note.classList.remove(c);
                    });
                    ['border-warn','border-err','border-ok'].forEach(function(c){ ta.classList.remove(c); });
                    wbox.className = 'wc-warning-box';
                    wbox.innerHTML = '';
                    bar.style.width = pct + '%';
                    disp.textContent = n + ' / ' + target + ' words';

                    if (n === 0) {
                        note.textContent = 'Write at least ' + target + ' words';

                    } else if (n >= target) {
                        /* ✅ reached */
                        disp.classList.add('state-reached');
                        bar.classList.add('state-reached');
                        note.classList.add('state-reached');
                        ta.classList.add('border-ok');
                        note.textContent = '✓ Target reached!';
                        wbox.classList.add('show', 'type-ok');
                        wbox.innerHTML = iOk + '<span>Great job! You\'ve written <strong>' + n + '</strong> words — minimum of ' + target + ' met.</span>';

                    } else if (n >= warn) {
                        /* ⚠ almost there */
                        disp.classList.add('state-warning');
                        bar.classList.add('state-warning');
                        note.classList.add('state-warning');
                        ta.classList.add('border-warn');
                        note.textContent = remain + ' more word' + (remain === 1 ? '' : 's') + ' needed';
                        wbox.classList.add('show', 'type-low');
                        wbox.innerHTML = iWarn + '<span>Almost there! <strong>' + remain + '</strong> more word' + (remain === 1 ? '' : 's') + ' to reach the minimum.</span>';

                    } else {
                        /* ❌ too short */
                        disp.classList.add('state-danger');
                        bar.classList.add('state-danger');
                        note.classList.add('state-danger');
                        ta.classList.add('border-err');
                        note.textContent = remain + ' more word' + (remain === 1 ? '' : 's') + ' needed';
                        wbox.classList.add('show', 'type-err');
                        wbox.innerHTML = iError + '<span>Minimum is <strong>' + target + '</strong> words — you\'re still <strong>' + remain + '</strong> short.</span>';
                    }
                });
            }

            setup('task1-input', 'c1', 'b1', 'n1', 'w1', 'part1', 150);
            setup('task2-input', 'c2', 'b2', 'n2', 'w2', 'part2', 250);
        })();
    </script>

    <script>
        /* ── Navigation ── */
        function showTask1() {
            document.getElementById('task1-view').classList.add('active');
            document.getElementById('task2-view').classList.remove('active');
            document.getElementById('tab-task1').classList.add('active');
            document.getElementById('tab-task2').classList.remove('active');
            document.getElementById('btn-prev').className = 'arrow-btn light';
            document.getElementById('btn-next').className = 'arrow-btn dark';
        }

        function showTask2() {
            document.getElementById('task2-view').classList.add('active');
            document.getElementById('task1-view').classList.remove('active');
            document.getElementById('tab-task2').classList.add('active');
            document.getElementById('tab-task1').classList.remove('active');
            document.getElementById('btn-prev').className = 'arrow-btn dark';
            document.getElementById('btn-next').className = 'arrow-btn light';
        }
    </script>

    <script>
        /* ── Security ── */
        document.addEventListener('contextmenu', function(e) { e.preventDefault(); });

        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && ['c','u','s','a','p'].includes(e.key.toLowerCase())) e.preventDefault();
            if (e.ctrlKey && e.shiftKey && ['i','j','c','k'].includes(e.key.toLowerCase())) e.preventDefault();
            if (e.key === 'F12') e.preventDefault();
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