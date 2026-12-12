<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reading Test Result</title>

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


    <div class="result-wrapper">

        <!-- Top Bar -->
        <div class="top-bar">
            <a href="{{ route('day_wise_result.day_wise') }}" class="back-btn">
                &#8592; Back to ALL Result List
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
            <a href="{{ route('day_wise_result.day_wise') }}" class="back-btn">
                &#8592; Back to ALL Result List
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




</body>

</html>
