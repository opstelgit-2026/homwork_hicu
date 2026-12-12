@php
    /*
    | সব module-এর তথ্য এক জায়গায়
    */
    $modules = [
        'listening' => ['icon' => '🎧', 'title' => 'Listening', 'name_col' => 'listening_name', 'class' => 'step-listening', 'route' => 'ListeningTest.listening_test'],
        'reading'   => ['icon' => '📖', 'title' => 'Reading',   'name_col' => 'reading_name',   'class' => 'step-reading',   'route' => 'ReadingTest.reading_test'],
        'writing'   => ['icon' => '✍️', 'title' => 'Writing',   'name_col' => 'writing_name',   'class' => 'step-writing',   'route' => 'WritingTest.writing_test'],
        'speaking'  => ['icon' => '🎤', 'title' => 'Speaking',  'name_col' => 'speaking_name',  'class' => 'step-speaking',  'route' => 'SpeakingTest.speaking_test'],
    ];

    // এই day-তে যেগুলো assign আছে শুধু সেগুলো
    $steps = [];

    foreach ($modules as $key => $m) {
        $rawName = $day_wise_assign_module->{$m['name_col']} ?? null;

        if (!$rawName) {
            continue;
        }

        $steps[] = [
            'key'   => $key,
            'icon'  => $m['icon'],
            'title' => $m['title'],
            'class' => $m['class'],
            'label' => trim(last(explode(':', $rawName))),
            'done'  => (bool) ($progress[$key] ?? false),
            'url'   => Route::has($m['route'])
                ? route($m['route'], [
                    'day_id'     => $day_wise_assign_module->day_id,
                    'student_id' => $student_id,
                ])
                : null,
        ];
    }

    $total     = count($steps);
    $doneCount = collect($steps)->where('done', true)->count();
    $allDone   = $total > 0 && $doneCount === $total;
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $day_wise_assign_module->day_name ?? 'Day' }} — Modules</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #b8e6e1 0%, #a8ddd8 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        /* ── AVATAR & DROPDOWN ── */
        .user-menu { position: relative; }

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

        .dropdown.active { opacity: 1; visibility: visible; transform: translateY(0); }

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

        .dropdown-item:first-child { border-radius: 12px 12px 0 0; }
        .dropdown-item:last-child { border-bottom: none; border-radius: 0 0 12px 12px; }
        .dropdown-item:hover { background: #f7fafc; color: #2563eb; }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 10px 40px 20px;
            gap: 22px;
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

        .hint { font-size: 13px; color: #475569; text-align: center; max-width: 480px; }

        .flow-track {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, .55);
            border: 1.5px solid rgba(255, 255, 255, .9);
            border-radius: 20px;
            padding: 20px 28px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 24px rgba(0, 0, 0, .07);
            max-width: 100%;
            overflow-x: auto;
        }

        /* ── প্রতিটা step clickable ── */
        .flow-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            min-width: 112px;
            position: relative;
            text-decoration: none;
            cursor: pointer;
            padding: 6px 4px;
            border-radius: 14px;
            transition: background .2s, transform .2s;
        }

        .flow-step:hover { background: rgba(255, 255, 255, .75); transform: translateY(-3px); }
        .flow-step.locked, .flow-step.completed { cursor: default; }
        .flow-step.locked:hover, .flow-step.completed:hover { background: none; transform: none; }
        .flow-step.locked { opacity: .6; }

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

        .flow-step:hover .step-icon-wrap { transform: scale(1.08); }
        .flow-step.locked:hover .step-icon-wrap,
        .flow-step.completed:hover .step-icon-wrap { transform: none; }

        .step-listening .step-icon-wrap { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }
        .step-reading .step-icon-wrap   { background: linear-gradient(135deg, #fef9c3, #fde68a); }
        .step-writing .step-icon-wrap   { background: linear-gradient(135deg, #dcfce7, #bbf7d0); }
        .step-speaking .step-icon-wrap  { background: linear-gradient(135deg, #ede9fe, #ddd6fe); }

        .flow-step.completed .step-icon-wrap {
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
            from { transform: scale(0); }
            to { transform: scale(1); }
        }

        .step-label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #4a5568;
            text-align: center;
        }

        .step-action { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
        .step-action.start { color: #2563eb; }
        .step-action.done  { color: #16a34a; }
        .step-action.na    { color: #94a3b8; }

        .flow-arrow { display: flex; align-items: center; padding: 0 10px; margin-top: -20px; }

        .arrow-line {
            width: 32px;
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

        .flow-arrow.done .arrow-line { background: linear-gradient(to right, #16a34a, #4ade80); }
        .flow-arrow.done .arrow-line::after { border-left-color: #16a34a; }

        /* ── Progress card ── */
        .id-card {
            background: rgba(255, 255, 255, .7);
            border: 1.5px solid rgba(255, 255, 255, .9);
            border-radius: 20px;
            padding: 22px 30px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 24px rgba(0, 0, 0, .07);
            width: 100%;
            max-width: 460px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .progress-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        .progress-head .count { color: #16a34a; font-size: 15px; }

        .progress-bar-wrap {
            height: 8px;
            background: rgba(255, 255, 255, .85);
            border-radius: 99px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, #16a34a, #4ade80);
            transition: width .4s ease;
        }

        .start-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 0;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: .5px;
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

        .start-btn.ghost {
            background: transparent;
            color: #2563eb;
            border: 1.5px solid #93c5fd;
            box-shadow: none;
        }

        .start-btn.ghost:hover { background: rgba(37, 99, 235, .08); color: #1d4ed8; }
        .start-btn .btn-arrow { font-size: 17px; transition: transform .2s; }
        .start-btn:hover .btn-arrow { transform: translateX(4px); }

        .done-note { text-align: center; font-size: 14px; color: #16a34a; font-weight: 600; }

        .footer { text-align: center; padding: 14px; color: #64748b; font-size: 13px; flex-shrink: 0; }

        @media (max-width: 640px) {
            .header { padding: 16px 20px; }
            .flow-track { padding: 16px 14px; }
            .flow-step { min-width: 86px; }
            .step-icon-wrap { width: 52px; height: 52px; font-size: 22px; }
            .arrow-line { width: 18px; }
            .main-content { padding: 10px 16px 16px; gap: 18px; }
            .id-card { padding: 20px 18px; }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <div class="logo">
            <img src="https://speakingscore.hexasedu.com/Hexas-logo.png" alt="Hexa's Zindabazar"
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

        <div class="day-badge">📅 {{ $day_wise_assign_module->day_name ?? '' }}</div>

        <p class="hint">Tap any module to start — you can do them in any order.</p>

        {{-- Flow Track --}}
        <div class="flow-track">
            @foreach ($steps as $i => $step)
                @if ($i > 0)
                    <div class="flow-arrow {{ $steps[$i - 1]['done'] ? 'done' : '' }}">
                        <div class="arrow-line"></div>
                    </div>
                @endif

                @if ($step['url'] && !$step['done'])
                    <a href="{{ $step['url'] }}" class="flow-step {{ $step['class'] }}"
                       title="Start {{ $step['title'] }}">
                        <div class="step-icon-wrap">{{ $step['icon'] }}</div>
                        <div class="step-label">{{ $step['label'] }}</div>
                        <div class="step-action start">▶ Start →</div>
                    </a>
                @else
                    <div class="flow-step {{ $step['class'] }} {{ $step['done'] ? 'completed' : 'locked' }}"
                         title="{{ $step['done'] ? $step['title'] . ' — already submitted' : 'Unavailable' }}">
                        <div class="step-icon-wrap">
                            {{ $step['icon'] }}
                            @if ($step['done'])
                                <div class="tick-badge">✓</div>
                            @endif
                        </div>
                        <div class="step-label">{{ $step['label'] }}</div>
                        <div class="step-action {{ $step['done'] ? 'done' : 'na' }}">
                            {{ $step['done'] ? '✅ Submitted' : 'Unavailable' }}
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Progress --}}
        <div class="id-card">
            <div class="progress-head">
                <span>Progress</span>
                <span class="count">{{ $doneCount }} / {{ $total }} submitted</span>
            </div>

            <div class="progress-bar-wrap">
                <div class="progress-bar" style="width: {{ $total ? round(($doneCount / $total) * 100) : 0 }}%"></div>
            </div>

            @if ($allDone)
                <div class="done-note">🎉 All modules completed for this day!</div>

                <a href="{{ route('day_wise_result.student_result_list') }}" target="_blank" class="start-btn">
                    View Result
                    <span class="btn-arrow">→</span>
                </a>
            @elseif ($doneCount > 0)
                <a href="{{ route('day_wise_result.student_result_list') }}" target="_blank" class="start-btn ghost">
                    View Submitted Results
                </a>
            @endif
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