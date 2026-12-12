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

        /* ── HEADER ── */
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

        /* ── MAIN ── */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px 40px;
            gap: 20px;
        }

        /* ── CENTER TITLE ── */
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

        /* ── FLASH MESSAGE ── */
        .flash-msg {
            max-width: 700px;
            width: 100%;
            background: #fff7ed;
            border: 1px solid #fdba74;
            border-left: 4px solid #f97316;
            color: #9a3412;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 14px;
            text-align: center;
            font-weight: 500;
        }

        /* ── DAYS SECTION ── */
        .days-section {
            width: 100%;
            max-width: 700px;
        }

        .days-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .days-header-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #5a7a78;
            white-space: nowrap;
        }

        .days-header-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, rgba(44, 62, 158, .25), transparent);
        }

        /* ── DAY CARDS GRID ── */
        .days-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(96px, 1fr));
            gap: 16px;
            margin-top: 18px;
        }

        .day-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 104px;
            padding: 6px;
            text-align: center;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all .3s ease;
            border: 1px solid #e4e4e4;
            background: #fff;
            overflow: hidden;
        }

        .day-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #e2e8f0;
        }

        .day-number {
            font-size: 22px;
            color: #333;
            line-height: 1.1;
        }

        .day-text {
            font-size: 12px;
            color: #777;
        }

        .day-meta {
            font-size: 9.5px;
            line-height: 1.3;
            margin-top: 6px;
            color: #64748b;
            letter-spacing: .2px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 20px;
            background: #f1f5f9;
        }

        /* Active (unlocked, running) */
        .day-card.active {
            border-color: #3b82f6;
            background: #eff6ff;
            cursor: pointer;
        }

        .day-card.active::before {
            background: #3b82f6;
        }

        .day-card.active .day-number {
            color: #2563eb;
        }

        .day-card.active .day-meta {
            color: #1d4ed8;
            background: #dbeafe;
            font-variant-numeric: tabular-nums;
        }

        .day-card.active:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, .18);
        }

        .day-card.active::after {
            content: "●";
            position: absolute;
            top: 5px;
            right: 9px;
            font-size: 9px;
            color: #22c55e;
        }

        /* Completed */
        .day-card.completed {
            background: #22c55e;
            border-color: #22c55e;
            cursor: default;
        }

        .day-card.completed::before {
            background: #16a34a;
        }

        .day-card.completed .day-number {
            color: #fff;
        }

        .day-card.completed .day-text {
            color: rgba(255, 255, 255, .85);
        }

        .day-card.completed .day-meta {
            color: #fff;
            background: rgba(255, 255, 255, .22);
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
            font-weight: 700;
        }

        /* Locked — assign নেই / সময় হয়নি */
        .day-card.locked {
            background: #f8fafc;
            border-color: #e9eef4;
            cursor: not-allowed;
        }

        .day-card.locked .day-number {
            color: #b4bece;
        }

        .day-card.locked .day-text {
            color: #c3cbd8;
        }

        .day-card.locked::after {
            content: "🔒";
            position: absolute;
            top: 6px;
            right: 8px;
            font-size: 11px;
            opacity: .6;
        }

        /* Time over */
        .day-card.expired {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .day-card.expired::before {
            background: #f87171;
        }

        .day-card.expired .day-meta {
            color: #b91c1c;
            background: #fee2e2;
        }

        .day-card.expired::after {
            content: "⏱";
            opacity: 1;
        }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            padding: 16px;
            color: #64748b;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* ── MODAL OVERLAY ── */
        #dayModal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        #dayModal.open {
            display: flex;
        }

        .modal-box {
            background: #fff;
            border-radius: 16px;
            max-width: 460px;
            width: 100%;
            overflow: hidden;
            overflow-y: auto;
            max-height: 92vh;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            animation: modalIn .25s ease;
        }

        @keyframes modalIn {
            from {
                transform: scale(.93);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-header {
            background: #2563eb;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-header-icon {
            font-size: 28px;
        }

        .modal-header-title {
            color: #fff;
            font-weight: 600;
            font-size: 17px;
            letter-spacing: .5px;
        }

        .modal-header-sub {
            color: rgba(255, 255, 255, .7);
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .modal-body {
            padding: 22px 24px 8px;
        }

        .modal-deadline {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }

        .modal-deadline-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 5px;
        }

        .modal-deadline-label {
            font-size: 12px;
            color: #1e40af;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .modal-deadline-value {
            font-size: 14px;
            color: #1d4ed8;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .modal-timer {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #4338ca;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .modal-warning {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }

        .modal-warning-text {
            color: #92400e;
            font-size: 13.5px;
            line-height: 1.7;
        }

        .modal-warning-title {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
            color: #78350f;
            font-size: 14px;
        }

        .modal-modules-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 10px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .modal-modules-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 20px;
        }

        .modal-module-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-module-item span:first-child {
            font-size: 18px;
        }

        .modal-module-item span:last-child {
            font-size: 14px;
            font-weight: 500;
            color: #1e293b;
        }

        .modal-footer {
            padding: 0 24px 22px;
            display: flex;
            gap: 10px;
        }

        .modal-btn-cancel {
            flex: 1;
            padding: 11px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #f1f5f9;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            transition: background .2s;
        }

        .modal-btn-cancel:hover {
            background: #e2e8f0;
        }

        .modal-btn-start {
            flex: 2;
            padding: 11px;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: .3px;
            font-family: 'Outfit', sans-serif;
            border: none;
            transition: all .2s;
        }

        .modal-btn-start:hover {
            background: #1d4ed8;
            color: #fff;
            box-shadow: 0 6px 16px rgba(37, 99, 235, .3);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .header {
                padding: 16px 20px;
            }

            .avatar-name {
                display: none;
            }

            #userAvatar {
                padding: 5px;
            }

            .center-title h1 {
                font-size: 36px;
            }

            .main-content {
                padding: 20px;
            }

            .days-grid {
                grid-template-columns: repeat(auto-fill, minmax(78px, 1fr));
                gap: 10px;
            }

            .day-card {
                height: 92px;
            }

            .day-number {
                font-size: 18px;
            }

            .day-meta {
                font-size: 8.5px;
                padding: 2px 6px;
            }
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

    <!-- Main Content -->
    <div class="main-content">

        <!-- Title -->
        <div class="center-title">
            <h1>HICU HOMEWORK</h1>
            <p>Daily Practice Portal</p>
        </div>

        @if (session('error'))
            <div class="flash-msg">{{ session('error') }}</div>
        @endif

        <!-- Days Grid -->
        <div class="days-section">
            <div class="days-header">
                <span class="days-header-label">Select Your Day</span>
                <div class="days-header-line"></div>
            </div>

            <div class="days-grid">
                @foreach ($day as $item)
                    @php
                        $assign      = $assignments[$item->id] ?? null;
                        $status      = $assign ? $assign->time_status : 'none';
                        $isCompleted = in_array($item->id, $completedDayIds);
                        $dayNum      = str_pad(filter_var($item->day, FILTER_SANITIZE_NUMBER_INT), 2, '0', STR_PAD_LEFT);
                        $dayUrl      = route('day_wise_module.show_day_wise_module', ['id' => $item->id]);
                    @endphp

                    @if ($isCompleted)
                        <div class="day-card completed" title="Completed">
                            <span class="day-number">{{ $dayNum }}</span>
                            <span class="day-text">Day</span>
                            <span class="day-meta">Completed</span>
                        </div>

                    @elseif ($status === 'running')
                        <div class="day-card active"
                            onclick="openDayModal('{{ $dayNum }}', '{{ $dayUrl }}', '{{ $assign->end_time->format('d M Y, h:i A') }}', '{{ $assign->end_time->toIso8601String() }}')">
                            <span class="day-number">{{ $dayNum }}</span>
                            <span class="day-text">Day</span>
                            <span class="day-meta day-countdown"
                                data-end="{{ $assign->end_time->toIso8601String() }}">--</span>
                        </div>

                    @elseif ($status === 'upcoming')
                        <div class="day-card locked"
                            title="শুরু হবে {{ $assign->start_time->format('d M Y, h:i A') }}">
                            <span class="day-number">{{ $dayNum }}</span>
                            <span class="day-text">Day</span>
                            <span class="day-meta">{{ $assign->start_time->format('d M, h:i A') }}</span>
                        </div>

                    @elseif ($status === 'expired')
                        <div class="day-card locked expired"
                            title="সময় শেষ {{ $assign->end_time->format('d M Y, h:i A') }}">
                            <span class="day-number">{{ $dayNum }}</span>
                            <span class="day-text">Day</span>
                            <span class="day-meta">Time Over</span>
                        </div>

                    @else
                        <div class="day-card locked" title="এখনো available না">
                            <span class="day-number">{{ $dayNum }}</span>
                            <span class="day-text">Day</span>
                            <span class="day-meta">Locked</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="footer">
        Copyright &copy; All rights reserved.
    </div>


    <!-- ── DAY START MODAL ── -->
    <div id="dayModal">
        <div class="modal-box">

            <!-- Modal Header -->
            <div class="modal-header">
                <div class="modal-header-icon">📋</div>
                <div>
                    <div class="modal-header-title">
                        Day <span id="modalDayNum">--</span> &mdash; Homework
                    </div>
                    <div class="modal-header-sub">HICU Practice Portal</div>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">

                <!-- Deadline -->
                <div class="modal-deadline">
                    <div class="modal-deadline-top">
                        <span class="modal-deadline-label">Submit Before</span>
                        <span class="modal-deadline-value" id="modalDeadline">--</span>
                    </div>
                    <div class="modal-timer">
                        <span>⏳</span>
                        <span id="modalTimer">--</span>
                    </div>
                </div>

                <!-- Warning Box -->
                {{-- <div class="modal-warning">
                    <div class="modal-warning-text">
                        <span class="modal-warning-title">⚠ Important Notice</span>
                        You must complete <strong>all four modules</strong> in a single session.
                        If you exit after finishing only some modules, your progress will
                        <strong>not</strong> be saved and you will need to start over from the beginning.
                    </div>
                </div> --}}

                <!-- Required Modules -->
                <div class="modal-modules-label">Required Modules</div>
                <div class="modal-modules-grid">
                    <div class="modal-module-item">
                        <span>🎧</span><span>Listening</span>
                    </div>
                    <div class="modal-module-item">
                        <span>📖</span><span>Reading</span>
                    </div>
                    <div class="modal-module-item">
                        <span>📝</span><span>Writing</span>
                    </div>
                    <div class="modal-module-item">
                        <span>🎤</span><span>Speaking</span>
                    </div>
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="modal-footer">
                <button class="modal-btn-cancel" onclick="closeDayModal()">Cancel</button>
                <a id="modalStartBtn" href="#" class="modal-btn-start">
                    Start Homework &rarr;
                </a>
            </div>

        </div>
    </div>


    <script>
        /* ── Avatar Dropdown ── */
        const userAvatar = document.getElementById('userAvatar');
        const dropdown = document.getElementById('dropdown');

        userAvatar.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('active');
        });

        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && !userAvatar.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });

        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        /* ── Day Modal ── */
        var modalEndTime = null;

        function openDayModal(dayNum, url, deadline, endIso) {
            document.getElementById('modalDayNum').textContent = dayNum;
            document.getElementById('modalStartBtn').href = url;
            document.getElementById('modalDeadline').textContent = deadline || '--';
            modalEndTime = endIso || null;
            updateModalTimer();
            document.getElementById('dayModal').classList.add('open');
        }

        function closeDayModal() {
            document.getElementById('dayModal').classList.remove('open');
            modalEndTime = null;
        }

        // Close modal when clicking backdrop
        document.getElementById('dayModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDayModal();
            }
        });

        // Esc দিয়ে বন্ধ
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeDayModal();
        });

        /* ── Format helper ── */
        function formatLeft(diff) {
            var d = Math.floor(diff / 86400);
            var h = Math.floor((diff % 86400) / 3600);
            var m = Math.floor((diff % 3600) / 60);
            var s = diff % 60;

            if (d > 0) return d + 'd ' + h + 'h';
            return h + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        }

        function updateModalTimer() {
            var el = document.getElementById('modalTimer');
            if (!modalEndTime) {
                el.textContent = '--';
                return;
            }
            var diff = Math.floor((new Date(modalEndTime) - new Date()) / 1000);
            el.textContent = diff <= 0 ? 'Time Over' : formatLeft(diff) + ' left to finish';
        }

        /* ── Day Countdown — সময় শেষ হলে card নিজে থেকেই lock হবে ── */
        function tickDayCountdown() {
            document.querySelectorAll('.day-countdown').forEach(function(el) {
                var end = el.dataset.end;
                if (!end) return;

                var diff = Math.floor((new Date(end) - new Date()) / 1000);

                if (diff <= 0) {
                    el.textContent = 'Time Over';
                    el.classList.remove('day-countdown');

                    var card = el.closest('.day-card');
                    card.classList.remove('active');
                    card.classList.add('locked', 'expired');
                    card.removeAttribute('onclick');
                    card.onclick = null;

                    closeDayModal();
                    return;
                }

                el.textContent = formatLeft(diff);
            });

            updateModalTimer();
        }

        setInterval(tickDayCountdown, 1000);
        tickDayCountdown();
    </script>

</body>

</html>