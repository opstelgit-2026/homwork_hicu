@extends('master.master')
@section('title')
    {{ __('Day Wise Module Assign') }}
@endsection
@section('content')
    @php
        $totalCount = $day_wise_assign_module->count();
        $runningCount = $day_wise_assign_module->filter(fn($i) => $i->time_status === 'running')->count();
        $upcomingCount = $day_wise_assign_module->filter(fn($i) => $i->time_status === 'upcoming')->count();
        $expiredCount = $day_wise_assign_module->filter(fn($i) => $i->time_status === 'expired')->count();
    @endphp

    <style>
        .dwa-wrap {
            --dwa-primary: #2c3e9e;
            --dwa-primary-soft: #eef1fb;
            --dwa-green: #12a150;
            --dwa-green-soft: #e6f6ed;
            --dwa-amber: #b7791f;
            --dwa-amber-soft: #fdf3e0;
            --dwa-red: #e63946;
            --dwa-red-soft: #fdeced;
            --dwa-gray: #6b7280;
            --dwa-gray-soft: #f1f3f7;
            --dwa-border: #e8ebf2;
            --dwa-text: #1f2430;
        }

        /* ---------- Stat cards ---------- */
        .dwa-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
        @media (max-width: 991px) { .dwa-stats { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .dwa-stats { grid-template-columns: 1fr; } }

        .dwa-stat {
            background: #fff; border: 1px solid var(--dwa-border); border-radius: 14px;
            padding: 16px 18px; display: flex; align-items: center; gap: 14px;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .dwa-stat:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(31, 36, 48, .07); }
        .dwa-stat-ico { width: 42px; height: 42px; border-radius: 12px; flex: 0 0 42px; display: flex; align-items: center; justify-content: center; }
        .dwa-stat-num { font-size: 22px; font-weight: 700; line-height: 1.1; color: var(--dwa-text); }
        .dwa-stat-lbl { font-size: 12px; color: var(--dwa-gray); letter-spacing: .3px; }

        /* ---------- Card / Toolbar ---------- */
        .dwa-card { background: #fff; border: 1px solid var(--dwa-border); border-radius: 16px; overflow: hidden; }
        .dwa-toolbar { padding: 16px 18px; border-bottom: 1px solid var(--dwa-border); display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .dwa-toolbar .dwa-title { font-size: 15px; font-weight: 600; color: var(--dwa-text); margin: 0; }
        .dwa-toolbar .dwa-sub { font-size: 12px; color: var(--dwa-gray); margin: 2px 0 0; }
        .dwa-spacer { flex: 1 1 auto; }

        .dwa-search { position: relative; }
        .dwa-search svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--dwa-gray); }
        .dwa-search input {
            height: 40px; width: 230px; padding: 0 14px 0 36px; font-size: 13px;
            border: 1px solid var(--dwa-border); border-radius: 10px; background: #fbfcfe; outline: none;
        }
        .dwa-search input:focus { border-color: var(--dwa-primary); background: #fff; }

        .dwa-select {
            height: 40px; padding: 0 34px 0 12px; font-size: 13px; border: 1px solid var(--dwa-border);
            border-radius: 10px; background: #fbfcfe url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 10px center;
            appearance: none; outline: none; color: var(--dwa-text); min-width: 160px;
        }
        .dwa-select:focus { border-color: var(--dwa-primary); background-color: #fff; }

        .dwa-btn {
            height: 40px; padding: 0 16px; border-radius: 10px; border: 1px solid transparent;
            font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 7px;
            cursor: pointer; text-decoration: none; transition: all .15s ease;
        }
        .dwa-btn-primary { background: var(--dwa-primary); color: #fff; }
        .dwa-btn-primary:hover { background: #23327f; color: #fff; }
        .dwa-btn-ghost { background: #fff; border-color: var(--dwa-border); color: var(--dwa-gray); }
        .dwa-btn-ghost:hover { border-color: var(--dwa-primary); color: var(--dwa-primary); }

        /* ---------- Table ---------- */
        .dwa-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .dwa-table thead th {
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .6px;
            color: var(--dwa-gray); background: #fafbfd; padding: 12px 16px;
            border-bottom: 1px solid var(--dwa-border); white-space: nowrap;
        }
        .dwa-table tbody td { padding: 14px 16px; border-bottom: 1px solid #f2f4f8; vertical-align: middle; font-size: 13px; color: var(--dwa-text); }
        .dwa-table tbody tr:hover td { background: #fafbff; }
        .dwa-table tbody tr:last-child td { border-bottom: none; }

        .dwa-batch { display: flex; align-items: center; gap: 10px; }
        .dwa-avatar {
            width: 36px; height: 36px; border-radius: 10px; flex: 0 0 36px;
            background: var(--dwa-primary-soft); color: var(--dwa-primary);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; text-transform: uppercase;
        }
        .dwa-batch-name { font-weight: 600; line-height: 1.2; }
        .dwa-batch-day { font-size: 11.5px; color: var(--dwa-gray); margin-top: 2px; }

        .dwa-mods { display: flex; flex-direction: column; gap: 4px; min-width: 190px; }
        .dwa-mod { display: flex; align-items: center; gap: 7px; font-size: 12px; }
        .dwa-mod-tag { width: 20px; height: 20px; border-radius: 6px; flex: 0 0 20px; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .dwa-t-l { background: #eaf2ff; color: #1d4ed8; }
        .dwa-t-r { background: #e9f7f0; color: #0f7a45; }
        .dwa-t-w { background: #fff2e6; color: #b45309; }
        .dwa-t-s { background: #f6ecfd; color: #7c3aed; }
        .dwa-mod-name { color: #444b5a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 155px; }
        .dwa-mod-name.empty { color: #b6bcc9; font-style: italic; }

        .dwa-time { min-width: 200px; }
        .dwa-time-row { display: flex; align-items: center; gap: 7px; font-size: 12.5px; margin-bottom: 3px; }
        .dwa-time-row b { font-weight: 600; color: var(--dwa-text); }
        .dwa-time-lbl { font-size: 10px; text-transform: uppercase; letter-spacing: .5px; color: var(--dwa-gray); width: 32px; flex: 0 0 32px; }
        .dwa-duration { font-size: 11px; color: var(--dwa-gray); margin-top: 5px; display: inline-flex; align-items: center; gap: 5px; background: var(--dwa-gray-soft); padding: 2px 8px; border-radius: 20px; }

        .dwa-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 20px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
        .dwa-dot { width: 7px; height: 7px; border-radius: 50%; }
        .dwa-p-run { background: var(--dwa-green-soft); color: var(--dwa-green); }
        .dwa-p-run .dwa-dot { background: var(--dwa-green); animation: dwaPulse 1.6s infinite; }
        .dwa-p-up { background: var(--dwa-amber-soft); color: var(--dwa-amber); }
        .dwa-p-up .dwa-dot { background: var(--dwa-amber); }
        .dwa-p-exp { background: var(--dwa-red-soft); color: var(--dwa-red); }
        .dwa-p-exp .dwa-dot { background: var(--dwa-red); }
        .dwa-p-off { background: var(--dwa-gray-soft); color: var(--dwa-gray); }
        .dwa-p-off .dwa-dot { background: var(--dwa-gray); }

        @keyframes dwaPulse {
            0% { box-shadow: 0 0 0 0 rgba(18, 161, 80, .45); }
            70% { box-shadow: 0 0 0 6px rgba(18, 161, 80, 0); }
            100% { box-shadow: 0 0 0 0 rgba(18, 161, 80, 0); }
        }

        .dwa-countdown { display: block; margin-top: 6px; font-size: 11px; color: var(--dwa-gray); font-variant-numeric: tabular-nums; letter-spacing: .2px; }

        .dwa-actions { display: flex; gap: 6px; }
        .dwa-ico-btn {
            width: 32px; height: 32px; border-radius: 9px; border: 1px solid var(--dwa-border);
            background: #fff; color: var(--dwa-gray); display: inline-flex; align-items: center;
            justify-content: center; cursor: pointer; transition: all .15s ease; text-decoration: none;
        }
        .dwa-ico-btn:hover { transform: translateY(-1px); }
        .dwa-ico-edit:hover { border-color: var(--dwa-primary); color: var(--dwa-primary); background: var(--dwa-primary-soft); }
        .dwa-ico-time:hover { border-color: var(--dwa-amber); color: var(--dwa-amber); background: var(--dwa-amber-soft); }
        .dwa-ico-power:hover { border-color: var(--dwa-green); color: var(--dwa-green); background: var(--dwa-green-soft); }
        .dwa-ico-power.is-on { color: var(--dwa-green); border-color: #cdeeda; background: var(--dwa-green-soft); }
        .dwa-ico-del:hover { border-color: var(--dwa-red); color: var(--dwa-red); background: var(--dwa-red-soft); }

        .dwa-empty { text-align: center; padding: 56px 20px; color: var(--dwa-gray); }
        .dwa-empty svg { color: #c7ccd8; margin-bottom: 12px; }
        .dwa-empty h6 { color: var(--dwa-text); font-weight: 600; margin-bottom: 4px; }
        .dwa-empty p { font-size: 13px; margin: 0; }

        /* ---------- Modal shell ---------- */
        .dwa-modal .modal-dialog { display: flex; align-items: center; min-height: calc(100% - 3.5rem); }
        .dwa-modal .modal-content {
            border: none; border-radius: 18px; overflow: hidden; width: 100%;
            max-height: 88vh; display: flex; flex-direction: column;
            box-shadow: 0 24px 60px rgba(20, 25, 50, .22);
        }
        .dwa-modal .modal-content > form {
            display: flex; flex-direction: column; min-height: 0; flex: 1 1 auto;
        }
        .dwa-modal .modal-header {
            background: linear-gradient(135deg, var(--dwa-primary), #1b2a73);
            color: #fff; border: none; padding: 20px 24px; flex: 0 0 auto;
            display: flex; align-items: center; gap: 14px;
        }
        .dwa-modal-ico {
            width: 40px; height: 40px; border-radius: 12px; flex: 0 0 40px;
            background: rgba(255, 255, 255, .16); display: flex; align-items: center; justify-content: center;
        }
        .dwa-modal-heading { flex: 1; }
        .dwa-modal .modal-header .modal-title { font-size: 16px; font-weight: 700; line-height: 1.2; }
        .dwa-modal-sub { font-size: 12px; color: rgba(255, 255, 255, .75); margin-top: 2px; }
        .dwa-modal .modal-header .btn-close { filter: invert(1) grayscale(1) brightness(2); opacity: .75; flex: 0 0 auto; }
        .dwa-modal .modal-header .btn-close:hover { opacity: 1; }
        .dwa-modal .modal-body { padding: 24px; flex: 1 1 auto; overflow-y: auto; min-height: 0; background: #fbfcfe; }
        .dwa-modal .modal-footer {
            border-top: 1px solid var(--dwa-border); padding: 14px 22px; flex: 0 0 auto;
            background: #fff; display: flex; align-items: center; gap: 10px;
        }

        .dwa-sec-title { font-size: 11px; text-transform: uppercase; letter-spacing: .7px; color: var(--dwa-gray); font-weight: 600; margin: 4px 0 12px; display: flex; align-items: center; gap: 8px; }
        .dwa-sec-title::after { content: ""; flex: 1; height: 1px; background: var(--dwa-border); }
        .dwa-field label { font-size: 12px; font-weight: 600; color: #4a5262; margin-bottom: 6px; display: block; }
        .dwa-field .form-control, .dwa-field .form-select {
            height: 42px; border-radius: 10px; border: 1px solid var(--dwa-border);
            font-size: 13px; background-color: #fff;
        }
        .dwa-field .form-control:focus, .dwa-field .form-select:focus {
            border-color: var(--dwa-primary); box-shadow: 0 0 0 3px rgba(44, 62, 158, .1); background-color: #fff;
        }
        .dwa-quick { display: flex; flex-wrap: wrap; gap: 8px; }
        .dwa-quick button {
            border: 1px solid var(--dwa-border); background: #fff; border-radius: 20px;
            padding: 8px 16px; font-size: 12.5px; font-weight: 600; color: #4a5262; cursor: pointer; transition: all .15s ease;
        }
        .dwa-quick button:hover { background: var(--dwa-primary); border-color: var(--dwa-primary); color: #fff; transform: translateY(-1px); }

        .dwa-alert { border: none; border-radius: 12px; padding: 14px 18px; font-size: 13px; display: flex; align-items: flex-start; gap: 10px; }

        /* ---------- Step layout (Assign modal is a real 4-step sequence) ---------- */
        .dwa-step { display: flex; gap: 16px; position: relative; }
        .dwa-step:not(:last-child) { padding-bottom: 26px; }
        .dwa-step:not(:last-child)::before {
            content: ""; position: absolute; left: 15px; top: 34px; bottom: 4px; width: 2px;
            background: var(--dwa-border);
        }
        .dwa-step-badge {
            width: 32px; height: 32px; border-radius: 50%; flex: 0 0 32px;
            background: var(--dwa-primary-soft); color: var(--dwa-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; z-index: 1;
        }
        .dwa-step-body { flex: 1; min-width: 0; padding-top: 3px; }
        .dwa-step-head { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; }
        .dwa-step-head h6 { font-size: 13.5px; font-weight: 700; color: var(--dwa-text); margin: 0; }
        .dwa-step-head p { font-size: 11.5px; color: var(--dwa-gray); margin: 0; width: 100%; }
        .dwa-step-count {
            font-size: 11px; font-weight: 700; color: var(--dwa-primary); background: var(--dwa-primary-soft);
            padding: 2px 9px; border-radius: 20px;
        }
        .dwa-step-link {
            margin-left: auto; font-size: 11.5px; font-weight: 600; color: var(--dwa-primary);
            background: none; border: none; padding: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
        }
        .dwa-step-link:hover { text-decoration: underline; }

        /* ---------- Batch pick (multi, ticket-style cards) ---------- */
        .dwa-batch-pick { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        @media (max-width: 767px) { .dwa-batch-pick { grid-template-columns: repeat(2, 1fr); } }
        .dwa-bp-item { position: relative; }
        .dwa-bp-item input { position: absolute; opacity: 0; width: 0; height: 0; }
        .dwa-bp-item label {
            display: flex; align-items: center; gap: 10px; margin: 0; cursor: pointer;
            border: 1.5px solid var(--dwa-border); border-radius: 12px; background: #fff;
            padding: 10px 12px; font-size: 12.5px; font-weight: 600; color: #4a5262; transition: all .15s ease;
            position: relative; overflow: hidden;
        }
        .dwa-bp-item label:hover { border-color: #b9c2e8; box-shadow: 0 4px 12px rgba(31, 36, 48, .06); }
        .dwa-bp-item input:checked + label {
            border-color: var(--dwa-primary); background: var(--dwa-primary-soft); color: var(--dwa-primary);
        }
        .dwa-bp-avatar {
            width: 30px; height: 30px; border-radius: 9px; flex: 0 0 30px; font-size: 11px; font-weight: 800;
            background: var(--dwa-gray-soft); color: var(--dwa-gray);
            display: inline-flex; align-items: center; justify-content: center; text-transform: uppercase; transition: all .15s ease;
        }
        .dwa-bp-item input:checked + label .dwa-bp-avatar { background: var(--dwa-primary); color: #fff; }
        .dwa-bp-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .dwa-bp-check {
            width: 18px; height: 18px; border-radius: 50%; flex: 0 0 18px; margin-left: auto;
            border: 1.5px solid #c7ccd8; background: #fff; display: inline-flex; align-items: center; justify-content: center;
            transition: all .15s ease;
        }
        .dwa-bp-item input:checked + label .dwa-bp-check { background: var(--dwa-primary); border-color: var(--dwa-primary); }
        .dwa-bp-check svg { opacity: 0; color: #fff; transform: scale(.6); transition: all .15s ease; }
        .dwa-bp-item input:checked + label .dwa-bp-check svg { opacity: 1; transform: scale(1); }

        /* ---------- Per batch time — ticket cards ---------- */
        .dwa-tw-list { display: flex; flex-direction: column; gap: 10px; }
        .dwa-ticket {
            display: flex; border: 1px solid var(--dwa-border); border-radius: 12px; background: #fff;
            overflow: hidden; animation: dwaTicketIn .18s ease;
        }
        @keyframes dwaTicketIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }
        .dwa-ticket-accent { width: 4px; flex: 0 0 4px; background: var(--dwa-primary); }
        .dwa-ticket-main { flex: 1; padding: 12px 14px; min-width: 0; }
        .dwa-ticket-head { display: flex; align-items: center; gap: 9px; margin-bottom: 10px; }
        .dwa-ticket-avatar {
            width: 26px; height: 26px; border-radius: 8px; flex: 0 0 26px; font-size: 10px; font-weight: 800;
            background: var(--dwa-primary-soft); color: var(--dwa-primary);
            display: inline-flex; align-items: center; justify-content: center; text-transform: uppercase;
        }
        .dwa-ticket-title { font-size: 13px; font-weight: 700; color: var(--dwa-text); flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .dwa-ticket-remove {
            width: 24px; height: 24px; border-radius: 7px; flex: 0 0 24px; border: 1px solid var(--dwa-border);
            background: #fff; color: var(--dwa-gray); display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all .15s ease; font-size: 15px; line-height: 1;
        }
        .dwa-ticket-remove:hover { border-color: var(--dwa-red); color: var(--dwa-red); background: var(--dwa-red-soft); }
        .dwa-ticket-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        @media (max-width: 575px) { .dwa-ticket-fields { grid-template-columns: 1fr; } }

        .dwa-tw-empty {
            border: 1.5px dashed var(--dwa-border); border-radius: 12px; padding: 22px; text-align: center;
            font-size: 12.5px; color: var(--dwa-gray); background: #fff;
        }

        /* ---------- Modules step: colored tag prefixed selects ---------- */
        .dwa-mod-field { display: flex; align-items: center; gap: 10px; }
        .dwa-mod-field .dwa-mod-tag { flex: 0 0 26px; width: 26px; height: 26px; font-size: 11px; margin-top: 20px; }
        .dwa-mod-field .dwa-field { flex: 1; min-width: 0; }

        /* ---------- Footer summary chip ---------- */
        .dwa-footer-summary {
            flex: 1; font-size: 12px; color: var(--dwa-gray); display: flex; align-items: center; gap: 6px;
            min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .dwa-footer-summary strong { color: var(--dwa-text); }
        .dwa-footer-summary svg { flex: 0 0 auto; color: var(--dwa-primary); }
    </style>

    <div class="pc-container">
        <div class="pc-content dwa-wrap">

            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
                                <li class="breadcrumb-item" aria-current="page">Day Wise Module Assign</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show dwa-alert" role="alert">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show dwa-alert" role="alert">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show dwa-alert" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- [ Stats ] start -->
            <div class="dwa-stats">
                <div class="dwa-stat">
                    <div class="dwa-stat-ico" style="background:#eef1fb;color:#2c3e9e">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </div>
                    <div>
                        <div class="dwa-stat-num">{{ $totalCount }}</div>
                        <div class="dwa-stat-lbl">Total Assigned</div>
                    </div>
                </div>
                <div class="dwa-stat">
                    <div class="dwa-stat-ico" style="background:#e6f6ed;color:#12a150">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </div>
                    <div>
                        <div class="dwa-stat-num">{{ $runningCount }}</div>
                        <div class="dwa-stat-lbl">Running Now</div>
                    </div>
                </div>
                <div class="dwa-stat">
                    <div class="dwa-stat-ico" style="background:#fdf3e0;color:#b7791f">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8"/></svg>
                    </div>
                    <div>
                        <div class="dwa-stat-num">{{ $upcomingCount }}</div>
                        <div class="dwa-stat-lbl">Upcoming</div>
                    </div>
                </div>
                <div class="dwa-stat">
                    <div class="dwa-stat-ico" style="background:#fdeced;color:#e63946">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
                    </div>
                    <div>
                        <div class="dwa-stat-num">{{ $expiredCount }}</div>
                        <div class="dwa-stat-lbl">Time Over</div>
                    </div>
                </div>
            </div>
            <!-- [ Stats ] end -->

            <div class="dwa-card">
                <!-- [ Toolbar ] start -->
                <div class="dwa-toolbar">
                    <div>
                        <h6 class="dwa-title">Batch Wise Day Schedule</h6>
                        <p class="dwa-sub"></p>
                    </div>
                    <div class="dwa-spacer"></div>

                    <div class="dwa-search">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input type="text" id="dwaSearch" placeholder="Search batch, day, module...">
                    </div>

                    <form method="GET" action="{{ route('day_wise_module.day_wise_assign_module') }}" class="d-flex gap-2">
                        <select class="dwa-select" name="batch_id" onchange="this.form.submit()">
                            <option value="">All Batch</option>
                            @foreach ($batch as $b)
                                <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->name ?? ($b->batch_name ?? '') }}
                                </option>
                            @endforeach
                        </select>
                        @if (request('batch_id'))
                            <a href="{{ route('day_wise_module.day_wise_assign_module') }}" class="dwa-btn dwa-btn-ghost">Reset</a>
                        @endif
                    </form>
                    @if (auth()->user()->role == 'admin')
                    <button type="button" class="dwa-btn dwa-btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                        Assign Module
                    </button>
                    @endif
                </div>
                <!-- [ Toolbar ] end -->


                <div class="table-responsive">
                    <table class="dwa-table" id="dwaTable">
                        <thead>
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Batch / Day</th>
                                <th>Modules</th>
                                <th>Time Window</th>
                                <th>Status</th>
                                <th style="width:170px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($day_wise_assign_module as $item)
                                @php
                                    $st = $item->time_status;
                                    $pillClass = ['running' => 'dwa-p-run', 'upcoming' => 'dwa-p-up', 'expired' => 'dwa-p-exp'][$st] ?? 'dwa-p-off';
                                    $pillText = ['running' => 'Running', 'upcoming' => 'Upcoming', 'expired' => 'Time Over'][$st] ?? 'Disabled';
                                    $mins = $item->start_time && $item->end_time ? $item->start_time->diffInMinutes($item->end_time) : null;
                                @endphp
                                <tr>
                                    <td class="text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="dwa-batch">
                                            <div class="dwa-avatar">{{ mb_substr($item->batch_name ?? '?', 0, 2) }}</div>
                                            <div>
                                                <div class="dwa-batch-name">{{ $item->batch_name ?? 'No Batch' }}</div>
                                                <div class="dwa-batch-day">{{ $item->day_name ?? 'No Day' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="dwa-mods">
                                            <div class="dwa-mod"><span class="dwa-mod-tag dwa-t-l">L</span>
                                                <span class="dwa-mod-name {{ $item->listening_name ? '' : 'empty' }}">{{ $item->listening_name ?? 'Not set' }}</span>
                                            </div>
                                            <div class="dwa-mod"><span class="dwa-mod-tag dwa-t-r">R</span>
                                                <span class="dwa-mod-name {{ $item->reading_name ? '' : 'empty' }}">{{ $item->reading_name ?? 'Not set' }}</span>
                                            </div>
                                            <div class="dwa-mod"><span class="dwa-mod-tag dwa-t-w">W</span>
                                                <span class="dwa-mod-name {{ $item->writing_name ? '' : 'empty' }}">{{ $item->writing_name ?? 'Not set' }}</span>
                                            </div>
                                            <div class="dwa-mod"><span class="dwa-mod-tag dwa-t-s">S</span>
                                                <span class="dwa-mod-name {{ $item->speaking_name ? '' : 'empty' }}">{{ $item->speaking_name ?? 'Not set' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="dwa-time">
                                        <div class="dwa-time-row">
                                            <span class="dwa-time-lbl">From</span>
                                            <b>{{ $item->start_time ? $item->start_time->format('d M Y, h:i A') : '—' }}</b>
                                        </div>
                                        <div class="dwa-time-row">
                                            <span class="dwa-time-lbl">To</span>
                                            <b>{{ $item->end_time ? $item->end_time->format('d M Y, h:i A') : '—' }}</b>
                                        </div>
                                        @if ($mins !== null)
                                            <span class="dwa-duration">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                                {{ intdiv($mins, 1440) > 0 ? intdiv($mins, 1440) . 'd ' : '' }}{{ intdiv($mins % 1440, 60) }}h {{ $mins % 60 }}m
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="dwa-pill {{ $pillClass }}"><span class="dwa-dot"></span>{{ $pillText }}</span>
                                        @if ($st === 'running')
                                            <span class="dwa-countdown" data-end="{{ $item->end_time ? $item->end_time->toIso8601String() : '' }}"></span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="dwa-actions">
                                            <button type="button" class="dwa-ico-btn dwa-ico-edit btn-edit" title="Edit"
                                                data-bs-toggle="modal" data-bs-target="#editModal"
                                                data-url="{{ route('day_wise_module.day_wise_assign_module_update', ['id' => $item->id]) }}"
                                                data-batch="{{ $item->batch_id }}" data-day="{{ $item->day_id }}"
                                                data-start="{{ $item->start_time ? $item->start_time->format('Y-m-d\TH:i') : '' }}"
                                                data-end="{{ $item->end_time ? $item->end_time->format('Y-m-d\TH:i') : '' }}">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/></svg>
                                            </button>

                                            <button type="button" class="dwa-ico-btn dwa-ico-time btn-extend" title="Extend Time"
                                                data-bs-toggle="modal" data-bs-target="#extendModal"
                                                data-url="{{ route('day_wise_module.day_wise_assign_module_time_update', ['id' => $item->id]) }}"
                                                data-start="{{ $item->start_time ? $item->start_time->format('Y-m-d\TH:i') : '' }}"
                                                data-end="{{ $item->end_time ? $item->end_time->format('Y-m-d\TH:i') : '' }}">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg>
                                            </button>

                                            <a href="{{ route('day_wise_module.day_wise_assign_module_toggle', ['id' => $item->id]) }}"
                                                class="dwa-ico-btn dwa-ico-power {{ (int) $item->status === 1 ? 'is-on' : '' }}"
                                                title="{{ (int) $item->status === 1 ? 'Turn Off' : 'Turn On' }}">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v9"/><path d="M18.4 6.6a9 9 0 11-12.8 0"/></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="dwa-empty">
                                            <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16h6"/></svg>
                                            <h6>কোনো assignment নেই</h6>
                                            <p>উপরের "Assign Module" বাটন থেকে নতুন day assign করুন।</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="dwaNoResult" style="display:none">
                                <td colspan="6">
                                    <div class="dwa-empty">
                                        <h6>কিছু পাওয়া যায়নি</h6>
                                        <p>অন্য keyword দিয়ে search করুন।</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- [ Assign Modal ] start -->
            <div id="assignModal" class="modal fade dwa-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="dwa-modal-ico">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M12 14v4M10 16h4"/></svg>
                            </div>
                            <div class="dwa-modal-heading">
                                <h5 class="modal-title">Assign Module</h5>
                                <div class="dwa-modal-sub">এক Day-তে একাধিক Batch, প্রতিটার আলাদা সময় সহ</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('day_wise_module.day_wise_assign_module_store') }}" method="POST" id="assignForm">
                            @csrf
                            <div class="modal-body">

                                <!-- Step 1: Day -->
                                <div class="dwa-step">
                                    <div class="dwa-step-badge">1</div>
                                    <div class="dwa-step-body">
                                        <div class="dwa-step-head">
                                            <h6>Day বাছাই করুন</h6>
                                        </div>
                                        <div class="dwa-field">
                                            <select class="form-select" name="day_id" id="assignDaySelect" required>
                                                <option value="">Select Day</option>
                                                @foreach ($day as $item)
                                                    <option value="{{ $item->id }}">{{ $item->day ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 2: Batches -->
                                <div class="dwa-step">
                                    <div class="dwa-step-badge">2</div>
                                    <div class="dwa-step-body">
                                        <div class="dwa-step-head">
                                            <h6>Batch বাছাই করুন</h6>
                                            <span class="dwa-step-count" id="dwaBatchCount">0 selected</span>
                                            <p>একাধিক Batch একসাথে সিলেক্ট করা যাবে — যেমন Morning + Evening</p>
                                        </div>
                                        <div class="dwa-batch-pick">
                                            @foreach ($batch as $b)
                                                <div class="dwa-bp-item">
                                                    <input type="checkbox" class="dwa-bp-input" id="bp_{{ $b->id }}"
                                                        name="batch_id[]" value="{{ $b->id }}"
                                                        data-name="{{ $b->name ?? ($b->batch_name ?? 'Batch') }}">
                                                    <label for="bp_{{ $b->id }}">
                                                        <span class="dwa-bp-avatar">{{ mb_substr($b->name ?? ($b->batch_name ?? '?'), 0, 2) }}</span>
                                                        <span class="dwa-bp-name">{{ $b->name ?? ($b->batch_name ?? '') }}</span>
                                                        <span class="dwa-bp-check">
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 3: Time per batch -->
                                <div class="dwa-step">
                                    <div class="dwa-step-badge">3</div>
                                    <div class="dwa-step-body">
                                        <div class="dwa-step-head">
                                            <h6>প্রতিটা Batch এর সময়</h6>
                                            <button type="button" class="dwa-step-link" id="dwaCopyFirst">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                                                সবগুলোতে বসান
                                            </button>
                                            <p>প্রতিটা batch এর জন্য আলাদা start / end time নির্ধারণ করুন</p>
                                        </div>
                                        <div class="dwa-tw-list" id="dwaTimeList">
                                            <div class="dwa-tw-empty" id="dwaTimeEmpty">উপরে batch সিলেক্ট করলে এখানে প্রতিটার সময়ের ঘর আসবে</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 4: Modules -->
                                <div class="dwa-step">
                                    <div class="dwa-step-badge">4</div>
                                    <div class="dwa-step-body">
                                        <div class="dwa-step-head">
                                            <h6>Homework Modules</h6>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-lg-6">
                                                <div class="dwa-mod-field">
                                                    <span class="dwa-mod-tag dwa-t-l">L</span>
                                                    <div class="dwa-field">
                                                        <label>Listening Module <span class="text-danger">*</span></label>
                                                        <select class="form-select" name="listening_module_id" required>
                                                            <option value="">Select Listening Module</option>
                                                            @foreach ($listening_module as $item)
                                                                <option value="{{ $item->id }}">{{ $item->name ?? '' }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="dwa-mod-field">
                                                    <span class="dwa-mod-tag dwa-t-r">R</span>
                                                    <div class="dwa-field">
                                                        <label>Reading Module <span class="text-danger">*</span></label>
                                                        <select class="form-select" name="reading_module_id" required>
                                                            <option value="">Select Reading Module</option>
                                                            @foreach ($reading_module as $item)
                                                                <option value="{{ $item->id }}">{{ $item->name ?? '' }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="dwa-mod-field">
                                                    <span class="dwa-mod-tag dwa-t-w">W</span>
                                                    <div class="dwa-field">
                                                        <label>Writing Module <span class="text-danger">*</span></label>
                                                        <select class="form-select" name="writing_module_id" required>
                                                            <option value="">Select Writing Module</option>
                                                            @foreach ($writing_module as $item)
                                                                <option value="{{ $item->id }}">{{ $item->name ?? '' }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="dwa-mod-field">
                                                    <span class="dwa-mod-tag dwa-t-s">S</span>
                                                    <div class="dwa-field">
                                                        <label>Speaking Module <span class="text-danger">*</span></label>
                                                        <select class="form-select" name="speaking_module_id" required>
                                                            <option value="">Select Speaking Module</option>
                                                            @foreach ($speaking_module as $item)
                                                                <option value="{{ $item->id }}">{{ $item->name ?? '' }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <div class="dwa-footer-summary" id="dwaFooterSummary">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg>
                                    এখনো কিছু সিলেক্ট করা হয়নি
                                </div>
                                <button type="button" class="dwa-btn dwa-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="dwa-btn dwa-btn-primary">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                                    Save Assignment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- [ Assign Modal ] end -->

            <!-- [ Edit Modal ] start -->
            <div id="editModal" class="modal fade dwa-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="dwa-modal-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/></svg>
                            </div>
                            <div class="dwa-modal-heading">
                                <h5 class="modal-title">Edit Assigned Module</h5>
                                <div class="dwa-modal-sub">Batch, Day ও Time window পরিবর্তন করুন</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="editForm" action="" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-lg-6 dwa-field">
                                        <label>Batch <span class="text-danger">*</span></label>
                                        <select class="form-select" name="batch_id" id="edit_batch" required>
                                            <option value="">Select Batch</option>
                                            @foreach ($batch as $b)
                                                <option value="{{ $b->id }}">{{ $b->name ?? ($b->batch_name ?? '') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6 dwa-field">
                                        <label>Day <span class="text-danger">*</span></label>
                                        <select class="form-select" name="day_id" id="edit_day" required>
                                            <option value="">Select Day</option>
                                            @foreach ($day as $item)
                                                <option value="{{ $item->id }}">{{ $item->day ?? '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6 dwa-field">
                                        <label>Start Time <span class="text-danger">*</span></label>
                                        <input type="datetime-local" class="form-control" name="start_time" id="edit_start" required>
                                    </div>
                                    <div class="col-lg-6 dwa-field">
                                        <label>End Time <span class="text-danger">*</span></label>
                                        <input type="datetime-local" class="form-control" name="end_time" id="edit_end" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="dwa-footer-summary"></div>
                                <button type="button" class="dwa-btn dwa-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="dwa-btn dwa-btn-primary">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- [ Edit Modal ] end -->

            <!-- [ Extend Modal ] start -->
            <div id="extendModal" class="modal fade dwa-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="dwa-modal-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg>
                            </div>
                            <div class="dwa-modal-heading">
                                <h5 class="modal-title">Extend / Update Time</h5>
                                <div class="dwa-modal-sub">Emergency homework time বাড়িয়ে দিন</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="extendForm" action="" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="dwa-sec-title">Quick Extend</div>
                                <p class="text-muted mb-3" style="font-size:12.5px">বর্তমান end time এর সাথে যোগ হবে। সময় আগেই শেষ হয়ে গেলে এখন থেকে গণনা শুরু হবে।</p>
                                <div class="dwa-quick mb-4">
                                    <button type="submit" name="extend_minutes" value="15">+15 min</button>
                                    <button type="submit" name="extend_minutes" value="30">+30 min</button>
                                    <button type="submit" name="extend_minutes" value="60">+1 hour</button>
                                    <button type="submit" name="extend_minutes" value="180">+3 hours</button>
                                    <button type="submit" name="extend_minutes" value="1440">+1 day</button>
                                </div>

                                <div class="dwa-sec-title">Manual Set</div>
                                <div class="row g-3">
                                    <div class="col-lg-6 dwa-field">
                                        <label>Start Time</label>
                                        <input type="datetime-local" class="form-control" name="start_time" id="extend_start">
                                    </div>
                                    <div class="col-lg-6 dwa-field">
                                        <label>End Time</label>
                                        <input type="datetime-local" class="form-control" name="end_time" id="extend_end">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="dwa-footer-summary"></div>
                                <button type="button" class="dwa-btn dwa-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="dwa-btn dwa-btn-primary">Update Time</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- [ Extend Modal ] end -->

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // ---------- Assign modal: per batch time window (ticket cards) ----------
        function dwaBuildTicket(id, name) {
            var initials = (name || 'B').substring(0, 2).toUpperCase();
            return '' +
                '<div class="dwa-ticket" data-batch-row="' + id + '">' +
                '  <div class="dwa-ticket-accent"></div>' +
                '  <div class="dwa-ticket-main">' +
                '    <div class="dwa-ticket-head">' +
                '      <span class="dwa-ticket-avatar">' + initials + '</span>' +
                '      <span class="dwa-ticket-title">' + name + '</span>' +
                '      <button type="button" class="dwa-ticket-remove" data-remove-batch="' + id + '" title="সরিয়ে দিন">&times;</button>' +
                '    </div>' +
                '    <div class="dwa-ticket-fields">' +
                '      <div class="dwa-field mb-0">' +
                '        <label>Start Time <span class="text-danger">*</span></label>' +
                '        <input type="datetime-local" class="form-control dwa-tw-start" name="start_time[' + id + ']" required>' +
                '      </div>' +
                '      <div class="dwa-field mb-0">' +
                '        <label>End Time <span class="text-danger">*</span></label>' +
                '        <input type="datetime-local" class="form-control dwa-tw-end" name="end_time[' + id + ']" required>' +
                '      </div>' +
                '    </div>' +
                '  </div>' +
                '</div>';
        }

        function dwaUpdateFooterSummary() {
            var dayText = $('#assignDaySelect option:selected').text().trim();
            var dayId = $('#assignDaySelect').val();
            var count = $('.dwa-bp-input:checked').length;

            $('#dwaBatchCount').text(count + ' selected');

            if (!dayId && count === 0) {
                $('#dwaFooterSummary').html(
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg> এখনো কিছু সিলেক্ট করা হয়নি'
                );
                return;
            }

            var parts = [];
            if (dayId) parts.push('<strong>' + dayText + '</strong>');
            parts.push(count + ' batch' + (count === 1 ? '' : 'es') + ' সিলেক্ট করা হয়েছে');

            $('#dwaFooterSummary').html(
                '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg> ' + parts.join(' • ')
            );
        }

        $(document).on('change', '#assignDaySelect', dwaUpdateFooterSummary);

        $(document).on('change', '.dwa-bp-input', function() {
            var id = $(this).val();
            var name = $(this).data('name');

            if ($(this).is(':checked')) {
                if (!$('[data-batch-row="' + id + '"]').length) {
                    $('#dwaTimeList').append(dwaBuildTicket(id, name));
                }
            } else {
                $('[data-batch-row="' + id + '"]').remove();
            }

            $('#dwaTimeEmpty').toggle($('#dwaTimeList .dwa-ticket').length === 0);
            dwaUpdateFooterSummary();
        });

        // ticket card এর × বাটনে ক্লিক করলে সংশ্লিষ্ট checkbox uncheck হবে (ফলে row নিজে থেকেই সরে যাবে)
        $(document).on('click', '[data-remove-batch]', function() {
            var id = $(this).data('remove-batch');
            $('#bp_' + id).prop('checked', false).trigger('change');
        });

        // প্রথম batch এর time বাকি সবগুলোতে কপি
        $('#dwaCopyFirst').on('click', function() {
            var rows = $('#dwaTimeList .dwa-ticket');
            if (rows.length < 2) return;
            var s = rows.eq(0).find('.dwa-tw-start').val();
            var e = rows.eq(0).find('.dwa-tw-end').val();
            if (!s || !e) return;
            rows.each(function(i) {
                if (i === 0) return;
                $(this).find('.dwa-tw-start').val(s);
                $(this).find('.dwa-tw-end').val(e);
            });
        });

        // modal বন্ধ হলে reset
        $('#assignModal').on('hidden.bs.modal', function() {
            $('#assignForm')[0].reset();
            $('#dwaTimeList .dwa-ticket').remove();
            $('#dwaTimeEmpty').show();
            dwaUpdateFooterSummary();
        });

        // ---------- Edit / Extend ----------
        $(document).on('click', '.btn-edit', function() {
            var b = $(this);
            $('#editForm').attr('action', b.data('url'));
            $('#edit_batch').val(b.data('batch'));
            $('#edit_day').val(b.data('day'));
            $('#edit_start').val(b.data('start'));
            $('#edit_end').val(b.data('end'));
        });

        $(document).on('click', '.btn-extend', function() {
            var b = $(this);
            $('#extendForm').attr('action', b.data('url'));
            $('#extend_start').val(b.data('start'));
            $('#extend_end').val(b.data('end'));
        });

        // ---------- client side search ----------
        $('#dwaSearch').on('keyup', function() {
            var q = $(this).val().toLowerCase().trim();
            var visible = 0;

            $('#dwaTable tbody tr').not('#dwaNoResult').each(function() {
                if ($(this).find('.dwa-empty').length) return;

                var $row = $(this);
                var match = false;

                if (q === '') {
                    match = true;
                } else if (/^\d+$/.test(q)) {
                    var dayText = $row.find('.dwa-batch-day').text().toLowerCase();
                    var dayNumMatch = dayText.match(/day\s*(\d+)/);
                    var dayNum = dayNumMatch ? dayNumMatch[1] : null;

                    if (dayNum === q) {
                        match = true;
                    } else {
                        var restText = $row.find('.dwa-batch-name, .dwa-mod-name').text().toLowerCase();
                        match = restText.indexOf(q) > -1;
                    }
                } else {
                    match = $row.text().toLowerCase().indexOf(q) > -1;
                }

                $row.toggle(match);
                if (match) visible++;
            });

            $('#dwaNoResult').toggle(visible === 0 && q !== '');
        });

        // ---------- countdown ----------
        function tickCountdown() {
            $('.dwa-countdown').each(function() {
                var end = $(this).data('end');
                if (!end) return;
                var diff = Math.floor((new Date(end) - new Date()) / 1000);
                if (diff <= 0) {
                    $(this).text('Time over');
                    return;
                }
                var d = Math.floor(diff / 86400);
                var h = Math.floor((diff % 86400) / 3600);
                var m = Math.floor((diff % 3600) / 60);
                var s = diff % 60;
                $(this).text((d > 0 ? d + 'd ' : '') + h + 'h ' + m + 'm ' + s + 's left');
            });
        }
        setInterval(tickCountdown, 1000);
        tickCountdown();
    </script>
@endsection