<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IELTS Writing Test</title>
    <style>
        /* --- CSS STYLING --- */
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            color: #333;
        }

        /* Pink Header */
        /* --- UPDATED HEADER STYLING --- */
        .top-bar {
            background-color: #e6b8af;
            height: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid #d0a49c;
            position: sticky;
            top: 0;
            z-index: 1000;
            white-space: nowrap;
        }

        .timer-group {
            display: flex;
            align-items: center;
            gap: 20px;
            font-weight: bold;
            font-size: 15px;
            color: #1a1a1a;
        }

        .audio-status {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: 10px;
        }

        .actions-group {
            display: flex;
            align-items: center;
            gap: 15px;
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

        /* Layout */
        .container {
            padding: 20px 40px;
            max-width: 1400px;
            margin: auto;
        }

        .task-header {
            border: 1px solid #ccc;
            padding: 0 15px;
            margin-bottom: 25px;
        }

        .task-content {
            display: flex;
            gap: 30px;
            margin-bottom: 50px;
            align-items: flex-start;
        }

        /* Prompt & Input Panes */
        .prompt-box {
            flex: 1;
            line-height: 1.6;
            font-size: 15px;
        }

        .input-box {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        textarea {
            width: 100%;
            height: 450px;
            padding: 15px;
            border: 1px solid #999;
            resize: vertical;
            font-size: 16px;
            font-family: inherit;
            box-sizing: border-box;
            outline-color: #f4cccc;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .word-count {
            margin-top: 8px;
            font-size: 14px;
            color: #555;
            font-weight: bold;
        }

        hr {
            border: 0;
            border-top: 1px solid #ddd;
            margin: 40px 0;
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

        #start-modal .modal-content {
            background: #ffffff;
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        #start-modal .modal-content h2 {
            margin-bottom: 10px;
            color: #333;
        }

        #start-modal .modal-content p.sub {
            margin-bottom: 25px;
            color: #666;
            font-size: 14px;
        }

        #student-id {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            outline: none;
            box-sizing: border-box;
        }

        #start-exam-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        #start-exam-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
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

    <!-- Start Modal -->
    <div id="start-modal">
        <div class="modal-content">
            <h2>Start Exam</h2>
            <p class="sub">Please enter your Student ID to begin</p>
            <p id="error-message" style="margin-bottom:25px; color:#666; font-size:14px; color:red;"></p>

            <input type="text" id="student-id" placeholder="Enter Your ID"
                onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 8px rgba(102,126,234,0.3)'"
                onblur="this.style.borderColor='#ddd'; this.style.boxShadow='none'">

            <button id="start-exam-btn">Start Exam</button>
        </div>
    </div>

    <!-- Main Content -->
    <form id="exam-form" action="{{ route('WritingTest.writing_test_store') }}" method="POST">
        @csrf
        <input type="hidden" class="id" name="student_id" value="21123">
        <input type="hidden" class="test_id" name="test_id" value="{{ $writing_module_id }}">
        <input type="hidden" class="test_id" name="writing_module_type_id" value="{{ $writing_type_module->id }}">
        <div class="container">
            <section class="task-section">
                <div class="task-header">
                    <h2>Writing (Task 1)</h2>
                    <p>You should spend about 20 minutes on this task. Write at least 150 words.</p>
                </div>

                <div class="task-content">
                    <div class="prompt-box">
                        <h3>Task 1</h3>
                        <p><em>You should spend about 20 minutes on this task.</em></p>
                        <p><strong>You are visiting another town next month for a short break. Write a letter to the
                                tourist information centre. In your letter</strong></p>
                        <ul>
                            <li>Tell them how long you are staying</li>
                            <li>Ask for some suggestions for what to do</li>
                            <li>Find out if there are any local events happening at the time</li>
                        </ul>
                        <p>You do NOT need to write any addresses.</p>
                        <p>Write at least <strong>150 words</strong>.</p>
                    </div>
                    <div class="input-box">
                        <textarea id="task1-input" name="part_one_attempted" placeholder="Start writing here..."></textarea>
                        <div class="word-count">Word Count: <span id="count1">0</span></div>
                        <input type="hidden" id="part1" name="part_one_word_count">
                    </div>
                </div>
            </section>

            <hr>

            <section class="task-section">
                <div class="task-content">
                    <div class="prompt-box">
                        <h3>Task 2</h3>
                        <p><em>You should spend about 40 minutes on this task.</em></p>
                        <p><strong>Write about the following topic:</strong></p>
                        <p><strong>In many countries, schoolchildren are required to wear school uniforms.</strong></p>
                        <p><strong>Do you think this should be enforced in all schools?</strong></p>
                        <p>Give reasons for your answer and include any relevant examples from your own knowledge or
                            experience.</p>
                        <p>Write at least <strong>250 words</strong>.</p>
                    </div>
                    <div class="input-box">
                        <textarea id="task2-input" name="part_two_attempted" placeholder="Start writing here..."></textarea>
                        <div class="word-count">Word Count: <span id="count2">0</span></div>
                        <input type="hidden" id="part2" name="part_two_word_count">
                    </div>
                </div>
            </section>
        </div>

    </form>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('start-modal');
            const startBtn = document.getElementById('start-exam-btn');
            const timerText = document.getElementById('timer-text');
            const finishBtn = document.getElementById('finish-btn');

            let timerInterval = null;
            let timeInSeconds = 60 * 60;
            let examStarted = false;

            /* Page Load */
            window.onload = function() {
                modal.style.display = 'flex';
            };

            /* ── Word Count ── */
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

            /* ── Start Button ── */
            startBtn.addEventListener('click', function() {
                const studentId = $('#student-id').val().trim();
                $('.id').val(studentId);

                if (studentId === '') {
                    $('#error-message').html('<strong>Please enter your ID</strong>');
                    return;
                }

                $.ajax({
                    url: "{{ route('student_module.exits') }}",
                    type: "GET",
                    data: {
                        student_id: studentId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (Object.keys(response).length > 0) {
                            $('#error-message').html('');
                            examStarted = true;
                            modal.style.display = 'none';

                            timerInterval = setInterval(function() {
                                if (timeInSeconds > 0) {
                                    timeInSeconds--;
                                    const minutes = Math.floor(timeInSeconds / 60);
                                    const seconds = timeInSeconds % 60;
                                    timerText.textContent =
                                        `${minutes} : ${seconds.toString().padStart(2, '0')} minutes remaining`;
                                } else {
                                    endExam();
                                }
                            }, 1000);

                        } else {
                            $('#error-message').html('<strong>Invalid Student ID!</strong>');
                        }
                    },
                    error: function() {
                        $('#error-message').html(
                            '<strong>Server Error! Please try again.</strong>');
                    }
                });
            });

            /* ── Finish Button ── */
            document.getElementById("finish-btn").addEventListener("click", function() {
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
                        document.getElementById("exam-form").submit();
                        endExam();
                    }
                });
            });

            /* ── End Exam ── */
            function endExam() {
                clearInterval(timerInterval);
            }
        });
    </script>

</body>

</html>
