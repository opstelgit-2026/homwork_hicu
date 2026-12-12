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
            padding-bottom: 100px;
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

        .nav-center-tabs {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-indicator.active .task-num {
            background-color: #2b3036;
            color: #ffffff;
            border-color: #2b3036;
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

    {{-- <div id="start-modal">
        <div
            style="background:#ffffff; padding:40px 30px; width:100%; max-width:400px; border-radius:12px; text-align:center; box-shadow:0 15px 35px rgba(0,0,0,0.2);">
            <h2 style="margin-bottom:10px; color:#333;">Start Exam</h2>
            <p style="margin-bottom:25px; color:#666; font-size:14px;">Please enter your Student ID to begin</p>
            <p id="error-message" style="margin-bottom:10px; font-size:14px; color:red;"></p>

            <input type="text" id="student-id" value="14" placeholder="Enter Your ID"
                style="width:100%; padding:12px 15px; border:2px solid #ddd; border-radius:8px; font-size:14px; margin-bottom:20px; outline:none;"
                onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 8px rgba(102,126,234,0.3)'"
                onblur="this.style.borderColor='#ddd'; this.style.boxShadow='none'" readonly>

            <button id="start-exam-btn"
                style="width:100%; padding:12px; background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; border:none; border-radius:8px; font-size:15px; cursor:pointer; transition:0.3s;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                Start Exam
            </button>
        </div>
    </div> --}}

    <form id="exam-form" action="{{ route('WritingTest.writing_test_store') }}" method="POST">
        @csrf

        {{-- <input type="hidden" class="id" name="student_id" value="{{ $student_id }}"> --}}
        <input type="hidden" class="test_id" name="test_id" value="{{ $writing_module_id }}">
        <input type="hidden" class="test_id" name="writing_module_type_id" value="{{ $writing_type_module }}">
        <input type="hidden" class="day_id" name="day_id" value="{{ $day_assign_module_day_id }}">
        <main class="main-content">

            <!-- TASK 1 -->
            <div id="task1-view" class="task-view active">
                <div class="instruction-box">
                    <h2>Task 1</h2>
                    <p>You should spend about 20 minutes on this task. Write at least 150 words.</p>
                </div>
                <div class="split-layout">
                    <div class="prompt-side">

                        <strong> The graph below gives information on the numbers of participants for different
                            activities at one social centre in Melbourne, Australia for the period 2000 to
                            2020.</strong>
                        <strong>
                            Summarise the information by selecting and reporting the main features, and make comparisons
                            where relevant.</strong>

                        <strong>Write at least 150 words.</strong>

                        <div class="chart-placeholder">
                            <img src="{{ asset('/public/image/zero_one_reading.jpg') }}" alt="Task 1 Bar Chart">
                        </div>
                    </div>
                    <div class="input-side">
                        <textarea id="task1-input" name="part_one_attempted" placeholder="Write your Task 1 answer here..."></textarea>
                        <div class="word-count">Word Count: <span id="count1">0</span></div>
                        <input type="hidden" id="part1" name="part_one_word_count">
                    </div>
                </div>
            </div>

            <!-- TASK 2 -->
            <div id="task2-view" class="task-view">
                <div class="instruction-box">
                    <h2>Task 2</h2>
                    <p>You should spend about 40 minutes on this task. Write at least 250 words.</p>
                </div>
                <div class="split-layout">
                    <div class="prompt-side">
                        <strong>Some people think that competition at work, at school and in daily life is a good thing.
                            Others believe that we should try to cooperate more, rather than competing against each
                            other.</strong>
                        <strong>Discuss both views and give your own opinion.</strong>
                        <strong>
                            <p>Give reasons for your answer and include any relevant examples from your own knowledge or
                                experience.</p>
                        </strong>
                        <strong>You should write at least 250 words.</strong>
                    </div>

                    <div class="input-side">
                        <textarea id="task2-input" name="part_two_attempted" placeholder="Write your Task 2 answer here..."></textarea>
                        <div class="word-count">Word Count: <span id="count2">0</span></div>
                        <input type="hidden" id="part2" name="part_two_word_count">
                    </div>
                </div>
            </div>

        </main>
    </form>

    {{-- <footer class="bottom-nav">
        <div class="nav-left-tabs">
            <div id="tab-task1" class="nav-indicator active" onclick="showTask1()">
                <span class="task-name">Task 1</span>
                <span class="task-num">1</span>
            </div>
           
        </div>

        <div class="nav-right-container">
            <div class="nav-arrows">
                <!-- FIX 2: prev starts disabled (light) on Task 1, next starts active (dark) -->
                <button id="btn-prev" class="arrow-btn light" onclick="showTask1()">←</button>
                <button id="btn-next" class="arrow-btn dark" onclick="showTask2()">→</button>
            </div>
          
            <div id="tab-task2" class="nav-indicator" onclick="showTask2()">
                <span class="task-name">Task 2</span>
                <span class="task-num">2</span>
            </div>
        </div>
    </footer> --}}
    <footer class="bottom-nav">
        <!-- Left Arrow -->
        <button id="btn-prev" class="arrow-btn light" onclick="showTask1()">←</button>

        <!-- Center Tabs -->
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

        <!-- Right Arrow -->
        <button id="btn-next" class="arrow-btn dark" onclick="showTask2()">→</button>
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
        //     let timeInSeconds = 60 * 60; // 50 minutes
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

            let timeInSeconds = 60 * 60; // 60 minutes
            let timerInterval;

            /* Start Audio */
            if (audio) {
                audio.play().catch(() => {});
            }

            /* Start Timer */
            function startTimer() {

                timerInterval = setInterval(function() {

                    if (timeInSeconds <= 0) {
                        clearInterval(timerInterval);
                        document.getElementById("exam-form").submit();
                        return;
                    }

                    timeInSeconds--;

                    const minutes = Math.floor(timeInSeconds / 60);
                    const seconds = timeInSeconds % 60;

                    if (timerText) {
                        timerText.textContent =
                            minutes + " : " + seconds.toString().padStart(2, '0') + " minutes remaining";
                    }

                }, 1000);
            }

            startTimer();

            /* Finish Button */
            if (finishBtn) {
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
                            clearInterval(timerInterval);
                            if (audio) audio.pause();
                            document.getElementById("exam-form").submit();
                        }

                    });

                });
            }

        });
    </script>

    <script>
        // =====================
        // WORD COUNT (FIX: counts correctly, textarea scrolls)
        // =====================
        // function setupWordCount(textareaId, countId) {
        //     const textarea = document.getElementById(textareaId);
        //     const countDisplay = document.getElementById(countId);
        //     textarea.addEventListener('input', function() {
        //         const text = textarea.value.trim();
        //         const words = text ? text.split(/\s+/).length : 0;
        //         countDisplay.innerText = words;
        //     });
        // }

        // setupWordCount('task1-input', 'count1');
        // setupWordCount('task2-input', 'count2');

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

        // =====================
        // NAVIGATION (FIX: correct prev/next + tab switching)
        // =====================
        let currentTask = 1; // track which task is active

        function showTask1() {
            currentTask = 1;

            document.getElementById('task1-view').classList.add('active');
            document.getElementById('task2-view').classList.remove('active');

            // Tabs
            document.getElementById('tab-task1').classList.add('active');
            document.getElementById('tab-task2').classList.remove('active');

            // Arrows: on Task 1, prev is disabled, next is enabled
            document.getElementById('btn-prev').className = 'arrow-btn light';
            document.getElementById('btn-next').className = 'arrow-btn dark';

            // Right indicator shows "next" task
            document.getElementById('nav-right-indicator').innerHTML = `
                <span class="inactive-text">Task 2</span>
                <span class="inactive-sub">2 of 2</span>
            `;
        }

        function showTask2() {
            currentTask = 2;

            document.getElementById('task2-view').classList.add('active');
            document.getElementById('task1-view').classList.remove('active');

            // Tabs
            document.getElementById('tab-task2').classList.add('active');
            document.getElementById('tab-task1').classList.remove('active');

            // Arrows: on Task 2, prev is enabled, next is disabled
            document.getElementById('btn-prev').className = 'arrow-btn dark';
            document.getElementById('btn-next').className = 'arrow-btn light';

            // Right indicator shows "prev" task
            document.getElementById('nav-right-indicator').innerHTML = `
                <span class="inactive-text">Task 1</span>
                <span class="inactive-sub">1 of 2</span>
            `;
        }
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

        // Disable Text Selection (optional — remove if you want users to select for highlighting)
        // document.addEventListener('selectstart', function(e) {
        //     e.preventDefault();
        // });

        // Detect DevTools open (basic method)
      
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
