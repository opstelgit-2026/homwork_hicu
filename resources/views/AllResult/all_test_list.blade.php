@extends('master.master')
@section('title')
    {{ __('Result List') }}
@endsection
@section('content')
    <style>
        .rl-wrap {
            --rl-primary: var(--bs-primary, #4680ff);
            --rl-primary-soft: rgba(70, 128, 255, .1);
            --rl-border: #e8ebf2;
            --rl-gray: #6b7280;
            --rl-text: #1f2430;
        }

        /* ---------- Toolbar panel ---------- */
        .rl-panel {
            border-bottom: 1px solid var(--rl-border);
            background: linear-gradient(180deg, #fbfcfe, #fff);
        }

        .rl-panel-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 20px 4px;
        }

        .rl-panel-ico {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            flex: 0 0 30px;
            background: var(--rl-primary-soft);
            color: var(--rl-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .rl-panel-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--rl-text);
        }

        .rl-panel-sub {
            font-size: 11.5px;
            color: var(--rl-gray);
        }

        .rl-panel-count {
            margin-left: auto;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--rl-primary);
            background: var(--rl-primary-soft);
            padding: 4px 11px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .rl-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-end;
            padding: 14px 20px 18px;
        }

        .rl-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
            position: relative;
        }

        .rl-field label {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--rl-gray);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .rl-field label svg {
            color: var(--rl-primary);
            width: 11px;
            height: 11px;
        }

        .rl-field .form-select,
        .rl-field .form-control {
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid var(--rl-border);
            font-size: 13px;
            min-width: 155px;
            background: #fff;
            transition: all .15s ease;
        }

        .rl-field .form-select:focus,
        .rl-field .form-control:focus {
            border-color: var(--rl-primary);
            box-shadow: 0 0 0 3px var(--rl-primary-soft);
        }

        .rl-field .form-select:hover,
        .rl-field .form-control:hover {
            border-color: #c7ccd8;
        }

        .rl-search {
            flex: 1 1 240px;
        }

        .rl-search-input-wrap {
            position: relative;
        }

        .rl-search-input-wrap svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--rl-gray);
            pointer-events: none;
        }

        .rl-search input {
            padding-left: 36px;
            width: 100%;
            min-width: 0;
        }

        .rl-divider {
            width: 1px;
            align-self: stretch;
            background: var(--rl-border);
            margin: 0 2px;
        }

        @media (max-width: 767px) {
            .rl-divider {
                display: none;
            }
        }

        .rl-toolbar-actions {
            display: flex;
            gap: 8px;
        }

        .rl-btn {
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all .15s ease;
        }

        .rl-btn-primary {
            background: var(--rl-primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(70, 128, 255, .25);
        }

        .rl-btn-primary:hover {
            filter: brightness(.95);
            color: #fff;
            transform: translateY(-1px);
        }

        .rl-btn-ghost {
            background: #fff;
            border-color: var(--rl-border);
            color: var(--rl-gray);
            text-decoration: none;
        }

        .rl-btn-ghost:hover {
            border-color: #d33;
            color: #d33;
        }

        /* ---------- Result count bar + removable filter chips ---------- */
        .rl-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 12px 20px;
        }

        .rl-meta-text {
            font-size: 12.5px;
            color: var(--rl-gray);
            white-space: nowrap;
        }

        .rl-meta-text strong {
            color: var(--rl-text);
        }

        .rl-active-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .rl-chip {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--rl-primary);
            background: var(--rl-primary-soft);
            padding: 5px 8px 5px 11px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rl-chip-x {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: rgba(70, 128, 255, .18);
            color: var(--rl-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 11px;
            line-height: 1;
            flex: 0 0 15px;
        }

        .rl-chip-x:hover {
            background: var(--rl-primary);
            color: #fff;
        }

        .rl-clear-all {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--rl-gray);
            text-decoration: none;
            border-bottom: 1px dashed var(--rl-gray);
        }

        .rl-clear-all:hover {
            color: #d33;
            border-color: #d33;
        }

        /* ---------- Table ---------- */
        .rl-table-wrap {
            padding: 14px 20px 6px;
        }

        .rl-table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--rl-gray);
            background: #fafbfd;
            border-bottom: 1px solid var(--rl-border);
            white-space: nowrap;
        }

        .rl-table tbody td {
            font-size: 13px;
            vertical-align: middle;
            color: var(--rl-text);
        }

        .rl-table tbody tr:hover td {
            background: #fafbff;
        }

        .rl-student {
            font-weight: 600;
        }

        .rl-student small {
            display: block;
            font-weight: 400;
            color: var(--rl-gray);
            font-size: 11.5px;
        }

        .rl-modules {
            font-size: 12px;
            color: var(--rl-gray);
            line-height: 1.7;
        }

        .rl-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .rl-actions .btn {
            font-size: 12px;
            padding: 5px 10px;
        }

        /* ---------- Pagination (professional pill style) ---------- */
        .rl-pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px;
            padding: 20px;
            border-top: 1px solid var(--rl-border);
            margin-top: 6px;
        }

        .rl-page-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 9px;
            border: 1px solid var(--rl-border);
            background: #fff;
            color: var(--rl-text);
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            text-decoration: none;
            transition: all .15s ease;
        }

        .rl-page-btn:hover:not(.is-disabled):not(.is-active) {
            border-color: var(--rl-primary);
            color: var(--rl-primary);
            background: var(--rl-primary-soft);
        }

        .rl-page-btn.is-active {
            background: var(--rl-primary);
            border-color: var(--rl-primary);
            color: #fff;
            cursor: default;
        }

        .rl-page-btn.is-disabled {
            color: #c7ccd8;
            background: #fafbfd;
            cursor: not-allowed;
            pointer-events: none;
        }

        .rl-page-btn.is-ellipsis {
            border: none;
            background: none;
            cursor: default;
            color: var(--rl-gray);
        }

        .rl-page-btn svg {
            flex: 0 0 auto;
            width: 14px;
            height: 14px;
        }
    </style>

    <div class="pc-container">
        <div class="pc-content rl-wrap">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
                                <li class="breadcrumb-item" aria-current="page">Result List</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <!-- [ Main Content ] start -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card table-card">

                        {{-- ===== Toolbar: search + filters ===== --}}
                        <form method="GET" action="{{ url()->current() }}" class="rl-toolbar" id="rlFilterForm">
                            <div class="rl-field rl-search">
                                <label>Search Student</label>
                                {{-- <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg> --}}
                                <input type="text" name="search" id="rlSearchInput" class="form-control form-control-sm"
                                    placeholder="Name or email then press Enter" value="{{ request('search') }}">
                            </div>

                            <div class="rl-field">
                                <label>Day</label>
                                <select name="day_id" class="form-select form-select-sm">
                                    <option value="">-- All Days --</option>
                                    @foreach ($days as $day)
                                        <option value="{{ $day->id }}"
                                            {{ request('day_id') == $day->id ? 'selected' : '' }}>
                                            {{ $day->day }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="rl-field">
                                <label>Batch</label>
                                <select name="batch_id" class="form-select form-select-sm">
                                    <option value="">-- All Batches --</option>
                                    @foreach ($batch as $b)
                                        <option value="{{ $b->id }}"
                                            {{ request('batch_id') == $b->id ? 'selected' : '' }}>
                                            {{ $b->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="rl-field">
                                <label>Date</label>
                                <input type="date" name="date" class="form-control form-control-sm"
                                    value="{{ request('date') }}">
                            </div>

                            <div class="rl-toolbar-actions">
                                <button type="submit" class="rl-btn rl-btn-primary">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <circle cx="11" cy="11" r="7" />
                                        <path d="M21 21l-4.3-4.3" />
                                    </svg>
                                    Filter
                                </button>
                                @if (request()->anyFilled(['search', 'day_id', 'batch_id', 'date']))
                                    <a href="{{ url()->current() }}" class="rl-btn rl-btn-ghost">Reset</a>
                                @endif
                            </div>
                        </form>
                        {{-- ===== Toolbar End ===== --}}

                        {{-- ===== Result meta + active filter chips ===== --}}
                        <div class="rl-meta">
                            <div class="rl-meta-text">
                                Showing <strong>{{ $result->firstItem() ?? 0 }}–{{ $result->lastItem() ?? 0 }}</strong>
                                of <strong>{{ $result->total() }}</strong> results
                            </div>

                            @if (request()->anyFilled(['search', 'day_id', 'batch_id', 'date']))
                                <div class="rl-active-filters">
                                    @if (request('search'))
                                        <span class="rl-chip">"{{ request('search') }}"</span>
                                    @endif
                                    @if (request('day_id'))
                                        <span
                                            class="rl-chip">{{ optional($days->firstWhere('id', request('day_id')))->day }}</span>
                                    @endif
                                    @if (request('batch_id'))
                                        <span
                                            class="rl-chip">{{ optional($batch->firstWhere('id', request('batch_id')))->name }}</span>
                                    @endif
                                    @if (request('date'))
                                        <span class="rl-chip">{{ request('date') }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        {{-- ===== Meta End ===== --}}

                        <div class="rl-table-wrap">
                            <div class="table-responsive">
                                <table class="table table-hover tbl-product rl-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Day No</th>
                                            <th>Batch</th>
                                            <th>Student Name & Email</th>
                                            <th>Complete Module</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($result as $item)
                                            @php
                                                $student = DB::table('users')->where('id', $item->student_id)->first();
                                                $batchItem = DB::table('batches')
                                                    ->where('id', $item->batch_id)
                                                    ->first();

                                                $hasListening = !empty($item->listening_id);
                                                $hasReading = !empty($item->reading_id);
                                                $hasWriting = !empty($item->writing_id);
                                                $hasSpeaking = !empty($item->speaking_id);
                                            @endphp
                                            <tr>
                                                <td class="text-muted">{{ $result->firstItem() + $loop->index }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($item->created_at)->timezone('Asia/Dhaka')->format('d M Y, g:i A') }}
                                                </td>
                                                <td>{{ $item->day_name ?? '' }}</td>
                                                <td>{{ $batchItem->name ?? '' }}</td>
                                                <td class="rl-student">
                                                    {{ $student->name ?? '' }}
                                                    <small>{{ $student->email ?? '' }}</small>
                                                </td>
                                                <td class="rl-modules">
                                                    @if ($hasListening)
                                                        {{ $item->listening_name ?? '' }}<br>
                                                    @endif
                                                    @if ($hasReading)
                                                        {{ $item->reading_name ?? '' }}<br>
                                                    @endif
                                                    @if ($hasWriting)
                                                        {{ $item->writing_name ?? '' }}<br>
                                                    @endif
                                                    @if ($hasSpeaking)
                                                        {{ $item->speaking_name ?? '' }}
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="rl-actions">
                                                        @if ($hasListening || $hasReading)
                                                            <a href="{{ route('day_wise_result.get_result', [
                                                                'day_id' => $item->day_id,
                                                                'student_id' => $item->student_id,
                                                                'listening_id' => $item->listening_id,
                                                                'reading_id' => $item->reading_id,
                                                                'writing_id' => $item->writing_id,
                                                            ]) }}"
                                                                target="_blank" class="btn btn-primary btn-sm">
                                                                Listening & Reading
                                                            </a>
                                                        @endif

                                                        @if ($hasWriting)
                                                            <a href="{{ route('writing_test.writing_test_result', [
                                                                'day_id' => $item->day_id,
                                                                'student_id' => $item->student_id,
                                                                'listening_id' => $item->listening_id,
                                                                'reading_id' => $item->reading_id,
                                                                'writing_id' => $item->writing_id,
                                                            ]) }}"
                                                                target="_blank" class="btn btn-primary btn-sm">
                                                                Writing Result
                                                            </a>
                                                        @endif

                                                        @if ($hasSpeaking)
                                                            <a href="{{ route('day_wise_result.speaking_result', [
                                                                'day_id' => $item->day_id,
                                                                'student_id' => $item->student_id,
                                                                'listening_id' => $item->listening_id,
                                                                'reading_id' => $item->reading_id,
                                                                'writing_id' => $item->writing_id,
                                                                'speaking_id' => $item->speaking_id,
                                                            ]) }}"
                                                                target="_blank" class="btn btn-primary btn-sm">
                                                                Speaking Result
                                                            </a>
                                                        @endif

                                                        @if (!$hasListening && !$hasReading && !$hasWriting && !$hasSpeaking)
                                                            <span class="text-muted small">কোনো মডিউল নেই</span>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    কোনো ফলাফল পাওয়া যায়নি।
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- ===== Pagination (fixed 50 per page, pill style) ===== --}}
                        @if ($result->hasPages())
                            <div class="rl-pagination-wrap">
                                <a href="{{ $result->onFirstPage() ? '#' : $result->previousPageUrl() }}"
                                    class="rl-page-btn {{ $result->onFirstPage() ? 'is-disabled' : '' }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M15 18l-6-6 6-6" />
                                    </svg>
                                    Prev
                                </a>

                                @php
                                    $rlStart = max(1, $result->currentPage() - 2);
                                    $rlEnd = min($result->lastPage(), $result->currentPage() + 2);
                                @endphp

                                @if ($rlStart > 1)
                                    <a href="{{ $result->url(1) }}" class="rl-page-btn">1</a>
                                    @if ($rlStart > 2)
                                        <span class="rl-page-btn is-ellipsis">...</span>
                                    @endif
                                @endif

                                @for ($rlPage = $rlStart; $rlPage <= $rlEnd; $rlPage++)
                                    <a href="{{ $result->url($rlPage) }}"
                                        class="rl-page-btn {{ $rlPage == $result->currentPage() ? 'is-active' : '' }}">
                                        {{ $rlPage }}
                                    </a>
                                @endfor

                                @if ($rlEnd < $result->lastPage())
                                    @if ($rlEnd < $result->lastPage() - 1)
                                        <span class="rl-page-btn is-ellipsis">...</span>
                                    @endif
                                    <a href="{{ $result->url($result->lastPage()) }}" class="rl-page-btn">
                                        {{ $result->lastPage() }}
                                    </a>
                                @endif

                                <a href="{{ $result->onLastPage() ? '#' : $result->nextPageUrl() }}"
                                    class="rl-page-btn {{ $result->onLastPage() ? 'is-disabled' : '' }}">
                                    Next
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 18l6-6-6-6" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                        {{-- ===== Pagination End ===== --}}

                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>

    <script>
        // সার্চ ইনপুট খালি করার সাথে সাথে অটো রিসেট/সাবমিট (Reset বাটনে ক্লিক করার দরকার নেই)
        (function() {
            var searchInput = document.getElementById('rlSearchInput');
            var form = document.getElementById('rlFilterForm');
            if (!searchInput || !form) return;

            var previousValue = searchInput.value;

            searchInput.addEventListener('input', function() {
                var currentValue = this.value;

                // আগে টেক্সট ছিল, এখন খালি হয়ে গেছে -> ফর্ম অটো সাবমিট
                if (currentValue.trim() === '' && previousValue.trim() !== '') {
                    form.submit();
                }

                previousValue = currentValue;
            });
        })();
    </script>
@endsection
