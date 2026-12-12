@extends('master.master')
@section('title', 'Speaking Module List')

@section('content')
    <style>
        .sp-editor-wrap {
            border: 1.5px solid #d0d7e2;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
        }

        .sp-editor-wrap:focus-within {
            border-color: #4a90e2;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, .13);
        }

        .sp-toolbar {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 7px 10px;
            background: #f8fafc;
            border-bottom: 1px solid #e4eaf2;
            flex-wrap: wrap;
        }

        .sp-toolbar .sp-btn {
            font-size: 12px;
            font-weight: 500;
            padding: 3px 11px;
            border-radius: 4px;
            border: 1px solid #d0d7e2;
            background: #fff;
            color: #374151;
            cursor: pointer;
            line-height: 1.6;
            transition: background .15s;
        }

        .sp-toolbar .sp-btn:hover {
            background: #f0f4ff;
            border-color: #93b4f0;
            color: #1967d2;
        }

        .sp-toolbar .sp-divider {
            width: 1px;
            height: 18px;
            background: #e4eaf2;
            margin: 0 3px;
        }

        .sp-toolbar .sp-hint {
            margin-left: auto;
            font-size: 11px;
            color: #a0aec0;
        }

        .sp-ghost {
            color: #b8c4d0;
            font-style: italic;
            font-size: 15px;
            font-family: 'Courier New', Courier, monospace;
            line-height: 2;
            pointer-events: none;
            user-select: none;
            -webkit-user-select: none;
            border-bottom: 1.5px dashed #c8d5e8;
        }

        .sp-editor {
            display: block;
            width: 100%;
            min-height: 200px;
            max-height: 280px;
            overflow-y: auto;
            padding: 14px 16px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 15px;
            line-height: 2;
            color: #1e2a38 !important;
            outline: none;
            white-space: pre-wrap;
            word-break: break-word;
            box-sizing: border-box;
            background: #fff !important;
            border: none;
            resize: none;
            -webkit-text-fill-color: #1e2a38;
            caret-color: #1967d2;
        }

        .sp-preview {
            background: #f8fafc;
            border: 1.5px dashed #d0d7e2;
            border-radius: 8px;
            padding: 16px 20px;
            font-size: 14px;
            line-height: 2;
            min-height: 52px;
        }

        .sp-preview:empty::before {
            content: 'Preview will appear here as you type…';
            color: #c5cdd8;
            font-style: italic;
            font-size: 13px;
        }

        .pv-intro {
            display: block;
            color: #5f6d7e;
            font-style: italic;
            font-size: 13px;
            padding: 7px 12px;
            background: #f0f5ff;
            border-left: 3px solid #93b4f0;
            border-radius: 0 5px 5px 0;
            margin-bottom: 10px;
            line-height: 1.65;
        }

        .pv-example {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            background: #e2e8f0;
            color: #718096;
            padding: 2px 9px;
            border-radius: 4px;
            margin-bottom: 4px;
        }

        .pv-topic {
            display: block;
            font-weight: 700;
            font-size: 15px;
            color: #1a1a2e;
            margin-top: 8px;
            margin-bottom: 2px;
        }

        .pv-bullet {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 2px 0 2px 10px;
            color: #2d3748;
            font-size: 14px;
        }

        .pv-bullet::before {
            content: "›";
            color: #4a90e2;
            flex-shrink: 0;
            line-height: 2;
        }

        .pv-instruction {
            display: block;
            color: #5f6d7e;
            font-style: italic;
            font-size: 13px;
            padding: 7px 12px;
            background: #f0f5ff;
            border-left: 3px solid #93b4f0;
            border-radius: 0 5px 5px 0;
            margin-bottom: 10px;
            line-height: 1.65;
        }

        .pv-card {
            border: 1px solid #e0e7ff;
            border-radius: 8px;
            padding: 12px 16px;
            background: #fff;
            margin-bottom: 6px;
        }

        .pv-card-title {
            display: block;
            font-weight: 700;
            font-size: 15px;
            color: #1a1a2e;
            margin-bottom: 3px;
        }

        .pv-describe {
            display: block;
            color: #495057;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .pv-should-say {
            display: block;
            font-weight: 700;
            color: #4a90e2;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-top: 8px;
            margin-bottom: 5px;
        }

        .pv-and {
            display: block;
            color: #856404;
            font-style: italic;
            font-size: 14px;
            padding: 6px 12px;
            background: #fffbf0;
            border-left: 3px solid #ffc107;
            border-radius: 0 4px 4px 0;
            margin-top: 8px;
        }

        .pv-disc-header {
            display: block;
            font-weight: 700;
            font-size: 15px;
            color: #1a1a2e;
            margin-bottom: 5px;
        }

        .pv-disc-sub {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            background: #e2e8f0;
            color: #718096;
            padding: 2px 9px;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .pv-group-title {
            display: block;
            font-weight: 700;
            color: #1a1a2e;
            font-size: 14px;
            padding: 5px 12px;
            background: #f0f5ff;
            border-radius: 5px;
            margin-top: 12px;
            margin-bottom: 4px;
        }

        #createModal .modal-body {
            overflow-y: auto !important;
            max-height: calc(100vh - 200px);
            padding: 22px 26px 28px;
        }

        .nav-tabs .nav-link {
            font-size: 13px;
            font-weight: 500;
            color: #6c757d;
        }

        .nav-tabs .nav-link.active {
            color: #0d6efd;
            font-weight: 600;
        }

        .tab-panel-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #a0aec0;
            margin-bottom: 10px;
            display: block;
        }

        .char-counter {
            font-size: 11px;
            color: #b0bec9;
            text-align: right;
            margin-top: 4px;
        }

        .part-badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .part-badge.p1 {
            background: #e8f0fe;
            color: #1967d2;
        }

        .part-badge.p2 {
            background: #e6f4ea;
            color: #188038;
        }

        .part-badge.p3 {
            background: #fef7e0;
            color: #b06000;
        }

        #viewModal .modal-body {
            padding: 0 !important;
            background: #f4f7fb;
        }

        .vw-part {
            padding: 22px 26px 18px;
            border-bottom: 1px solid #e4eaf2;
            background: #fff;
            margin-bottom: 8px;
        }

        .vw-part:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .vw-part-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .vw-part-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .vw-part-num.p1 {
            background: #1967d2;
        }

        .vw-part-num.p2 {
            background: #188038;
        }

        .vw-part-num.p3 {
            background: #b06000;
        }

        .vw-part-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .vw-part-title.p1 {
            color: #1967d2;
        }

        .vw-part-title.p2 {
            color: #188038;
        }

        .vw-part-title.p3 {
            color: #b06000;
        }

        .vw-bullet {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 3px 0 3px 10px;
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

        .vw-disc-header {
            display: block;
            font-weight: 700;
            font-size: 15px;
            color: #1a1a2e;
            margin-bottom: 6px;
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

        .vw-spacer {
            height: 8px;
        }

        #spToast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: #198754;
            color: #fff;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .15);
        }
    </style>

    <div class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item">Dashboard</li>
                        <li class="breadcrumb-item active">Speaking Module</li>
                    </ul>
                </div>
            </div>

            @if (session('success'))
                <div id="spToast">&#10003; {{ session('success') }}</div>
                <script>
                    setTimeout(function() {
                        var e = document.getElementById('spToast');
                        if (e) e.remove();
                    }, 3000);
                </script>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between py-3">
                            <h5 class="mb-0">Speaking Module List</h5>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                                + Add Speaking Questions Module
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="pc-dt-simple">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">#</th>
                                            <th>Day Name</th>
                                            <th>Module Name</th>
                                            <th width="130" class="text-center">Parts</th>
                                            <th width="170" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($speaking_modules_question as $item)
                                            @php
                                                $day_name = DB::table('day_wise_modules')
                                                    ->where('day_wise_modules.id', $item->day_id)
                                                    ->first();
                                                $speaking_name = DB::table('speaking_modules')
                                                    ->where('speaking_modules.id', $item->speaking_module_id)
                                                    ->first();
                                            @endphp
                                            <tr>
                                                <td class="text-muted">{{ $loop->iteration }}</td>
                                                <td><span class="fw-semibold">{{ $day_name->day ?? '' }}</span></td>
                                                <td><span class="fw-semibold">{{ $speaking_name->name ?? '' }}</span></td>
                                                <td class="text-center">
                                                    @if ($item->part1_questions)
                                                        <span class="part-badge p1 me-1">P1</span>
                                                    @endif
                                                    @if ($item->part2_questions)
                                                        <span class="part-badge p2 me-1">P2</span>
                                                    @endif
                                                    @if ($item->part3_questions)
                                                        <span class="part-badge p3">P3</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('speaking_module.speaking_question_view', ['id' => $item->id]) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-primary">Click View
                                                        Question Details</a>
                                                         <a href="{{ route('speaking_module.speaking_question_delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-outline-danger">Delete</a>
                                                </td>
                                                
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-5">No modules yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CREATE MODAL --}}
    <div id="createModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0">Create Speaking Module</h5>
                        <small class="text-muted">Write Part 1, Part 2 and Part 3 content</small>
                    </div>
                    <button type="button" class="btn-close position-absolute top-0 end-0 mt-3 me-3"
                        data-bs-dismiss="modal"></button>
                </div>
                <form id="speakingForm" action="{{ route('speaking_module.store_speaking_question') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Select Home Work day <span class="text-danger">*</span>
                            </label>

                            <select class="form-control" name="day_id" id="mod_name" style="font-size:15px;" required>
                                <option value="">Select HomeWork Day</option>
                                @foreach ($day_wise_module as $item)
                                    <option value="{{ $item->id }}">{{ $item->day }}</option>
                                @endforeach


                            </select>

                            <div class="text-danger small mt-1" id="nameErr"></div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Select Speaking Module <span class="text-danger">*</span>
                            </label>

                            <select class="form-control" name="speaking_module_id" id="mod_name" style="font-size:15px;">
                                <option value="">Select Speaking Module</option>
                                @foreach ($speaking_modules as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>

                            <div class="text-danger small mt-1" id="nameErr"></div>
                        </div>

                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tp1" type="button">
                                    <span class="badge bg-primary me-1" style="font-size:10px;">1</span>Part 1
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tp2" type="button">
                                    <span class="badge bg-success me-1" style="font-size:10px;">2</span>Part 2
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tp3" type="button">
                                    <span class="badge bg-warning text-dark me-1" style="font-size:10px;">3</span>Part 3
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content border border-top-0 rounded-bottom bg-white p-3">

                            {{-- PART 1 --}}
                            <div class="tab-pane fade show active" id="tp1">
                                <span class="tab-panel-label">Part 1 — Introduction &amp; Interview</span>
                                <div class="d-flex gap-2 mb-3 flex-wrap" style="font-size:12px; color:#6c757d;">
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">Line 1: <code>The
                                            examiner asks…</code></span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">Line 2:
                                        <code>EXAMPLE</code></span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">Line 3: Topic
                                        name</span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;"><code>* Question?
                                            [Why?]</code></span>
                                </div>
                                <div class="sp-editor-wrap">
                                    <div class="sp-toolbar">
                                        <button type="button" class="sp-btn" onclick="addExample('e1')">+
                                            EXAMPLE</button>
                                        <div class="sp-divider"></div>
                                        <button type="button" class="sp-btn" onclick="addTopic('e1')">+ Topic</button>
                                        <button type="button" class="sp-btn" onclick="addBullet('e1')">* Bullet</button>
                                        <span class="sp-hint">Click button → ghost text appears → type to replace</span>
                                    </div>
                                    <textarea id="e1" class="sp-editor" spellcheck="false" autocomplete="off" autocorrect="off"
                                        autocapitalize="off" data-part="1"></textarea>
                                </div>
                                <div class="char-counter"><span id="c1">0</span> chars</div>
                                <textarea name="part1_questions" id="h1" class="d-none"></textarea>
                                <div class="mt-3">
                                    <div class="tab-panel-label" style="margin-bottom:6px;">Preview</div>
                                    <div id="pv1" class="sp-preview"></div>
                                </div>
                            </div>

                            {{-- PART 2 --}}
                            <div class="tab-pane fade" id="tp2">
                                <span class="tab-panel-label">Part 2 — Individual Long Turn</span>
                                <div class="d-flex gap-2 mb-3 flex-wrap" style="font-size:12px; color:#6c757d;">
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">Instruction
                                        text</span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">(blank
                                        line)</span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">Card title</span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;"><code>You should
                                            say:</code></span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;"><code>*
                                            bullets</code></span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;"><code>and
                                            explain…</code></span>
                                </div>
                                <div class="sp-editor-wrap">
                                    <div class="sp-toolbar">
                                        <button type="button" class="sp-btn" onclick="addInstruction('e2')">+
                                            Instruction</button>
                                        <div class="sp-divider"></div>
                                        <button type="button" class="sp-btn" onclick="addYouShouldSay('e2')">+ You
                                            should say</button>
                                        <button type="button" class="sp-btn" onclick="addBullet('e2')">* Bullet</button>
                                        <button type="button" class="sp-btn" onclick="addExplain('e2')">+ and
                                            explain</button>
                                        <span class="sp-hint">Click button → ghost text → type to replace</span>
                                    </div>
                                    <textarea id="e2" class="sp-editor" spellcheck="false" autocomplete="off" autocorrect="off"
                                        autocapitalize="off" data-part="2"></textarea>
                                </div>
                                <div class="char-counter"><span id="c2">0</span> chars</div>
                                <textarea name="part2_questions" id="h2" class="d-none"></textarea>
                                <div class="mt-3">
                                    <div class="tab-panel-label" style="margin-bottom:6px;">Preview</div>
                                    <div id="pv2" class="sp-preview"></div>
                                </div>
                            </div>

                            {{-- PART 3 --}}
                            <div class="tab-pane fade" id="tp3">
                                <span class="tab-panel-label">Part 3 — Two-way Discussion</span>
                                <div class="d-flex gap-2 mb-3 flex-wrap" style="font-size:12px; color:#6c757d;">
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;"><code>Discussion
                                            topics:</code></span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">Subtitle (with
                                        &amp;)</span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;">Group title</span>
                                    <span style="background:#f0f5ff;border-radius:4px;padding:3px 10px;"><code>*
                                            Question?</code></span>
                                </div>
                                <div class="sp-editor-wrap">
                                    <div class="sp-toolbar">
                                        <button type="button" class="sp-btn" onclick="addDiscHeader('e3')">+
                                            Header</button>
                                        <div class="sp-divider"></div>
                                        <button type="button" class="sp-btn" onclick="addSubtitle('e3')">+
                                            Subtitle</button>
                                        <button type="button" class="sp-btn" onclick="addGroup('e3')">+ Group</button>
                                        <button type="button" class="sp-btn" onclick="addBullet('e3')">* Bullet</button>
                                        <span class="sp-hint">Click button → ghost text → type to replace</span>
                                    </div>
                                    <textarea id="e3" class="sp-editor" spellcheck="false" autocomplete="off" autocorrect="off"
                                        autocapitalize="off" data-part="3"></textarea>
                                </div>
                                <div class="char-counter"><span id="c3">0</span> chars</div>
                                <textarea name="part3_questions" id="h3" class="d-none"></textarea>
                                <div class="mt-3">
                                    <div class="tab-panel-label" style="margin-bottom:6px;">Preview</div>
                                    <div id="pv3" class="sp-preview"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer" style="padding:5px;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Save Module</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- VIEW MODAL --}}
    <div id="viewModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="viewBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            'use strict';

            /* ════════════════════════════════════════════════════
               GHOST PLACEHOLDER SYSTEM
            ════════════════════════════════════════════════════ */
            /* insertGhost — simplified: just insert the realPrefix and put cursor at end.
               No ghost text needed. User types directly after the prefix. */
            function insertGhost(eId, ghostText, realPrefix) {
                var ed = document.getElementById(eId);
                var val = ed.value;
                var hasContent = val.replace(/[\n\r]/g, '').trim().length > 0;
                if (hasContent && !val.endsWith('\n')) val += '\n';
                /* Insert only the realPrefix (if any), cursor goes to end */
                ed.value = val + (realPrefix || '');
                ed.focus();
                ed.setSelectionRange(ed.value.length, ed.value.length);
                ed.dispatchEvent(new Event('input'));
            }


            /* ════════════════════════════════════════════════════
               TOOLBAR ACTIONS
            ════════════════════════════════════════════════════ */
            function insertLine(eId, text) {
                var ed = document.getElementById(eId);
                var val = ed.value;
                var hasContent = val.replace(/[\n\r]/g, '').trim().length > 0;
                var prefix = hasContent && !val.endsWith('\n') ? '\n' : '';
                ed.value = val + prefix + text;
                ed.focus();
                ed.setSelectionRange(ed.value.length, ed.value.length);
                ed.dispatchEvent(new Event('input'));
            }

            window.addExample = function(eId) {
                insertLine(eId, 'EXAMPLE\n');
            };
            window.addTopic = function(eId) {
                insertGhost(eId, 'Topic Title', '');
            };
            window.addInstruction = function(eId) {
                insertGhost(eId,
                    'You will have to talk about the topic for one to two minutes. You have one minute to think about what you are going to say. You can make some notes to help you if you wish.',
                    '');
            };
            window.addYouShouldSay = function(eId) {
                insertLine(eId, 'You should say:\n');
            };
            window.addExplain = function(eId) {
                insertGhost(eId, 'and explain …', 'and explain ');
            };
            window.addDiscHeader = function(eId) {
                insertLine(eId, 'Discussion topics:\n');
            };
            window.addSubtitle = function(eId) {
                insertGhost(eId, 'Topic A & Topic B', '');
            };
            window.addGroup = function(eId) {
                insertGhost(eId, 'Group Title', '');
            };
            window.addBullet = function(eId) {
                insertLine(eId, '* ');
            };

            /* ════════════════════════════════════════════════════
               UTILITIES
            ════════════════════════════════════════════════════ */
            function esc(s) {
                return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }

            function getEditorText(eId) {
                return document.getElementById(eId).value.trim();
            }

            function sync(eId, hId, cId) {
                var val = getEditorText(eId);
                document.getElementById(hId).value = val;
                document.getElementById(cId).textContent = val.length;
            }

            /* ════════════════════════════════════════════════════
               BIND EDITOR — textarea version
               selectionStart/End gives exact caret position,
               no Range API needed, Enter works on first bullet.
            ════════════════════════════════════════════════════ */
            function bindEditor(eId, hId, cId, renderFn) {
                var ed = document.getElementById(eId);

                ed.addEventListener('keydown', function(e) {
                    if (e.key !== 'Enter') return;
                    e.preventDefault();

                    var start = ed.selectionStart;
                    var val = ed.value;

                    /* Current line = text from last \n before caret up to caret */
                    var lineStart = val.lastIndexOf('\n', start - 1) + 1;
                    var lineText = val.substring(lineStart, start);
                    var isBullet = /^\* /.test(lineText);

                    var newVal, newPos;
                    if (isBullet) {
                        if (lineText.slice(2).trim() === '') {
                            /* Empty bullet → remove "* " → plain newline */
                            newVal = val.substring(0, lineStart) + '\n' + val.substring(start);
                            newPos = lineStart + 1;
                        } else {
                            /* Has content → next bullet */
                            newVal = val.substring(0, start) + '\n* ' + val.substring(start);
                            newPos = start + 3;
                        }
                    } else {
                        newVal = val.substring(0, start) + '\n' + val.substring(start);
                        newPos = start + 1;
                    }

                    ed.value = newVal;
                    ed.setSelectionRange(newPos, newPos);
                    ed.dispatchEvent(new Event('input'));
                });

                ed.addEventListener('input', function() {
                    sync(eId, hId, cId);
                    renderFn();
                });
            }

            /* ════════════════════════════════════════════════════
               RENDERERS
            ════════════════════════════════════════════════════ */
            function mkP1(raw) {
                if (!raw || !raw.trim()) return '';
                var lines = raw.trim().split('\n'),
                    html = '',
                    intro = [],
                    start = 0;
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === 'EXAMPLE' || /^\*\s/.test(t)) {
                        start = i;
                        break;
                    }
                    if (t !== '') intro.push(t);
                    start = i + 1;
                }
                if (intro.length) html += '<span class="pv-intro">' + esc(intro.join(' ')) + '</span>';
                for (var j = start; j < lines.length; j++) {
                    var t2 = lines[j].trim();
                    if (t2 === '') {
                        html += '<div style="height:6px"></div>';
                        continue;
                    }
                    if (t2 === 'EXAMPLE') {
                        html += '<span class="pv-example">Example</span><br>';
                        continue;
                    }
                    if (/^\*\s/.test(t2)) {
                        html += '<div class="pv-bullet">' + esc(t2.slice(2)) + '</div>';
                        continue;
                    }
                    html += '<span class="pv-topic">' + esc(t2) + '</span>';
                }
                return html;
            }

            function mkP2(raw) {
                if (!raw || !raw.trim()) return '';
                var lines = raw.trim().split('\n'),
                    html = '';
                var cardOpen = false,
                    hasTitle = false;
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === '') {
                        if (cardOpen) {
                            html += '</div>';
                            cardOpen = false;
                            hasTitle = false;
                        }
                        html += '<div style="height:6px"></div>';
                        continue;
                    }
                    if (!cardOpen) {
                        html += '<div class="pv-card">';
                        cardOpen = true;
                    }
                    if (t.toLowerCase() === 'you should say:') {
                        html += '<span class="pv-should-say">You should say:</span>';
                        continue;
                    }
                    if (/^and\s/i.test(t)) {
                        html += '<span class="pv-and">' + esc(t) + '</span>';
                        continue;
                    }
                    if (/^\*\s/.test(t)) {
                        html += '<div class="pv-bullet">' + esc(t.slice(2)) + '</div>';
                        continue;
                    }
                    if (!hasTitle) {
                        html += '<span class="pv-card-title">' + esc(t) + '</span>';
                        hasTitle = true;
                    } else {
                        html += '<span class="pv-describe">' + esc(t) + '</span>';
                    }
                }
                if (cardOpen) html += '</div>';
                return html;
            }

            function mkP3(raw) {
                if (!raw || !raw.trim()) return '';
                var lines = raw.trim().split('\n'),
                    html = '',
                    hd = false,
                    go = false;
                for (var i = 0; i < lines.length; i++) {
                    var t = lines[i].trim();
                    if (t === '') {
                        if (go) {
                            html += '</div>';
                            go = false;
                        }
                        html += '<div style="height:6px"></div>';
                        continue;
                    }
                    if (!hd && t.toLowerCase().startsWith('discussion topics')) {
                        html += '<span class="pv-disc-header">' + esc(t) + '</span>';
                        hd = true;
                        continue;
                    }
                    if (t.indexOf('&') !== -1 && !/^\*/.test(t) && t.length < 120) {
                        if (go) {
                            html += '</div>';
                            go = false;
                        }
                        html += '<span class="pv-disc-sub">' + esc(t) + '</span>';
                        continue;
                    }
                    if (/^\*\s/.test(t)) {
                        html += '<div class="pv-bullet">' + esc(t.slice(2)) + '</div>';
                        continue;
                    }
                    if (go) {
                        html += '</div>';
                        go = false;
                    }
                    html += '<div><span class="pv-group-title">' + esc(t) + '</span>';
                    go = true;
                }
                if (go) html += '</div>';
                return html;
            }

            function rP1() {
                document.getElementById('pv1').innerHTML = mkP1(getEditorText('e1'));
            }

            function rP2() {
                document.getElementById('pv2').innerHTML = mkP2(getEditorText('e2'));
            }

            function rP3() {
                document.getElementById('pv3').innerHTML = mkP3(getEditorText('e3'));
            }

            bindEditor('e1', 'h1', 'c1', rP1);
            bindEditor('e2', 'h2', 'c2', rP2);
            bindEditor('e3', 'h3', 'c3', rP3);

            /* ════════════════════════════════════════════════════
               FORM SUBMIT & RESET
            ════════════════════════════════════════════════════ */
            document.getElementById('speakingForm').addEventListener('submit', function(e) {
                sync('e1', 'h1', 'c1');
                sync('e2', 'h2', 'c2');
                sync('e3', 'h3', 'c3');
                if (!document.getElementById('mod_name').value.trim()) {
                    e.preventDefault();
                    document.getElementById('nameErr').textContent = 'Please Select a option is required.';
                    return;
                }
                document.getElementById('nameErr').textContent = '';
            });

            document.getElementById('createModal').addEventListener('hidden.bs.modal', function() {
                document.getElementById('mod_name').value = '';
                document.getElementById('nameErr').textContent = '';
                ['e1', 'e2', 'e3'].forEach(function(id) {
                    document.getElementById(id).value = '';
                });
                ['h1', 'h2', 'h3'].forEach(function(id) {
                    document.getElementById(id).value = '';
                });
                ['c1', 'c2', 'c3'].forEach(function(id) {
                    document.getElementById(id).textContent = '0';
                });
                ['pv1', 'pv2', 'pv3'].forEach(function(id) {
                    document.getElementById(id).innerHTML = '';
                });
            });

            /* ════════════════════════════════════════════════════
               NORMALIZE — fixes DB data (no newlines stored)
            ════════════════════════════════════════════════════ */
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

            /* ════════════════════════════════════════════════════
               VIEW MODAL RENDERERS
            ════════════════════════════════════════════════════ */
            function vwP1(raw) {
                raw = normalize(raw);
                if (!raw) return '';
                var lines = raw.split('\n'),
                    html = '',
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
                    /* Topic line — open new group, keep open for bullets */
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

            function vwP2(raw) {
                raw = normalize(raw);
                if (!raw) return '';
                var lines = raw.split('\n'),
                    html = '',
                    headerDone = false,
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
                    if (t.toLowerCase() === 'you should say:') {
                        if (!groupOpen) {
                            html += '<div class="vw-group">';
                            groupOpen = true;
                        }
                        html += '<span class="vw-should-say">You should say:</span>';
                        continue;
                    }
                    if (/^and\s/i.test(t)) {
                        if (!groupOpen) {
                            html += '<div class="vw-group">';
                            groupOpen = true;
                        }
                        html += '<span class="vw-and">' + esc(t) + '</span>';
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
                    if (!headerDone) {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html += '<span class="vw-disc-header">' + esc(t) + '</span>';
                        headerDone = true;
                    } else {
                        if (groupOpen) {
                            html += '</div>';
                            groupOpen = false;
                        }
                        html +=
                            '<div class="vw-group"><span class="vw-group-title" style="font-weight:400;font-style:italic;color:#5f6d7e;">' +
                            esc(t) + '</span>';
                        groupOpen = true;
                    }
                }
                if (groupOpen) html += '</div>';
                return html;
            }

            function vwP3(raw) {
                raw = normalize(raw);
                if (!raw) return '';
                var lines = raw.split('\n'),
                    html = '',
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

            window.openView = function(name, p1, p2, p3) {
                document.getElementById('viewTitle').textContent = name;
                var html = '';
                if (p1) html +=
                    '<div class="vw-part"><div class="vw-part-header"><span class="vw-part-num p1">1</span><span class="vw-part-title p1">Part 1 — Introduction &amp; Interview</span></div>' +
                    vwP1(p1) + '</div>';
                if (p2) html +=
                    '<div class="vw-part"><div class="vw-part-header"><span class="vw-part-num p2">2</span><span class="vw-part-title p2">Part 2 — Individual Long Turn</span></div>' +
                    vwP2(p2) + '</div>';
                if (p3) html +=
                    '<div class="vw-part"><div class="vw-part-header"><span class="vw-part-num p3">3</span><span class="vw-part-title p3">Part 3 — Two-way Discussion</span></div>' +
                    vwP3(p3) + '</div>';
                if (!html) html = '<p class="text-center text-muted py-4">No questions added.</p>';
                document.getElementById('viewBody').innerHTML = html;
                new bootstrap.Modal(document.getElementById('viewModal')).show();
            };

        })();
    </script>
@endsection
