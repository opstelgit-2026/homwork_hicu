<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HICU Homework - HEXA'S Zindabazar</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #b8e6e1 0%, #a8ddd8 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .header {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .logo-main {
            font-size: 42px;
            font-weight: bold;
            color: #2c3e9e;
            letter-spacing: 2px;
            line-height: 1;
        }

        .logo-accent {
            color: #e63946;
        }

        .logo-sub {
            font-size: 14px;
            color: #e63946;
            letter-spacing: 3px;
            font-weight: 600;
            margin-top: -5px;
        }

        /* AVATAR */
            /* ── AVATAR & DROPDOWN ── */
        .user-menu {
            position: relative;
        }

        #userAvatar {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 5px 14px 5px 5px;
            border-radius: 40px;
            background: #fff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .1);
            cursor: pointer;
            transition: all .2s;
            max-width: 220px;
        }

        #userAvatar:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(44, 62, 158, .16);
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
        }

        .avatar-name {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dropdown {
            position: absolute;
            top: 60px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all .3s ease;
            z-index: 1000;
        }

        .dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 15px;
            width: 16px;
            height: 16px;
            background: white;
            transform: rotate(45deg);
            border-radius: 2px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: #2d3748;
            text-decoration: none;
            font-size: 15px;
            transition: all .2s ease;
            border-bottom: 1px solid #e2e8f0;
        }

        .dropdown-item:first-child {
            border-radius: 12px 12px 0 0;
        }

        .dropdown-item:last-child {
            border-bottom: none;
            border-radius: 0 0 12px 12px;
        }

        .dropdown-item:hover {
            background: #f7fafc;
            color: #2563eb;
        }

        /* MAIN */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 40px;
            gap: 28px;
        }

        /* TITLE */
        .center-title {
            text-align: center;
        }

        .center-title h1 {
            font-size: 52px;
            font-weight: 700;
            color: #2c3e9e;
            letter-spacing: 5px;
            line-height: 1;
            margin-bottom: 6px;
        }

        .center-title p {
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 3px;
            color: #4a5568;
            text-transform: uppercase;
        }

        /* SECTION */
        .section-wrap {
            width: 100%;
            max-width: 760px;
        }

        .section-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .section-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #5a7a78;
            white-space: nowrap;
        }

        .section-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, rgba(44, 62, 158, .25), transparent);
        }

        /* DAYS GRID */
        .days-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
            gap: 12px;
        }

        .day-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 90px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all .3s ease;
            border: 1px solid #e4e4e4;
            background: #fff;
        }

        .day-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
        }

        .day-number {
            font-size: 22px;
            color: #333;
        }

        .day-text {
            font-size: 12px;
            color: #777;
        }

        .day-card.active {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .day-card.active .day-number {
            color: #2563eb;
        }

        .day-card.completed {
            background: #22c55e;
            border-color: #22c55e;
        }

        .day-card.completed .day-number {
            color: #fff;
        }

        .day-card.completed .day-text {
            color: rgba(255, 255, 255, .75);
        }

        .day-card.completed::after {
            content: "✓";
            position: absolute;
            top: 6px;
            right: 10px;
            font-size: 13px;
            background: #fff;
            color: #22c55e;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* RESULT GRID */
        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 14px;
        }

        .result-card {
            background: rgba(255, 255, 255, .92);
            border-radius: 14px;
            padding: 16px 18px;
            border: 1.5px solid rgba(255, 255, 255, .9);
            box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
            display: flex;
            flex-direction: column;
        }

        .rc-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .rc-day {
            font-size: 13px;
            font-weight: 700;
            color: #2c3e9e;
            letter-spacing: 1px;
        }

        .rc-badge {
            font-size: 10px;
            font-weight: 600;
            background: #dcfce7;
            color: #16a34a;
            padding: 3px 9px;
            border-radius: 20px;
        }

        .rc-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
        }

        .rc-row:last-of-type {
            border-bottom: none;
        }

        .rc-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .rc-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            display: inline-block;
        }

        .rc-val {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            max-width: 110px;
            text-align: right;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .rc-date {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 8px;
            text-align: right;
        }

        .rc-action {
            margin-top: 12px;
            border-top: 1px solid rgba(0, 0, 0, .07);
            padding-top: 12px;
        }

        .rc-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            background: #eff6ff;
            color: #2563eb;
            transition: background .2s;
            width: 100%;
        }

        .rc-btn:hover {
            background: #dbeafe;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 13px;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }

            .center-title h1 {
                font-size: 36px;
            }

            .header {
                padding: 16px 20px;
            }

            .btn-back {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 18px;
                background: #ffffff;
                border: 1.5px solid #e0e0e0;
                border-radius: 10px;
                color: #444;
                font-size: 14px;
                font-weight: 500;
                text-decoration: none;
                transition: all 0.2s ease;
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
            }

            .btn-back:hover {
                background: #f5f5f5;
                border-color: #bbb;
                color: #222;
                text-decoration: none;
                transform: translateX(-2px);
            }

            .btn-back i {
                font-size: 17px;
                line-height: 1;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <div class="logo">
            <div class="logo-main">HEXA<span class="logo-accent">S</span></div>
            <div class="logo-sub">ZINDABAZAR</div>
        </div>

        <div class="user-menu">
            <div id="userAvatar">
                <div class="avatar-circle">{{ mb_substr(Auth::user()->name, 0, 1) }}</div>
                <span class="avatar-name">{{ Auth::user()->name }}</span>
            </div>

            <div class="dropdown" id="dropdown">
                @if (auth()->user()->role == 'Admin')
                    <a href="{{ route('listening_module.list') }}" class="dropdown-item">
                        <span>🏠</span><span>Dashboard</span>
                    </a>
                @endif
                <a href="{{ route('frontend.exam_module_others') }}" class="dropdown-item">
                    <span>📅</span><span>Day Module</span>
                </a>
                <a href="{{ route('day_wise_result.student_result_list') }}" class="dropdown-item">
                    <span>📊</span><span>Result</span>
                </a>
                <a href="{{ route('logout') }}" class="dropdown-item"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <span>🚪</span><span>Logout</span>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Title -->
        <div class="center-title">
            <h1>HICU HOMEWORK</h1>
            <p>Daily Practice Portal</p>
        </div>

        <a href="{{ route('frontend.exam_module_others') }}"
            style="display:inline-flex; align-items:center; gap:10px; padding:10px 22px; background:linear-gradient(135deg,#667eea,#764ba2); border-radius:12px; color:#fff; font-size:14px; font-weight:600; text-decoration:none; box-shadow:0 4px 15px rgba(102,126,234,0.4); letter-spacing:0.3px;">
            <i class="ti ti-arrow-left" style="font-size:18px;"></i>
            <span>Back to Day Module</span>
        </a>
        <!-- Days Grid -->


        <!-- Result Grid -->
        @if ($result->count() > 0)
            <div class="section-wrap">
                <div class="section-head">
                    <span class="section-label">My Results</span>
                    <div class="section-line"></div>
                </div>
                <div class="result-grid">
                    @foreach ($result as $item)
                        @php
                            $dayModule = \App\Models\DayWiseModule::find($item->day_id);
                            $listening = \App\Models\ListeningModule::find($item->listening_id);
                            $reading = \App\Models\ReadingModule::find($item->reading_id);
                            $writing = \App\Models\WrittingModule::find($item->writing_id);
                            $speaking = \App\Models\SpeakingModule::find($item->speaking_id);
                        @endphp
                        <div class="result-card">

                            <!-- Card Header -->
                            <div class="rc-head">
                                <span class="rc-day">
                                    Day
                                    {{ str_pad(filter_var($dayModule->day ?? '', FILTER_SANITIZE_NUMBER_INT), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="rc-badge">Completed</span>
                            </div>

                            <!-- Module Rows -->
                            {{-- <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Listening</span>
                                <span class="rc-val">{{ $listening->name ?? '-' }}</span>
                            </div>
                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Reading</span>
                                <span class="rc-val">{{ $reading->name ?? '-' }}</span>
                            </div>
                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Writing</span>
                                <span class="rc-val">{{ $writing->name ?? '-' }}</span>
                            </div>
                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Speaking</span>
                                <span class="rc-val">{{ $speaking->name ?? '-' }}</span>
                            </div> --}}
                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Listening</span>
                                <span class="rc-val">
                                    @if ($listening->name ?? false)
                                        <span
                                            style="font-size:10px; font-weight:600; background:#dcfce7; color:#16a34a; padding:2px 8px; border-radius:20px;">
                                            ✓ Done
                                        </span>
                                    @else
                                        <span
                                            style="font-size:10px; font-weight:600; background:#fef3c7; color:#d97706; padding:2px 8px; border-radius:20px;">
                                            Pending
                                        </span>
                                    @endif
                                </span>
                            </div>

                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Reading</span>
                                <span class="rc-val">
                                    @if ($reading->name ?? false)
                                        <span
                                            style="font-size:10px; font-weight:600; background:#dcfce7; color:#16a34a; padding:2px 8px; border-radius:20px;">
                                            ✓ Done
                                        </span>
                                    @else
                                        <span
                                            style="font-size:10px; font-weight:600; background:#fef3c7; color:#d97706; padding:2px 8px; border-radius:20px;">
                                            Pending
                                        </span>
                                    @endif
                                </span>
                            </div>

                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Writing</span>
                                <span class="rc-val">
                                    @if ($writing->name ?? false)
                                        <span
                                            style="font-size:10px; font-weight:600; background:#dcfce7; color:#16a34a; padding:2px 8px; border-radius:20px;">
                                            ✓ Done
                                        </span>
                                    @else
                                        <span
                                            style="font-size:10px; font-weight:600; background:#fef3c7; color:#d97706; padding:2px 8px; border-radius:20px;">
                                            Pending
                                        </span>
                                    @endif
                                </span>
                            </div>

                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"></span>Speaking</span>
                                <span class="rc-val">
                                    @if ($speaking->name ?? false)
                                        <span
                                            style="font-size:10px; font-weight:600; background:#dcfce7; color:#16a34a; padding:2px 8px; border-radius:20px;">
                                            ✓ Done
                                        </span>
                                    @else
                                        <span
                                            style="font-size:10px; font-weight:600; background:#fef3c7; color:#d97706; padding:2px 8px; border-radius:20px;">
                                            Pending
                                        </span>
                                    @endif
                                </span>
                            </div>

                            <!-- Date -->
                            <div class="rc-row">
                                <span class="rc-label"><span class="rc-dot"
                                        style="background:#94a3b8;"></span>Submission Date</span>
                                <span
                                    class="rc-val">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</span>
                            </div>

                            <!-- Action Button -->
                            <div class="rc-action">
                                <a href="{{ route('day_wise_result.student_get_result', ['day_id' => $item->day_id, 'batch_id' => $item->batch_id]) }}"
                                    target="_blank" class="rc-btn">
                                    Click To View
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    <!-- Footer -->
    <div class="footer">
        Copyright &copy; All rights reserved.
    </div>

    <script>
        const userAvatar = document.getElementById('userAvatar');
        const dropdown = document.getElementById('dropdown');

        userAvatar.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('active');
        });
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && e.target !== userAvatar) {
                dropdown.classList.remove('active');
            }
        });
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    </script>

</body>

</html>
