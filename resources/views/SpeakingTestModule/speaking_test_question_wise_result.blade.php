@extends('master.master')
@section('title', 'View Speaking Module Result')

@section('content')
    <style>
        .sv-page {
            max-width: 820px;
            margin: 0 auto;
            padding: 0 16px 60px;
        }

        .sv-page-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 0 20px;
            border-bottom: 1px solid #e4eaf2;
            margin-bottom: 28px;
        }

        .sv-page-header .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #6c757d;
            text-decoration: none;
            padding: 6px 14px;
            border: 1px solid #d0d7e2;
            border-radius: 6px;
            background: #fff;
            transition: all .15s;
            flex-shrink: 0;
        }

        .sv-page-header .back-btn:hover {
            background: #f0f5ff;
            border-color: #93b4f0;
            color: #1967d2;
        }

        .sv-page-header h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
            flex: 1;
        }

        .sv-module-badge {
            display: inline-flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .sv-module-badge .pb {
            display: inline-block;
            padding: 3px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .sv-module-badge .pb.p1 {
            background: #e8f0fe;
            color: #1967d2;
        }

        .sv-module-badge .pb.p2 {
            background: #e6f4ea;
            color: #188038;
        }

        .sv-module-badge .pb.p3 {
            background: #fef7e0;
            color: #b06000;
        }

        .sv-part {
            background: #fff;
            border: 1px solid #e4eaf2;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .05);
        }

        .sv-part-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 22px;
            border-bottom: 1px solid #e4eaf2;
        }

        .sv-part-num {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .sv-part-num.p1 {
            background: #1967d2;
        }

        .sv-part-num.p2 {
            background: #188038;
        }

        .sv-part-num.p3 {
            background: #b06000;
        }

        .sv-part-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .sv-part-label.p1 {
            color: #1967d2;
        }

        .sv-part-label.p2 {
            color: #188038;
        }

        .sv-part-label.p3 {
            color: #b06000;
        }

        .sv-part-body {
            padding: 20px 22px 22px;
        }

        .vw-disc-header {
            display: block;
            font-weight: 700;
            font-size: 15px;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        .vw-disc-sub {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            background: #fef7e0;
            color: #b06000;
            padding: 2px 10px;
            border-radius: 4px;
            margin-bottom: 12px;
        }

        .vw-disc-sub.example-badge {
            background: #e2e8f0;
            color: #718096;
        }

        .vw-group {
            background: #f8fafc;
            border: 1px solid #e4eaf2;
            border-radius: 8px;
            padding: 10px 14px;
            margin-top: 10px;
            margin-bottom: 4px;
        }

        .vw-group-title {
            display: block;
            font-weight: 700;
            color: #1a1a2e;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .vw-bullet {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 3px 0 3px 4px;
            color: #2d3748;
            font-size: 14px;
            line-height: 1.7;
        }

        .vw-bullet::before {
            content: "›";
            color: #4a90e2;
            flex-shrink: 0;
            font-size: 16px;
        }

        .vw-spacer {
            height: 10px;
        }

        .vw-p2-card {
            border: 1px solid #e0e7ff;
            border-radius: 10px;
            padding: 14px 18px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(74, 144, 226, .10);
            margin-bottom: 12px;
        }

        .vw-p2-title {
            display: block;
            font-weight: 700;
            font-size: 16px;
            color: #1a1a2e;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e0e7ff;
        }

        .vw-p2-instruction {
            display: block;
            color: #5f6d7e;
            font-style: italic;
            font-size: 13px;
            padding: 7px 12px;
            background: #f0f5ff;
            border-left: 3px solid #93b4f0;
            border-radius: 0 5px 5px 0;
            margin-bottom: 12px;
            line-height: 1.65;
        }

        .vw-should-say {
            display: block;
            font-weight: 700;
            color: #4a90e2;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-top: 10px;
            margin-bottom: 6px;
        }

        .vw-and {
            display: block;
            color: #856404;
            font-style: italic;
            font-size: 14px;
            padding: 7px 14px;
            background: #fffbf0;
            border-left: 3px solid #ffc107;
            border-radius: 0 5px 5px 0;
            margin-top: 10px;
        }

        .sv-empty {
            text-align: center;
            padding: 40px 20px;
            color: #adb5bd;
            font-size: 14px;
            font-style: italic;
        }

        /* ── Audio Player Card ── */
        .audio-answer-card {
            margin-top: 16px;
            border: 1px solid #e4eaf2;
            border-radius: 10px;
            overflow: hidden;
            background: #f8fafc;
        }

        .audio-answer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            border-bottom: 1px solid #e4eaf2;
            background: #fff;
        }

        .audio-answer-header-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .audio-mic-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .audio-mic-icon.p1 {
            background: #e8f0fe;
        }

        .audio-mic-icon.p2 {
            background: #e6f4ea;
        }

        .audio-mic-icon.p3 {
            background: #fef7e0;
        }

        .audio-answer-title {
            font-size: 13px;
            font-weight: 600;
            color: #1a1a2e;
        }

        .audio-submitted-date {
            font-size: 11px;
            color: #999;
        }

        .audio-answer-body {
            padding: 12px 16px;
        }

        audio {
            width: 100%;
            border-radius: 8px;
            height: 40px;
        }

        .no-audio {
            color: #aaa;
            font-size: 13px;
            padding: 12px;
            background: #fff;
            border-radius: 8px;
            text-align: center;
        }
    </style>

    <div class="pc-container">
        <div class="pc-content">
            <div class="sv-page">

                {{-- Page Header --}}

                <span style="font-size:13px; font-weight:700; color:#1a1a2e;">Question Wise</span>

                <span style="font-size:13px; font-weight:700; color:#1a1a2e; align-self:center;">Student Speaking
                    Result</span><a href="" class="forward-btn">&#8594;</a>

                <div class="sv-page-header">
                    <a href="{{ url()->previous() }}" class="back-btn">&#8592; Back</a>
                    @php
                        $day_name = DB::table('day_wise_modules')->where('id', $module->day_id)->first();
                        $speaking_name = DB::table('speaking_modules')
                            ->where('id', $module->speaking_module_id)
                            ->first();
                        $student_name = DB::table('users')
                            ->where('id', $student_id)
                            ->first();
                    @endphp



                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">

                        <svg width="12" height="12" viewBox="0 0 24 24" fill="#ccc">
                            <path d="M9 18l6-6-6-6" />
                        </svg>

                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">

                            {{-- Student --}}
                            <div
                                style="display:flex; align-items:center; gap:8px; background:#f0f5ff; border:1px solid #c7d7f7; border-radius:8px; padding:6px 14px;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#1967d2">
                                    <path
                                        d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                                </svg>
                                <div>
                                    <div style="font-size:11px; color:#1967d2; font-weight:600; line-height:1.2;">Student
                                    </div>
                                    <div style="font-size:13px; font-weight:700; color:#1a1a2e; line-height:1.3;">
                                        {{ $student_name->name ?? '' }}
                                        <span
                                            style="font-size:11px; font-weight:400; color:#666;">({{ $student_name->email ?? '' }})</span>
                                    </div>
                                </div>
                            </div>

                            <svg width="12" height="12" viewBox="0 0 24 24" fill="#ccc">
                                <path d="M9 18l6-6-6-6" />
                            </svg>

                            {{-- Day --}}
                            <div
                                style="display:flex; align-items:center; gap:8px; background:#e6f4ea; border:1px solid #b7dfc0; border-radius:8px; padding:6px 14px;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#188038">
                                    <path
                                        d="M19 4h-1V2h-2v2H8V2H6v2H5C3.9 4 3 4.9 3 6v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z" />
                                </svg>
                                <div>
                                    <div style="font-size:11px; color:#188038; font-weight:600; line-height:1.2;">Day</div>
                                    <div style="font-size:13px; font-weight:700; color:#1a1a2e; line-height:1.3;">
                                        {{ $day_name->day ?? '' }}</div>
                                </div>
                            </div>

                            <svg width="12" height="12" viewBox="0 0 24 24" fill="#ccc">
                                <path d="M9 18l6-6-6-6" />
                            </svg>

                            {{-- Module --}}
                            <div
                                style="display:flex; align-items:center; gap:8px; background:#fef7e0; border:1px solid #f5d78e; border-radius:8px; padding:6px 14px;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#b06000">
                                    <path
                                        d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9 9-4.03 9-9-4.03-9-9-9zm1 14h-2v-6h2v6zm0-8h-2V7h2v2z" />
                                </svg>
                                <div>
                                    <div style="font-size:11px; color:#b06000; font-weight:600; line-height:1.2;">Module
                                    </div>
                                    <div style="font-size:13px; font-weight:700; color:#1a1a2e; line-height:1.3;">
                                        {{ $speaking_name->name ?? '' }}</div>
                                </div>
                            </div>

                        </div>
                    </div>
                    {{-- <h4>{{ $student_name->name ?? '' }}({{ $student_name->email ?? '' }}) </h4>
                    <h4>{{ $day_name->day ?? '' }}</h4>
                    <h4>{{ $speaking_name->name ?? '' }}</h4> --}}
                    <div class="sv-module-badge">
                        @if ($module->part1_questions)
                            <span class="pb p1">P1</span>
                        @endif
                        @if ($module->part2_questions)
                            <span class="pb p2">P2</span>
                        @endif
                        @if ($module->part3_questions)
                            <span class="pb p3">P3</span>
                        @endif
                    </div>
                </div>


                {{-- ═══════════ PART 1 ═══════════ --}}
                @if ($module->part1_questions)
                    <div class="sv-part">
                        <div class="sv-part-header">
                            <span class="sv-part-num p1">1</span>
                            <span class="sv-part-label p1">Part 1 — Introduction &amp; Interview</span>
                        </div>
                        <div class="sv-part-body" id="sv-p1-body"></div>
                    </div>

                    {{-- Part 1 Audio Answer --}}
                    <div class="audio-answer-card">
                        <div class="audio-answer-header">
                            <div class="audio-answer-header-left">
                                <div class="audio-mic-icon p1">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#1967d2">
                                        <path
                                            d="M12 1a4 4 0 0 1 4 4v6a4 4 0 0 1-8 0V5a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v6a2 2 0 0 0 4 0V5a2 2 0 0 0-2-2zm-7 8a7 7 0 0 0 14 0h2a9 9 0 0 1-8 8.94V22h-2v-2.06A9 9 0 0 1 3 11H5z" />
                                    </svg>
                                </div>
                                <span class="audio-answer-title">Part 1 — Student Recording</span>
                            </div>
                            @if ($speaking_test && $speaking_test->speaking_audio_part_one)
                                <span class="audio-submitted-date">
                                    Submitted:
                                    {{ \Carbon\Carbon::parse($speaking_test->updated_at)->format('d M Y, h:i A') }}
                                </span>
                            @endif
                        </div>
                        <div class="audio-answer-body">
                            @if ($speaking_test && $speaking_test->speaking_audio_part_one)
                                <audio controls
                                    src="{{ asset('public/audio/speaking/' . $speaking_test->speaking_audio_part_one) }}">
                                    Your browser does not support audio playback.
                                </audio>
                            @else
                                <div class="no-audio">No recording submitted for Part 1</div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- ═══════════ PART 2 ═══════════ --}}
                @if ($module->part2_questions)
                    <div class="sv-part" style="margin-top: 20px;">
                        <div class="sv-part-header">
                            <span class="sv-part-num p2">2</span>
                            <span class="sv-part-label p2">Part 2 — Individual Long Turn</span>
                        </div>
                        <div class="sv-part-body" id="sv-p2-body"></div>
                    </div>

                    {{-- Part 2 Audio Answer --}}
                    <div class="audio-answer-card">
                        <div class="audio-answer-header">
                            <div class="audio-answer-header-left">
                                <div class="audio-mic-icon p2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#188038">
                                        <path
                                            d="M12 1a4 4 0 0 1 4 4v6a4 4 0 0 1-8 0V5a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v6a2 2 0 0 0 4 0V5a2 2 0 0 0-2-2zm-7 8a7 7 0 0 0 14 0h2a9 9 0 0 1-8 8.94V22h-2v-2.06A9 9 0 0 1 3 11H5z" />
                                    </svg>
                                </div>
                                <span class="audio-answer-title">Part 2 — Student Recording</span>
                            </div>
                            @if ($speaking_test && $speaking_test->speaking_audio_part_two)
                                <span class="audio-submitted-date">
                                    Submitted:
                                    {{ \Carbon\Carbon::parse($speaking_test->updated_at)->format('d M Y, h:i A') }}
                                </span>
                            @endif
                        </div>
                        <div class="audio-answer-body">
                            @if ($speaking_test && $speaking_test->speaking_audio_part_two)
                                <audio controls
                                    src="{{ asset('public/audio/speaking/' . $speaking_test->speaking_audio_part_two) }}">
                                    Your browser does not support audio playback.
                                </audio>
                            @else
                                <div class="no-audio">No recording submitted for Part 2</div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- ═══════════ PART 3 ═══════════ --}}
                @if ($module->part3_questions)
                    <div class="sv-part" style="margin-top: 20px;">
                        <div class="sv-part-header">
                            <span class="sv-part-num p3">3</span>
                            <span class="sv-part-label p3">Part 3 — Two-way Discussion</span>
                        </div>
                        <div class="sv-part-body" id="sv-p3-body"></div>
                    </div>

                    {{-- Part 3 Audio Answer --}}
                    <div class="audio-answer-card">
                        <div class="audio-answer-header">
                            <div class="audio-answer-header-left">
                                <div class="audio-mic-icon p3">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#b06000">
                                        <path
                                            d="M12 1a4 4 0 0 1 4 4v6a4 4 0 0 1-8 0V5a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v6a2 2 0 0 0 4 0V5a2 2 0 0 0-2-2zm-7 8a7 7 0 0 0 14 0h2a9 9 0 0 1-8 8.94V22h-2v-2.06A9 9 0 0 1 3 11H5z" />
                                    </svg>
                                </div>
                                <span class="audio-answer-title">Part 3 — Student Recording</span>
                            </div>
                            @if ($speaking_test && $speaking_test->speaking_audio_part_three)
                                <span class="audio-submitted-date">
                                    Submitted:
                                    {{ \Carbon\Carbon::parse($speaking_test->updated_at)->format('d M Y, h:i A') }}
                                </span>
                            @endif
                        </div>
                        <div class="audio-answer-body">
                            @if ($speaking_test && $speaking_test->speaking_audio_part_three)
                                <audio controls
                                    src="{{ asset('public/audio/speaking/' . $speaking_test->speaking_audio_part_three) }}">
                                    Your browser does not support audio playback.
                                </audio>
                            @else
                                <div class="no-audio">No recording submitted for Part 3</div>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
            {{-- ═══════════ SUBMITTED FEEDBACK ═══════════ --}}
            @if ($speaking_test->teachers_feedback)
                <div
                    style="max-width: 800px; margin: 0 auto 20px; background:#fff; border:1px solid #e4eaf2; border-radius:14px; overflow:hidden; box-shadow:0 4px 20px rgba(16,24,40,.06);">

                    {{-- Header --}}
                    <div
                        style="display:flex; align-items:center; gap:12px; padding:18px 24px; background:linear-gradient(135deg,#f0faf3 0%,#ffffff 100%); border-bottom:1px solid #e4eaf2;">
                        <div
                            style="width:36px; height:36px; border-radius:10px; background:#188038; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 3px 8px rgba(24,128,56,.25);">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="#fff">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                            </svg>
                        </div>
                        <div style="display:flex; flex-direction:column; gap:1px;">
                            <span style="font-size:14px; font-weight:700; color:#1a1a2e;">Submitted Feedback</span>
                            <span style="font-size:11.5px; color:#8a94a6;">Reviewed by teacher</span>
                        </div>

                        <div style="margin-left:auto; text-align:right;">
                            <div
                                style="font-size:10.5px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.05em; margin-bottom:3px;">
                                Overall Band
                            </div>
                            <span
                                style="display:inline-block; font-size:15px; font-weight:800; background:#1a1a2e; color:#fff; padding:4px 16px; border-radius:20px; letter-spacing:.02em;">
                                {{ $speaking_test->teachers_overall_brand ?? '—' }}
                            </span>
                        </div>
                    </div>

                    {{-- Feedback List --}}
                    <div style="padding:20px 24px; display:flex; flex-direction:column; gap:12px;">

                        <div style="background:#f8fafc; border:1px solid #edf1f7; border-radius:10px; padding:16px 18px;">

                            {{-- Row: Avatar + Name | Date --}}
                            <div
                                style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">

                                <div style="display:flex; align-items:center; gap:10px;">
                                    @php
                                        $teachers = DB::table('users')
                                            ->where('users.id', $speaking_test->teacher_id)
                                            ->first();
                                    @endphp
                                    <div
                                        style="width:32px; height:32px; border-radius:50%; background:linear-gradient(135deg,#4285f4,#1967d2); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; color:#fff; flex-shrink:0; box-shadow:0 2px 6px rgba(25,103,210,.3);">
                                        {{ strtoupper(substr($teachers->name ?? 'T', 0, 1)) }}
                                    </div>
                                    <div style="display:flex; flex-direction:column;">
                                        <span style="font-size:13.5px; font-weight:600; color:#1a1a2e;">
                                            {{ $teachers->name ?? 'Teacher' }}
                                        </span>
                                        <span style="font-size:11px; color:#8a94a6;">Instructor</span>
                                    </div>
                                </div>

                                <span style="font-size:11.5px; color:#98a2b3; white-space:nowrap;">
                                    {{ $speaking_test->updated_at->format('d M Y, h:i A') }}
                                </span>

                            </div>

                            {{-- Feedback text --}}
                            <div
                                style="font-size:14px; color:#2d3748; line-height:1.75; padding:12px 14px; background:#fff; border:1px solid #edf1f7; border-radius:8px; border-left:3px solid #1967d2;">
                                {{ $speaking_test->teachers_feedback }}
                            </div>

                        </div>

                    </div>

                </div>
            @else
                <div
                    style="max-width:800px; margin:0 auto 20px; padding:24px; text-align:center; background:#f8fafc; border:1px dashed #d0d7e2; border-radius:12px;">
                    <div class="no-audio" style="color:#8a94a6; font-size:13.5px;">No feedback submitted yet.</div>
                </div>
            @endif

            {{-- ═══════════ TEACHER FEEDBACK FORM ═══════════ --}}
            <div class="fb-panel no-print"
                style="max-width:800px; margin:0 auto; background:#fff; border:1px solid #e4eaf2; border-radius:14px; overflow:hidden; box-shadow:0 4px 20px rgba(16,24,40,.06);">

                <div class="fb-panel-head"
                    style="display:flex; align-items:center; gap:12px; padding:18px 24px; background:linear-gradient(135deg,#eef4ff 0%,#ffffff 100%); border-bottom:1px solid #e4eaf2;">
                    <div
                        style="width:36px; height:36px; border-radius:10px; background:#1967d2; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 3px 8px rgba(25,103,210,.25);">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="#fff">
                            <path
                                d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z" />
                        </svg>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:1px;">
                        <span style="font-size:14px; font-weight:700; color:#1a1a2e;">Teacher Feedback</span>
                        <span style="font-size:11.5px; color:#8a94a6;">Grade this speaking test</span>
                    </div>
                </div>

                <div style="padding:22px 24px;">
                    <form action="{{ route('SpeakingTest.speaking_test_result_feedback') }}" method="POST">
                        @csrf
                        <input type="hidden" name="day_id" value="{{ $day_id }}">
                        <input type="hidden" name="student_id" value="{{ $student_id }}">
                        <input type="hidden" name="speaking_id" value="{{ $speaking_id }}">

                        <div style="margin-bottom:18px;">
                            <label for="overall_band_input"
                                style="display:block; font-size:11.5px; font-weight:700; color:#667085; text-transform:uppercase; letter-spacing:.05em; margin-bottom:8px;">
                                Overall Band Score
                            </label>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <input type="text" step="0.5" min="0" max="9"
                                    id="overall_band_input" name="teachers_overall_brand"
                                    value="{{ old('teachers_overall_brand', $speaking_test->teachers_overall_brand ?? '') }}"
                                    placeholder="6.5" required
                                    style="width:100px; border:1.5px solid #d0d7e2; border-radius:10px; padding:11px 14px; font-size:16px; font-weight:800; color:#1967d2; outline:none; font-family:inherit; box-sizing:border-box; transition:border-color .15s, box-shadow .15s; text-align:center;"
                                    onfocus="this.style.borderColor='#1967d2'; this.style.boxShadow='0 0 0 3px rgba(25,103,210,.12)'"
                                    onblur="this.style.borderColor='#d0d7e2'; this.style.boxShadow='none'">
                                <span style="font-size:12px; color:#98a2b3;">out of 9.0</span>
                            </div>
                        </div>

                        <div style="margin-bottom:8px;">
                            <label
                                style="display:block; font-size:11.5px; font-weight:700; color:#667085; text-transform:uppercase; letter-spacing:.05em; margin-bottom:8px;">
                                Written Feedback
                            </label>
                            <textarea name="feedback" rows="5" placeholder="Write your feedback for this student's speaking result..."
                                required
                                style="width:100%; resize:vertical; border:1.5px solid #d0d7e2; border-radius:10px; padding:13px 15px; font-size:14px; color:#1a1a2e; line-height:1.75; outline:none; font-family:inherit; box-sizing:border-box; transition:border-color .15s, box-shadow .15s;"
                                onfocus="this.style.borderColor='#1967d2'; this.style.boxShadow='0 0 0 3px rgba(25,103,210,.12)'"
                                onblur="this.style.borderColor='#d0d7e2'; this.style.boxShadow='none'">{{ old('feedback') }}</textarea>
                        </div>

                        <div style="display:flex; justify-content:flex-end; margin-top:16px;">
                            <button type="submit"
                                style="display:inline-flex; align-items:center; gap:8px; padding:11px 26px; background:#1967d2; color:#fff; font-size:13.5px; font-weight:600; border:none; border-radius:9px; cursor:pointer; box-shadow:0 3px 10px rgba(25,103,210,.3); transition:background .15s, transform .1s;"
                                onmouseover="this.style.background='#1558b0'" onmouseout="this.style.background='#1967d2'"
                                onmousedown="this.style.transform='scale(0.97)'"
                                onmouseup="this.style.transform='scale(1)'">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="#fff">
                                    <path d="M2 21l21-9L2 3v7l15 2-15 2v7z" />
                                </svg>
                                Submit Feedback
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            'use strict';

            var RAW = {
                p1: @json($module->part1_questions ?? ''),
                p2: @json($module->part2_questions ?? ''),
                p3: @json($module->part3_questions ?? '')
            };

            function esc(s) {
                return String(s || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
            }

            function normalize(raw) {
                if (!raw) return '';
                var s = String(raw);
                s = s.replace(/\\r\\n/g, '\n');
                s = s.replace(/\\n/g, '\n');
                s = s.replace(/\\r/g, '');
                s = s.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
                s = s.replace(/([^\n])EXAMPLE/g, '$1\nEXAMPLE');
                s = s.replace(/EXAMPLE([^\n])/g, 'EXAMPLE\n$1');
                s = s.replace(/([^\n])\* /g, '$1\n* ');
                s = s.replace(/([^\n])(You should say:)/gi, '$1\n$2');
                s = s.replace(/([^\n])(and explain)/gi, '$1\n$2');
                s = s.replace(/\n{3,}/g, '\n\n');
                return s.trim();
            }

            function renderP1(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';
                var lines = raw.trim().split('\n');
                var html = '',
                    intro = [],
                    start = 0,
                    groupOpen = false;
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === 'EXAMPLE' || /^\*\s/.test(t)) {
                        start = i;
                        break;
                    }
                    if (t !== '') intro.push(t);
                    start = i + 1;
                }
                if (intro.length) html += '<span class="vw-disc-header">' + esc(intro.join(' ')) + '</span>';
                for (var j = start; j < lines.length; j++) {
                    var t2 = lines[j].trim();
                    if (t2 === '') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }
                    if (t2 === 'EXAMPLE') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<span class="vw-disc-sub example-badge">Example</span>';
                        continue;
                    }
                    if (/^\*\s/.test(t2)) {
                        if (!groupOpen) {
                            html += '<div class="vw-group">';
                            groupOpen = true;
                        }
                        html += '<div class="vw-bullet">' + esc(t2.slice(2)) + '</div>';
                        continue;
                    }
                    if (groupOpen) {
                        html += '</div>';
                        groupOpen = false;
                    }
                    html += '<div class="vw-group"><span class="vw-group-title">' + esc(t2) + '</span>';
                    groupOpen = true;
                }
                if (groupOpen) html += '</div>';
                return html;
            }

            function renderP2(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';
                var lines = raw.trim().split('\n');
                var html = '',
                    cardOpen = false,
                    titleDone = false;
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === '') {
                        if (cardOpen) {
                            html += '</div>';
                            cardOpen = false;
                            titleDone = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }
                    if (!cardOpen) {
                        html += '<div class="vw-p2-card">';
                        cardOpen = true;
                        titleDone = false;
                    }
                    if (t.toLowerCase() === 'you should say:') {
                        html += '<span class="vw-should-say">You should say:</span>';
                        continue;
                    }
                    if (/^and\s/i.test(t)) {
                        html += '<span class="vw-and">' + esc(t) + '</span>';
                        continue;
                    }
                    if (/^\*\s/.test(t)) {
                        html += '<div class="vw-bullet">' + esc(t.slice(2)) + '</div>';
                        continue;
                    }
                    if (!titleDone) {
                        html += '<span class="vw-p2-title">' + esc(t) + '</span>';
                        titleDone = true;
                    } else {
                        html += '<span class="vw-p2-instruction">' + esc(t) + '</span>';
                    }
                }
                if (cardOpen) html += '</div>';
                return html;
            }

            function renderP3(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';
                var lines = raw.trim().split('\n');
                var html = '',
                    hd = false,
                    groupOpen = false;
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === '') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }
                    if (!hd && t.toLowerCase().startsWith('discussion topics')) {
                        html += '<span class="vw-disc-header">' + esc(t) + '</span>';
                        hd = true;
                        continue;
                    }
                    if (t.indexOf('&') !== -1 && !/^\*/.test(t) && t.length < 120) {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<span class="vw-disc-sub">' + esc(t) + '</span>';
                        continue;
                    }
                    if (/^\*\s/.test(t)) {
                        if (!groupOpen) {
                            html += '<div class="vw-group">';
                            groupOpen = true;
                        }
                        html += '<div class="vw-bullet">' + esc(t.slice(2)) + '</div>';
                        continue;
                    }
                    if (groupOpen) {
                        html += '</div>';
                        groupOpen = false;
                    }
                    html += '<div class="vw-group"><span class="vw-group-title">' + esc(t) + '</span>';
                    groupOpen = true;
                }
                if (groupOpen) html += '</div>';
                return html;
            }

            function mount(id, html) {
                var el = document.getElementById(id);
                if (el) el.innerHTML = html;
            }

            mount('sv-p1-body', renderP1(normalize(RAW.p1)));
            mount('sv-p2-body', renderP2(normalize(RAW.p2)));
            mount('sv-p3-body', renderP3(normalize(RAW.p3)));
        })();
    </script>
@endsection
