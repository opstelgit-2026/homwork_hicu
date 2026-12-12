<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Result</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .result-wrapper {
            max-width: 1100px;
            margin: auto;
            background: #ffffff;
            padding: 25px 35px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        /* Header */
        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e5e5e5;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .result-title {
            font-size: 22px;
            font-weight: 600;
            color: #2c3e50;
        }

        .band-box {
            background: #2e86de;
            color: #fff;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
        }

        /* Summary */
        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .summary div {
            background: #f1f3f6;
            padding: 8px 15px;
            border-radius: 5px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background: #34495e;
            color: white;
        }

        th,
        td {
            padding: 6px 8px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }

        .correct {
            color: #27ae60;
            font-weight: 600;
        }

        .wrong {
            color: #e74c3c;
            font-weight: 600;
        }

        .status-correct {
            background: #d4edda;
            color: #155724;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 11px;
        }

        .status-wrong {
            background: #f8d7da;
            color: #721c24;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 11px;
        }

        .back-btn {
            text-decoration: none;
            background: #ecf0f1;
            color: #2c3e50;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #dcdde1;
        }


        /* Make everything compact so 40 fits in 1 page */
        tbody tr {
            height: 28px;
        }

        .top-bar {
            margin-bottom: 10px;
        }

        .back-btn {
            text-decoration: none;
            font-size: 13px;
            color: #2c3e50;
            background: #ecf0f1;
            padding: 6px 12px;
            border-radius: 4px;
        }

        .back-btn:hover {
            background: #dcdde1;
        }

        /* Header */
        .official-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .header-left h2 {
            margin: 0;
            font-size: 22px;
            color: #2c3e50;
        }

        .sub-text {
            margin: 3px 0 0 0;
            font-size: 12px;
            color: #777;
        }

        .header-right {
            text-align: center;
        }

        .band-score {
            font-size: 32px;
            font-weight: bold;
            color: #2e86de;
        }

        .band-label {
            font-size: 12px;
            color: #555;
        }

        .section-divider {
            margin: 15px 0;
            border: 0;
            border-top: 1px solid #e0e0e0;
        }

        /* Candidate Info */
        .info-section {
            font-size: 14px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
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
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .summary-box {
            flex: 1;
            text-align: center;
        }

        .summary-value {
            font-size: 20px;
            font-weight: bold;
        }

        .summary-label {
            font-size: 12px;
            color: #777;
        }

        .text-green {
            color: #27ae60;
        }

        .text-red {
            color: #e74c3c;
        }

        /* Overall band score card */
        .overall-card {
            text-align: center;
            padding: 30px 20px;
        }

        .overall-band-score {
            font-size: 56px;
            font-weight: bold;
            color: #2e86de;
            line-height: 1;
        }

        .overall-band-label {
            font-size: 14px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 6px;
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
        }
    </style>
</head>

<body>

    @php
        // Collect all four band scores safely (fallback to 0 if not graded yet)
        $listeningBand = $bandScore ?? 0;
        $readingBand = $reading_bandScore ?? 0;
        $writingBand = $writing_test->teachers_overall_brand ?? 0;
        $speakingBand = $speaking_test->teachers_overall_brand ?? 0;

        $overallBand = ($listeningBand + $readingBand + $writingBand + $speakingBand) / 4;

        // Standard IELTS rounding to nearest 0.5
        $roundedOverall = round($overallBand * 2) / 2;
    @endphp

    <!-- Overall Band Score Card -->
    <div class="result-wrapper overall-card">

        <p class="sub-text">International English Language Testing System</p>

        <div class="overall-band-score">
            {{ number_format($roundedOverall, 1) }}
        </div>
        <div class="overall-band-label">Overall Band Score</div>

        <hr class="section-divider">

        <div class="summary-section">
            <div class="summary-box">
                <div class="summary-value">{{ number_format($listeningBand, 1) }}</div>
                <div class="summary-label">Listening</div>
            </div>
            <div class="summary-box">
                <div class="summary-value">{{ number_format($readingBand, 1) }}</div>
                <div class="summary-label">Reading</div>
            </div>
            <div class="summary-box">
                <div class="summary-value">{{ number_format($writingBand, 1) }}</div>
                <div class="summary-label">Writing</div>
            </div>
            <div class="summary-box">
                <div class="summary-value">{{ number_format($speakingBand, 1) }}</div>
                <div class="summary-label">Speaking</div>
            </div>
        </div>

    </div>
    <br>
    <br>

    <div class="result-wrapper">

        <!-- Top Bar -->
        <div class="top-bar">
            <a href="{{ route('day_wise_result.student_result_list') }}" class="back-btn">
                &#8592; Back to Home
            </a>
        </div>

        <!-- Official Header -->
        <div class="official-header">

            <div class="header-left">
                {{-- <h2>IELTS Reading Test Report</h2> --}}
                <p class="sub-text">International English Language Testing System</p>
            </div>

            <div class="header-right">
                <div class="band-score">
                    {{ number_format($bandScore, 1) }}
                </div>
                <div class="band-label">Overall Band Score</div>
            </div>

        </div>

        <hr class="section-divider">

        <!-- Candidate Information -->
        <div class="info-section">

            <div class="info-row">
                <div class="info-item">
                    <span class="label">Candidate Name & Email</span>
                    @php
                        $student = DB::table('users')->where('users.id', $student_id)->first();
                    @endphp
                    <span class="value">{{ $student->name ?? '' }}({{ $student->email ?? '' }})</span>
                </div>

                <div class="info-item">
                    <span class="label">Day No</span>
                    <span class="value" style="text-align: center;">{{ str_replace('Day', '', $day_name->day) }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Module</span>
                    <span class="value">{{ $listening_module_name }}</span>
                </div>

                <div class="info-item">
                    <span class="label">Test Type</span>
                    <span class="value">Listening</span>
                </div>
            </div>

        </div>

        <hr class="section-divider">

        <!-- Test Summary -->
        <div class="summary-section">

            <div class="summary-box">
                <div class="summary-value">{{ $totalQuestions }}</div>
                <div class="summary-label">Total Questions</div>
            </div>

            <div class="summary-box">
                <div class="summary-value text-green">{{ $correctCount }}</div>
                <div class="summary-label">Correct Answers</div>
            </div>

            <div class="summary-box">
                <div class="summary-value text-red">
                    {{ $totalQuestions - $correctCount }}
                </div>
                <div class="summary-label">Incorrect Answers</div>
            </div>



        </div>

        <hr class="section-divider">
        <table>
            <thead>
                <tr>
                    <th>Q</th>
                    <th>Attempt Answer</th>
                    <th>Correct Answer</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($results as $result)
                    <tr>
                        <td>{{ $result['question_no'] }}</td>

                        <td>
                            @if ($result['is_correct'])
                                <span class="correct">
                                    {{ $result['student_answer'] }}
                                </span>
                            @else
                                <span class="wrong">
                                    {{ $result['student_answer'] }}
                                </span>
                            @endif
                        </td>

                        <td class="correct">
                            {{ $result['correct_answer'] }}
                        </td>

                        <td>
                            @if ($result['is_correct'])
                                <span class="status-correct">Correct</span>
                            @else
                                <span class="status-wrong">Wrong</span>
                            @endif
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </div>
    <br>
    <br>
    <div class="result-wrapper">

        <!-- Top Bar -->
        <div class="top-bar">
            <a href="{{ route('day_wise_result.student_result_list') }}" class="back-btn">
                &#8592; Back to Home
            </a>
        </div>

        <!-- Official Header -->
        <div class="official-header">

            <div class="header-left">

                <p class="sub-text">International English Language Testing System</p>
            </div>

            <div class="header-right">
                <div class="band-score">
                    {{ number_format($reading_bandScore, 1) }}
                </div>
                <div class="band-label">Overall Band Score</div>
            </div>

        </div>

        <hr class="section-divider">

        <!-- Candidate Information -->
        <div class="info-section">

            <div class="info-row">
                <div class="info-item">
                    <span class="label">Candidate Name & Email</span>
                    @php
                        $student = DB::table('users')->where('users.id', $student_id)->first();
                    @endphp
                    <span class="value">{{ $student->name ?? '' }}({{ $student->email ?? '' }})</span>
                </div>
                <div class="info-item">
                    <span class="label">Day No</span>
                    <span class="value"
                        style="text-align: center;">{{ str_replace('Day', '', $day_name->day) }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Module</span>
                    <span class="value">{{ $reading_module_name }}</span>
                </div>

                <div class="info-item">
                    <span class="label">Test Type</span>
                    <span class="value">Reading</span>
                </div>
            </div>

        </div>

        <hr class="section-divider">

        <!-- Test Summary -->
        <div class="summary-section">

            <div class="summary-box">
                <div class="summary-value">{{ $reading_totalQuestions }}</div>
                <div class="summary-label">Total Questions</div>
            </div>

            <div class="summary-box">
                <div class="summary-value text-green">{{ $reading_correctCount }}</div>
                <div class="summary-label">Correct Answers</div>
            </div>

            <div class="summary-box">
                <div class="summary-value text-red">
                    {{ $reading_totalQuestions - $reading_correctCount }}
                </div>
                <div class="summary-label">Incorrect Answers</div>
            </div>



        </div>

        <hr class="section-divider">
        <table>
            <thead>
                <tr>
                    <th>Q</th>
                    <th>Attempt Answer</th>
                    <th>Correct Answer</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($reading_results as $result)
                    <tr>
                        <td>{{ $result['question_no'] }}</td>

                        <td>
                            @if ($result['is_correct'])
                                <span class="correct">
                                    {{ $result['student_answer'] }}
                                </span>
                            @else
                                <span class="wrong">
                                    {{ $result['student_answer'] }}
                                </span>
                            @endif
                        </td>

                        <td class="correct">
                            {{ $result['correct_answer'] }}
                        </td>

                        <td>
                            @if ($result['is_correct'])
                                <span class="status-correct">Correct</span>
                            @else
                                <span class="status-wrong">Wrong</span>
                            @endif
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </div>
    <br>
    <br>

    {{-- ================= SPEAKING TEST (fixed) ================= --}}
    {{-- <div class="result-wrapper">

        <!-- Top Bar -->
        <div class="top-bar">
            <a href="{{ route('day_wise_result.student_result_list') }}" class="back-btn">
                &#8592; Back to Home
            </a>
        </div>

       
        <div class="official-header">

            <div class="header-left">

                <p class="sub-text">International English Language Testing System</p>
            </div>

            <div class="header-right">
                <div class="band-score">
                    {{ number_format($speaking_test->teachers_overall_brand, 1) }}
                </div>
                <div class="band-label">Overall Band Score</div>
            </div>

        </div>

        <hr class="section-divider">

       
        <div class="info-section">

            <div class="info-row">
                <div class="info-item">
                    <span class="label">Candidate Name & Email</span>
                    @php
                        $student = DB::table('users')->where('users.id', $student_id)->first();
                    @endphp
                    <span class="value">{{ $student->name ?? '' }}({{ $student->email ?? '' }})</span>
                </div>
                <div class="info-item">
                    <span class="label">Day No</span>
                    <span class="value"
                        style="text-align: center;">{{ str_replace('Day', '', $day_name->day) }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Module</span>
                    <span class="value">{{ $speaking_module_name }}</span>
                </div>

                <div class="info-item">
                    <span class="label">Test Type</span>
                    <span class="value">Speaking</span>
                </div>
            </div>

        </div>

        <hr class="section-divider">

        <!-- Test Summary -->

        <hr class="section-divider">
        <div style="padding:16px 22px; display:flex; flex-direction:column; gap:12px;">

           
            <div style="background:#f8fafc; border:1px solid #e4eaf2; border-radius:8px; padding:14px 16px;">

               
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">

                    <div style="display:flex; align-items:center; gap:8px;">
                        @php
                            $teachers = DB::table('users')->where('users.id', $speaking_test->teacher_id)->first();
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
                        {{ $speaking_test->updated_at->format('d M Y, h:i A') }}
                    </span>

                </div>

              
                <div
                    style="font-size:14px; color:#2d3748; line-height:1.7; padding:10px 12px; background:#fff; border:1px solid #e4eaf2; border-radius:6px; border-left:3px solid #1967d2;">
                    {{ $speaking_test->teachers_feedback ?? 'No feedback provided yet.' }}
                </div>

            </div>
           

        </div>

    </div> --}}
    <br>
    <br>

    {{-- ================= WRITING TEST (fixed) ================= --}}
    {{-- <div class="result-wrapper">


        <div class="top-bar">
            <a href="{{ route('day_wise_result.student_result_list') }}" class="back-btn">
                &#8592; Back to Home
            </a>
        </div>


        <div class="official-header">

            <div class="header-left">

                <p class="sub-text">International English Language Testing System</p>
            </div>

            <div class="header-right">
                <div class="band-score">
                    {{ number_format($writing_test->teachers_overall_brand, 1) }}
                </div>
                <div class="band-label">Overall Band Score</div>
            </div>

        </div>

        <hr class="section-divider">


        <div class="info-section">

            <div class="info-row">
                <div class="info-item">
                    <span class="label">Candidate Name & Email</span>
                    @php
                        $student = DB::table('users')->where('users.id', $student_id)->first();
                    @endphp
                    <span class="value">{{ $student->name ?? '' }}({{ $student->email ?? '' }})</span>
                </div>
                <div class="info-item">
                    <span class="label">Day No</span>
                    <span class="value"
                        style="text-align: center;">{{ str_replace('Day', '', $day_name->day) }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Module</span>
                    <span class="value">{{ $writing_module_name }}</span>
                </div>

                <div class="info-item">
                    <span class="label">Test Type</span>
                    <span class="value">Writing</span>
                </div>
            </div>

        </div>

        <hr class="section-divider">



        <hr class="section-divider">
        <div style="padding:20px 22px 24px; display:flex; flex-direction:column; gap:12px;">

            <div
                style="font-size:11px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; color:#8a94a6;">
                Examiner Feedback
            </div>

            <div
                style="background:linear-gradient(180deg,#fbfcfe 0%,#f5f8fc 100%); border:1px solid #e4eaf2; border-left:3px solid #1967d2; border-radius:10px; padding:16px 18px; box-shadow:0 2px 10px rgba(15,35,70,.04);">

                <div
                    style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; padding-bottom:12px; margin-bottom:14px; border-bottom:1px dashed #dde5ef;">

                    <div style="display:flex; align-items:center; gap:10px;">
                        @php
                            $teachers = DB::table('users')->where('users.id', $writing_test->teacher_id)->first();
                        @endphp

                        <div
                            style="width:36px; height:36px; border-radius:50%; background:#1967d2; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:700; color:#fff; flex-shrink:0; box-shadow:0 3px 8px rgba(25,103,210,.28);">
                            {{ strtoupper(substr($teachers->name ?? 'T', 0, 1)) }}
                        </div>

                        <span style="font-size:14px; font-weight:600; color:#1a1a2e; line-height:1.35;">
                            {{ $teachers->name ?? 'Teacher' }}
                            <span
                                style="display:block; font-size:10.5px; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:#8a94a6;">Examiner</span>
                        </span>
                    </div>

                    <span
                        style="display:inline-flex; align-items:center; gap:5px; font-size:11.5px; color:#6b7c93; background:#fff; border:1px solid #e9eef5; border-radius:999px; padding:5px 12px; white-space:nowrap;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        {{ $writing_test->updated_at->format('d M Y, h:i A') }}
                    </span>

                </div>

                @php
                    $feedbackText = trim((string) ($writing_test->feedback ?? ''));
                @endphp

                @if ($feedbackText !== '')
                    <div
                        style="display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap;">
                        <span style="font-size:12.5px; color:#6b7c93; line-height:1.6;">
                            Detailed written feedback is ready for this test.
                        </span>

                        <a href="{{ route('writing_test.student_writing_result_print', [
                            'day_id' => $day_id ?? request('day_id'),
                            'student_id' => $student_id ?? request('student_id'),
                            'writing_id' => $writing_id ?? (request('writing_id') ?? request('test_id')),
                        ]) }}"
                            target="_blank"
                            style="display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#fff; background:#1967d2; border:1px solid #1557b0; border-radius:8px; padding:10px 18px; text-decoration:none; box-shadow:0 6px 16px rgba(25,103,210,.24);">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <path d="M14 2v6h6" />
                                <path d="M8 13h8M8 17h5" />
                            </svg>
                            View Feedback Paper
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h13" />
                                <path d="M12 6l6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                @else
                    <div
                        style="display:flex; align-items:center; gap:9px; font-size:13px; color:#8a94a6; font-style:italic; padding:11px 14px; background:#fff; border:1px dashed #e4eaf2; border-radius:8px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            style="flex-shrink:0;">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4M12 16h.01" />
                        </svg>
                        No feedback provided yet.
                    </div>
                @endif

            </div>

        </div>

    </div> --}}

{{-- ================= SPEAKING TEST (fixed) ================= --}}
@if (!empty($speaking_test))
    <div class="result-wrapper">

        <!-- Top Bar -->
        <div class="top-bar">
            <a href="{{ route('day_wise_result.student_result_list') }}" class="back-btn">
                &#8592; Back to Home
            </a>
        </div>

        <!-- Official Header -->
        <div class="official-header">

            <div class="header-left">

                <p class="sub-text">International English Language Testing System</p>
            </div>

            <div class="header-right">
                <div class="band-score">
                    {{ number_format((float) ($speaking_test->teachers_overall_brand ?? 0), 1) }}
                </div>
                <div class="band-label">Overall Band Score</div>
            </div>

        </div>

        <hr class="section-divider">

        <!-- Candidate Information -->
        <div class="info-section">

            <div class="info-row">
                <div class="info-item">
                    <span class="label">Candidate Name & Email</span>
                    @php
                        $student = DB::table('users')->where('users.id', $student_id)->first();
                    @endphp
                    <span class="value">{{ $student->name ?? '' }}({{ $student->email ?? '' }})</span>
                </div>
                <div class="info-item">
                    <span class="label">Day No</span>
                    <span class="value"
                        style="text-align: center;">{{ str_replace('Day', '', $day_name->day ?? '') }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Module</span>
                    <span class="value">{{ $speaking_module_name ?? '-' }}</span>
                </div>

                <div class="info-item">
                    <span class="label">Test Type</span>
                    <span class="value">Speaking</span>
                </div>
            </div>

        </div>

        <hr class="section-divider">

        <!-- Test Summary -->

        <hr class="section-divider">
        <div style="padding:16px 22px; display:flex; flex-direction:column; gap:12px;">

            <div style="background:#f8fafc; border:1px solid #e4eaf2; border-radius:8px; padding:14px 16px;">

                {{-- Row: Avatar + Name | Date --}}
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">

                    <div style="display:flex; align-items:center; gap:8px;">
                        @php
                            $teachers = !empty($speaking_test->teacher_id)
                                ? DB::table('users')->where('users.id', $speaking_test->teacher_id)->first()
                                : null;
                        @endphp
                        {{-- Avatar initial --}}
                        <div
                            style="width:28px; height:28px; border-radius:50%; background:#e8f0fe; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:700; color:#1967d2; flex-shrink:0;">
                            {{ strtoupper(substr($teachers->name ?? 'T', 0, 1)) }}
                        </div>
                        {{-- Teacher name --}}
                        <span style="font-size:13px; font-weight:600; color:#1a1a2e;">
                            {{ $teachers->name ?? 'Teacher' }}
                        </span>
                    </div>

                    {{-- Date --}}
                    <span style="font-size:11px; color:#999;">
                        {{ optional($speaking_test->updated_at)->format('d M Y, h:i A') }}
                    </span>

                </div>

                {{-- Feedback text --}}
                <div
                    style="font-size:14px; color:#2d3748; line-height:1.7; padding:10px 12px; background:#fff; border:1px solid #e4eaf2; border-radius:6px; border-left:3px solid #1967d2;">
                    {{ $speaking_test->teachers_feedback ?? 'No feedback provided yet.' }}
                </div>

            </div>

        </div>

    </div>
    <br>
    <br>
@endif

{{-- ================= WRITING TEST (fixed) ================= --}}
@if (!empty($writing_test))
    <div class="result-wrapper">


        <div class="top-bar">
            <a href="{{ route('day_wise_result.student_result_list') }}" class="back-btn">
                &#8592; Back to Home
            </a>
        </div>


        <div class="official-header">

            <div class="header-left">

                <p class="sub-text">International English Language Testing System</p>
            </div>

            <div class="header-right">
                <div class="band-score">
                    {{ number_format((float) ($writing_test->teachers_overall_brand ?? 0), 1) }}
                </div>
                <div class="band-label">Overall Band Score</div>
            </div>

        </div>

        <hr class="section-divider">


        <div class="info-section">

            <div class="info-row">
                <div class="info-item">
                    <span class="label">Candidate Name & Email</span>
                    @php
                        $student = DB::table('users')->where('users.id', $student_id)->first();
                    @endphp
                    <span class="value">{{ $student->name ?? '' }}({{ $student->email ?? '' }})</span>
                </div>
                <div class="info-item">
                    <span class="label">Day No</span>
                    <span class="value"
                        style="text-align: center;">{{ str_replace('Day', '', $day_name->day ?? '') }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Module</span>
                    <span class="value">{{ $writing_module_name ?? '-' }}</span>
                </div>

                <div class="info-item">
                    <span class="label">Test Type</span>
                    <span class="value">Writing</span>
                </div>
            </div>

        </div>

        <hr class="section-divider">



        <hr class="section-divider">
        <div style="padding:20px 22px 24px; display:flex; flex-direction:column; gap:12px;">

            <div
                style="font-size:11px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; color:#8a94a6;">
                Examiner Feedback
            </div>

            <div
                style="background:linear-gradient(180deg,#fbfcfe 0%,#f5f8fc 100%); border:1px solid #e4eaf2; border-left:3px solid #1967d2; border-radius:10px; padding:16px 18px; box-shadow:0 2px 10px rgba(15,35,70,.04);">

                <div
                    style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; padding-bottom:12px; margin-bottom:14px; border-bottom:1px dashed #dde5ef;">

                    <div style="display:flex; align-items:center; gap:10px;">
                        @php
                            $teachers = !empty($writing_test->teacher_id)
                                ? DB::table('users')->where('users.id', $writing_test->teacher_id)->first()
                                : null;
                        @endphp

                        <div
                            style="width:36px; height:36px; border-radius:50%; background:#1967d2; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:700; color:#fff; flex-shrink:0; box-shadow:0 3px 8px rgba(25,103,210,.28);">
                            {{ strtoupper(substr($teachers->name ?? 'T', 0, 1)) }}
                        </div>

                        <span style="font-size:14px; font-weight:600; color:#1a1a2e; line-height:1.35;">
                            {{ $teachers->name ?? 'Teacher' }}
                            <span
                                style="display:block; font-size:10.5px; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:#8a94a6;">Examiner</span>
                        </span>
                    </div>

                    <span
                        style="display:inline-flex; align-items:center; gap:5px; font-size:11.5px; color:#6b7c93; background:#fff; border:1px solid #e9eef5; border-radius:999px; padding:5px 12px; white-space:nowrap;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        {{ optional($writing_test->updated_at)->format('d M Y, h:i A') }}
                    </span>

                </div>

                @php
                    $feedbackText = trim((string) ($writing_test->feedback ?? ''));
                @endphp

                @if ($feedbackText !== '')
                    <div
                        style="display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap;">
                        <span style="font-size:12.5px; color:#6b7c93; line-height:1.6;">
                            Detailed written feedback is ready for this test.
                        </span>

                        <a href="{{ route('writing_test.student_writing_result_print', [
                            'day_id' => $day_id ?? request('day_id'),
                            'student_id' => $student_id ?? request('student_id'),
                            'writing_id' => $writing_id ?? (request('writing_id') ?? request('test_id')),
                        ]) }}"
                            target="_blank"
                            style="display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#fff; background:#1967d2; border:1px solid #1557b0; border-radius:8px; padding:10px 18px; text-decoration:none; box-shadow:0 6px 16px rgba(25,103,210,.24);">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <path d="M14 2v6h6" />
                                <path d="M8 13h8M8 17h5" />
                            </svg>
                            View Feedback Paper
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h13" />
                                <path d="M12 6l6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                @else
                    <div
                        style="display:flex; align-items:center; gap:9px; font-size:13px; color:#8a94a6; font-style:italic; padding:11px 14px; background:#fff; border:1px dashed #e4eaf2; border-radius:8px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            style="flex-shrink:0;">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4M12 16h.01" />
                        </svg>
                        No feedback provided yet.
                    </div>
                @endif

            </div>

        </div>

    </div>
@endif

</body>

</html>
