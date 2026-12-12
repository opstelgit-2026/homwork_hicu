<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Module Complete</title>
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
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .header {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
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

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 10px 40px 20px;
            gap: 28px;
        }

        .day-badge {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #2c3e9e;
            background: rgba(44, 62, 158, .1);
            padding: 6px 20px;
            border-radius: 99px;
            border: 1px solid rgba(44, 62, 158, .2);
        }

        .flow-track {
            display: flex;
            align-items: center;
            gap: 0;
            background: rgba(255, 255, 255, .55);
            border: 1.5px solid rgba(255, 255, 255, .9);
            border-radius: 20px;
            padding: 20px 32px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 24px rgba(0, 0, 0, .07);
        }

        .flow-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            min-width: 110px;
            position: relative;
        }

        .step-icon-wrap {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            border: 2px solid rgba(255, 255, 255, .9);
            box-shadow: 0 4px 16px rgba(0, 0, 0, .1);
            transition: transform .2s;
            position: relative;
        }

        .step-icon-wrap:hover {
            transform: scale(1.08);
        }

        .step-listening .step-icon-wrap {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        }

        .step-reading .step-icon-wrap {
            background: linear-gradient(135deg, #fef9c3, #fde68a);
        }

        .step-writing .step-icon-wrap {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        }

        .step-listening.completed .step-icon-wrap,
        .step-reading.completed .step-icon-wrap,
        .step-writing.completed .step-icon-wrap {
            background: linear-gradient(135deg, #dcfce7, #86efac);
            border-color: #16a34a;
            box-shadow: 0 4px 16px rgba(22, 163, 74, .25);
        }

        .tick-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #16a34a;
            border: 2px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: white;
            font-weight: 700;
            animation: popIn .3s ease;
        }

        @keyframes popIn {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        .step-label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #4a5568;
        }

        .step-order {
            font-size: 10px;
            color: #94a3b8;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .complete-label {
            font-size: 10px;
            font-weight: 700;
            color: #16a34a;
            text-transform: uppercase;
        }

        .flow-arrow {
            display: flex;
            align-items: center;
            padding: 0 12px;
            margin-top: -18px;
        }

        .arrow-line {
            width: 36px;
            height: 2px;
            background: linear-gradient(to right, #94a3b8, #cbd5e1);
            position: relative;
        }

        .arrow-line::after {
            content: '';
            position: absolute;
            right: -1px;
            top: -4px;
            width: 0;
            height: 0;
            border-left: 8px solid #94a3b8;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
        }

        .flow-arrow.done .arrow-line {
            background: linear-gradient(to right, #16a34a, #4ade80);
        }

        .flow-arrow.done .arrow-line::after {
            border-left-color: #16a34a;
        }

        .id-card {
            background: rgba(255, 255, 255, .7);
            border: 1.5px solid rgba(255, 255, 255, .9);
            border-radius: 20px;
            padding: 28px 36px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 24px rgba(0, 0, 0, .07);
            width: 100%;
            max-width: 420px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .start-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 0;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(37, 99, 235, .35);
            transition: transform .2s, box-shadow .2s, background .2s;
            width: 100%;
        }

        .start-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37, 99, 235, .4);
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
        }

        .start-btn:active {
            transform: translateY(0);
        }

        .start-btn .btn-arrow {
            font-size: 18px;
            transition: transform .2s;
        }

        .start-btn:hover .btn-arrow {
            transform: translateX(4px);
        }

        .footer {
            text-align: center;
            padding: 14px;
            color: #64748b;
            font-size: 13px;
            flex-shrink: 0;
        }

        @media (max-width: 640px) {
            .flow-track {
                padding: 16px 20px;
            }

            .flow-step {
                min-width: 80px;
            }

            .step-icon-wrap {
                width: 52px;
                height: 52px;
                font-size: 22px;
            }

            .arrow-line {
                width: 24px;
            }

            .main-content {
                padding: 10px 20px 16px;
                gap: 20px;
            }

            .id-card {
                padding: 22px 20px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        {{-- <div class="logo">
            <div class="logo-main">HEXA<span class="logo-accent">S</span></div>
            <div class="logo-sub">ZINDABAZAR</div>
        </div> --}}
        <div class="logo">
            <img src="https://hexaspartial.radhunighor.com/images/new%20logo.png" alt="Hexa's Zindabazar"
                style="height: 60px; width: auto; display: block; object-fit: contain;">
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

    <!-- Main -->
    <div class="main-content">

        <!-- Day Badge -->
        <div class="day-badge">📅 {{ $day_wise_assign_module->day_name ?? '' }}</div>

        <!-- Flow Track -->
        <div class="flow-track">

            @php
                $listeningDone = 1;
                $readingDone = 1;
                $writingDone = 1;
                $speakingDone = 1;
            @endphp

            {{-- LISTENING --}}
            @if ($day_wise_assign_module->listening_name)
                <div class="flow-step step-listening {{ $listeningDone ? 'completed' : '' }}">
                    <div class="step-icon-wrap">
                        🎧
                        @if ($listeningDone)
                            <div class="tick-badge">✓</div>
                        @endif
                    </div>
                    <div class="step-label">{{ trim(last(explode(':', $day_wise_assign_module->listening_name))) }}
                    </div>
                    @if ($listeningDone)
                        <div class="complete-label">✅ Complete</div>
                    @else
                        <div class="step-order">⏳ Pending</div>
                    @endif
                </div>
            @endif

            @if ($day_wise_assign_module->listening_name && $day_wise_assign_module->reading_name)
                <div class="flow-arrow {{ $listeningDone ? 'done' : '' }}">
                    <div class="arrow-line"></div>
                </div>
            @endif

            {{-- READING --}}
            @if ($day_wise_assign_module->reading_name)
                <div class="flow-step step-reading {{ $readingDone ? 'completed' : '' }}">
                    <div class="step-icon-wrap">
                        📖
                        @if ($readingDone)
                            <div class="tick-badge">✓</div>
                        @endif
                    </div>
                    <div class="step-label">{{ trim(last(explode(':', $day_wise_assign_module->reading_name))) }}</div>
                    @if ($readingDone)
                        <div class="complete-label">✅ Complete</div>
                    @else
                        <div class="step-order">⏳ Pending</div>
                    @endif
                </div>
            @endif

            @if ($day_wise_assign_module->reading_name && $day_wise_assign_module->writing_name)
                <div class="flow-arrow {{ $readingDone ? 'done' : '' }}">
                    <div class="arrow-line"></div>
                </div>
            @endif

            {{-- WRITING --}}
            @if ($day_wise_assign_module->writing_name)
                <div class="flow-step step-writing {{ $writingDone ? 'completed' : '' }}">
                    <div class="step-icon-wrap">
                        ✍️
                        @if ($writingDone)
                            <div class="tick-badge">✓</div>
                        @endif
                    </div>
                    <div class="step-label">{{ trim(last(explode(':', $day_wise_assign_module->writing_name))) }}</div>
                    @if ($writingDone)
                        <div class="complete-label">✅ Complete</div>
                    @else
                        <div class="step-order">⏳ Pending</div>
                    @endif
                </div>
            @endif
            @if ($day_wise_assign_module->writing_name && $day_wise_assign_module->speaking_name)
                <div class="flow-arrow {{ $speakingDone ? 'done' : '' }}">
                    <div class="arrow-line"></div>
                </div>
            @endif
            {{-- SPEAKING --}}
            @if ($day_wise_assign_module->speaking_name)
                <div class="flow-step step-writing {{ $speakingDone ? 'completed' : '' }}">
                    <div class="step-icon-wrap">
                        🎤
                        @if ($speakingDone)
                            <div class="tick-badge">✓</div>
                        @endif
                    </div>
                    <div class="step-label">{{ trim(last(explode(':', $day_wise_assign_module->speaking_name))) }}
                    </div>
                    @if ($speakingDone)
                        <div class="complete-label">✅ Complete</div>
                    @else
                        <div class="step-order">⏳ Pending</div>
                    @endif
                </div>
            @endif

        </div>

        <!-- Start Button Card -->
        {{-- <div class="id-card">
            <a href="{{ route('day_wise_result.student_get_result', [
                'day_id' => $day_id,
                'student_id' => $student_id,
            ]) }}"
                target="_blank" class="start-btn" style="text-decoration: none;">
                View Result
                <span class="btn-arrow">→</span>
            </a>
        </div> --}}
        <div class="id-card">
            <a href="{{ route('day_wise_result.student_result_list') }}" target="_blank" class="start-btn"
                style="text-decoration: none;">
                View Result
                <span class="btn-arrow">→</span>
            </a>
        </div>

    </div>

    <div class="footer">Copyright &copy; All rights reserved.</div>

    <script>
        const userAvatar = document.getElementById('userAvatar');
        const dropdown = document.getElementById('dropdown');

        userAvatar.addEventListener('click', e => {
            e.stopPropagation();
            dropdown.classList.toggle('active');
        });
        document.addEventListener('click', e => {
            if (!dropdown.contains(e.target) && e.target !== userAvatar)
                dropdown.classList.remove('active');
        });
        dropdown.addEventListener('click', e => e.stopPropagation());
    </script>

</body>

</html>
