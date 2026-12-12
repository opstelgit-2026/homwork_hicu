@extends('master.master')
@section('title', 'View Speaking Module — ' . $module->name)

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

        /* ── Shared elements ── */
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

        /* ── Part 1: group card wrapping title + bullets ── */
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

        /* ── Part 2 specific ── */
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
    </style>

    <div class="pc-container">
        <div class="pc-content">
            <div class="sv-page">

                <div class="sv-page-header">
                    <a href="{{ url()->previous() }}" class="back-btn">&#8592; Back</a>
                    @php
                        $day_name = DB::table('day_wise_modules')->where('day_wise_modules.id', $module->day_id)->first();
                        $speaking_name = DB::table('speaking_modules')
                            ->where('speaking_modules.id', $module->speaking_module_id)
                            ->first();
                    @endphp
                    <h4>{{ $day_name->day ?? '' }}</h4>
                    <h4>{{ $speaking_name->name ?? '' }}</h4>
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

                @if ($module->part1_questions)
                    <div class="sv-part">
                        <div class="sv-part-header">
                            <span class="sv-part-num p1">1</span>
                            <span class="sv-part-label p1">Part 1 — Introduction &amp; Interview</span>
                        </div>
                        <div class="sv-part-body" id="sv-p1-body"></div>
                    </div>
                @endif

                @if ($module->part2_questions)
                    <div class="sv-part">
                        <div class="sv-part-header">
                            <span class="sv-part-num p2">2</span>
                            <span class="sv-part-label p2">Part 2 — Individual Long Turn</span>
                        </div>
                        <div class="sv-part-body" id="sv-p2-body"></div>
                    </div>
                @endif

                @if ($module->part3_questions)
                    <div class="sv-part">
                        <div class="sv-part-header">
                            <span class="sv-part-num p3">3</span>
                            <span class="sv-part-label p3">Part 3 — Two-way Discussion</span>
                        </div>
                        <div class="sv-part-body" id="sv-p3-body"></div>
                    </div>
                @endif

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

            /* ── Normalize raw string from DB ──
               Handles all possible line-break encodings:
               1. Literal \n (already correct)
               2. \\n  (double-escaped from JSON)
               3. \r\n (Windows line endings)
               4. * without preceding newline → insert newline before *
               5. EXAMPLE without preceding newline → insert newline before EXAMPLE
            */
            function normalize(raw) {
                if (!raw) return '';
                var s = String(raw);
                // Step 1: fix escape sequences from JSON transport
                s = s.replace(/\\r\\n/g, '\n');
                s = s.replace(/\\n/g, '\n');
                s = s.replace(/\\r/g, '');
                // Step 2: fix Windows line endings
                s = s.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
                // Step 3: inject newline before EXAMPLE if missing
                s = s.replace(/([^\n])EXAMPLE/g, '$1\nEXAMPLE');
                // Step 4: inject newline AFTER EXAMPLE if next char is not newline
                s = s.replace(/EXAMPLE([^\n])/g, 'EXAMPLE\n$1');
                // Step 5: inject newline before every "* " bullet if missing
                s = s.replace(/([^\n])\* /g, '$1\n* ');
                // Step 6: inject newline before "You should say:" if missing
                s = s.replace(/([^\n])(You should say:)/gi, '$1\n$2');
                // Step 7: "and explain" always on own line (not "and where/when" inside bullets)
                s = s.replace(/([^\n])(and explain)/gi, '$1\n$2');
                // Step 8: collapse 3+ newlines to max 2
                s = s.replace(/\n{3,}/g, '\n\n');
                return s.trim();
            }

            /* ════════════════════════════════════════════════════
               PART 1 RENDERER
               ─────────────────────────────────────────────────
               Raw format:
                 [optional intro text]        → vw-disc-header
                 EXAMPLE                      → example-badge
                 Topic Name                   → vw-group opens, title inside
                 * bullet text                → vw-bullet (inside same group)
                 * bullet text
                 (blank line)                 → group closes, spacer
                 Topic Name 2                 → new group opens
                 * bullet ...
               ─────────────────────────────────────────────────
               KEY FIX: topic line opens a vw-group div and keeps
               groupOpen=true so bullets land INSIDE that group.
            ════════════════════════════════════════════════════ */
            function renderP1(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';

                var lines = raw.trim().split('\n');
                var html = '';
                var intro = [];
                var start = 0;
                var groupOpen = false;

                /* 1. Collect optional intro lines (before EXAMPLE or first bullet) */
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === 'EXAMPLE' || /^\*\s/.test(t)) {
                        start = i;
                        break;
                    }
                    if (t !== '') intro.push(t);
                    start = i + 1;
                }
                if (intro.length) {
                    html += '<span class="vw-disc-header">' + esc(intro.join(' ')) + '</span>';
                }

                /* 2. Main loop */
                for (var j = start; j < lines.length; j++) {
                    var t2 = lines[j].trim();

                    /* blank line → close group + spacer */
                    if (t2 === '') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }

                    /* EXAMPLE badge → close group first */
                    if (t2 === 'EXAMPLE') {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<span class="vw-disc-sub example-badge">Example</span>';
                        continue;
                    }

                    /* bullet → must be inside a group */
                    if (/^\*\s/.test(t2)) {
                        if (!groupOpen) {
                            /* orphan bullet: open a group without a title */
                            html += '<div class="vw-group">';
                            groupOpen = true;
                        }
                        html += '<div class="vw-bullet">' + esc(t2.slice(2)) + '</div>';
                        continue;
                    }

                    /* Topic title line:
                       - close any previous group
                       - open a new group
                       - write the title INSIDE
                       - keep groupOpen = true  ← so bullets go inside this group */
                    if (groupOpen) {
                        html += '</div>';
                        groupOpen = false;
                    }
                    html += '<div class="vw-group">' +
                        '<span class="vw-group-title">' + esc(t2) + '</span>';
                    groupOpen = true; /* intentionally NOT closed here */
                }

                if (groupOpen) html += '</div>';
                return html;
            }

            /* ════════════════════════════════════════════════════
               PART 2 RENDERER
               ─────────────────────────────────────────────────
               Raw format:
                 Describe the topic card      → vw-p2-title  (first plain line)
                 You will have to talk about… → vw-p2-instruction (next plain lines)
                 (blank line)
                 You should say:              → vw-should-say
                 * bullet                     → vw-bullet
                 and explain why…             → vw-and
               ─────────────────────────────────────────────────
               Everything from "You should say:" onwards lives
               inside ONE vw-p2-card that wraps the whole block.
               Plain lines after the title are instructions shown
               as a blue italic bar INSIDE the card.
            ════════════════════════════════════════════════════ */
            function renderP2(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';

                var lines = raw.trim().split('\n');
                var html = '';
                var cardOpen = false; /* vw-p2-card open? */
                var titleDone = false; /* first plain line consumed as title? */

                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();

                    /* blank line → close card if open, add spacer */
                    if (t === '') {
                        if (cardOpen) {
                            html += '</div>';
                            cardOpen = false;
                            titleDone = false;
                        }
                        html += '<div class="vw-spacer"></div>';
                        continue;
                    }

                    /* open card on first non-blank line if not already open */
                    if (!cardOpen) {
                        html += '<div class="vw-p2-card">';
                        cardOpen = true;
                        titleDone = false;
                    }

                    /* "You should say:" keyword */
                    if (t.toLowerCase() === 'you should say:') {
                        html += '<span class="vw-should-say">You should say:</span>';
                        continue;
                    }

                    /* "and …" line */
                    if (/^and\s/i.test(t)) {
                        html += '<span class="vw-and">' + esc(t) + '</span>';
                        continue;
                    }

                    /* bullet */
                    if (/^\*\s/.test(t)) {
                        html += '<div class="vw-bullet">' + esc(t.slice(2)) + '</div>';
                        continue;
                    }

                    /* plain text:
                       first occurrence  → card title (bold heading)
                       subsequent ones   → instruction (blue italic bar) */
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

            /* ════════════════════════════════════════════════════
               PART 3 RENDERER (unchanged — was already correct)
            ════════════════════════════════════════════════════ */
            function renderP3(raw) {
                if (!raw || !raw.trim()) return '<div class="sv-empty">No content.</div>';

                var lines = raw.trim().split('\n');
                var html = '';
                var hd = false;
                var groupOpen = false;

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

            /* Mount */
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
