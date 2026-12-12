@extends('master.master')
@section('title')
    {{ __('Writing Question List') }}
@endsection
<style>
    .part-badge.p1 {
        background: #e8f0fe;
        color: #1967d2;
    }

    .part-badge.p2 {
        background: #e6f4ea;
        color: #188038;
    }

    .batch-select-card {
        cursor: pointer;
        border: 1px solid #dee2e6;
        transition: all 0.2s ease;
    }

    .batch-select-card:hover {
        border-color: #0d6efd;
    }

    .batch-select-card.selected {
        border-color: #0d6efd;
        background-color: #f0f6ff;
    }
</style>
@section('content')
    <div class="pc-container">

        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
                                <li class="breadcrumb-item" aria-current="page">Writing Question List</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <!-- [ Main Content ] start -->
            <div class="row">
                <!-- [ sample-page ] start -->
                <div class="col-sm-12">
                    <div class="card table-card">
                        <div class="card-body">
                            <div class="text-end p-sm-4 pb-sm-2">
                                <a target="_blank" href="{{ route('writing_question_module.writing_question') }}"
                                    class="btn btn-primary">
                                    Add Writing Question
                                </a>
                            </div>
                            <div id="exampleModalLive" class="modal fade" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLiveLabel">Writing Batch</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <form id="registerForm" action="{{ route('batch_module.batch_update') }}"
                                            method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row" id="batchCardWrapper">
                                                    @foreach ($batch as $module)
                                                        <div class="col-md-6 mb-2">
                                                            <div class="card batch-select-card"
                                                                data-id="{{ $module->id }}">
                                                                <div class="card-body p-2 d-flex align-items-center">
                                                                    <input class="form-check-input me-2 batch-checkbox"
                                                                        type="checkbox" name="batch_id[]"
                                                                        value="{{ $module->id }}"
                                                                        id="batch_{{ $module->id }}">
                                                                    <label class="form-check-label mb-0 w-100"
                                                                        for="batch_{{ $module->id }}"
                                                                        style="cursor:pointer">
                                                                        {{ $module->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <input type="hidden" class="id" name="id">

                                                <span class="text-danger error-message" id="batchError"></span>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover tbl-product">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Day Name</th>
                                            <th>Batch Name</th>
                                            <th>Module Name</th>
                                            <th width="130" class="text-center">Parts</th>
                                            <th width="170" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($writing_question as $item)
                                            @php
                                                $day_name = DB::table('day_wise_modules')
                                                    ->where('day_wise_modules.id', $item->day_id)
                                                    ->first();

                                                $rawBatch = $item->batch_id;

                                                if (is_array($rawBatch)) {
                                                    $batchIds = $rawBatch;
                                                } elseif (is_string($rawBatch) && !empty($rawBatch)) {
                                                    $decoded = json_decode($rawBatch, true);
                                                    $batchIds =
                                                        json_last_error() === JSON_ERROR_NONE && is_array($decoded)
                                                            ? $decoded
                                                            : [];
                                                } else {
                                                    $batchIds = [];
                                                }

                                                $batch_names = DB::table('batches')
                                                    ->whereIn('batches.id', $batchIds)
                                                    ->get();

                                                $writing_name = DB::table('writting_modules')
                                                    ->where('writting_modules.id', $item->writing_module_id)
                                                    ->first();
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $day_name->day ?? '' }}</td>
                                                <td>
                                                    @forelse ($batch_names as $b)
                                                        <span class="badge bg-primary">{{ $b->name }}</span>
                                                    @empty
                                                        -
                                                    @endforelse
                                                </td>
                                                <td>{{ $writing_name->name ?? '' }}</td>

                                                <td class="text-center">
                                                    @if ($item->task1_instruction)
                                                        <span class="part-badge p1 me-1">T1</span>
                                                    @endif
                                                    @if ($item->task2_instruction)
                                                        <span class="part-badge p2 me-1">T2</span>
                                                    @endif

                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('writing_question_module.writing_question_view', ['id' => $item->id]) }}"
                                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                                        Question Details</a>
                                                    <a href="#" class="btn btn-sm btn-outline-primary edit"
                                                        data-bs-toggle="modal" data-bs-target="#exampleModalLive"
                                                        data-id="{{ $item->id }}"
                                                        data-batch-ids="{{ json_encode($batchIds) }}">
                                                        Update Batch
                                                    </a>
                                                    <a href="{{ route('writing_question_module.writing_question_delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-outline-danger">Delete</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                                    
                            {{-- ================= PAGINATION START ================= --}}
                            <div class="d-flex justify-content-between align-items-center mt-3 px-sm-4 flex-wrap gap-2">
                                <div class="text-muted small">
                                    Showing {{ $writing_question->firstItem() ?? 0 }} to
                                    {{ $writing_question->lastItem() ?? 0 }} of
                                    {{ $writing_question->total() }} entries
                                    @if (request('search'))
                                        for "<strong>{{ request('search') }}</strong>"
                                    @endif
                                </div>
                                <div>
                                    {{ $writing_question->onEachSide(1)->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                            {{-- ================= PAGINATION END ================= --}}
                        </div>
                    </div>
                </div>
                <!-- [ sample-page ] end -->
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // Card click toggles checkbox (checkbox/label nijei handle korbe, baki area click korle eta kaj korbe)
            $(document).on('click', '.batch-select-card', function(e) {
                if ($(e.target).is('input[type="checkbox"]') || $(e.target).is('label')) {
                    return;
                }
                const checkbox = $(this).find('.batch-checkbox');
                checkbox.prop('checked', !checkbox.prop('checked'));
                $(this).toggleClass('selected', checkbox.is(':checked'));
            });

            $(document).on('change', '.batch-checkbox', function() {
                $(this).closest('.batch-select-card').toggleClass('selected', $(this).is(':checked'));
            });

            // Edit button: set id + pre-check existing batches
            $(document).on('click', '.edit', function() {
                let id = $(this).data('id');
                let batchIds = $(this).data('batch-ids') || [];

                $('.id').val(id);

                $('.batch-checkbox').prop('checked', false);
                $('.batch-select-card').removeClass('selected');

                batchIds.forEach(function(bid) {
                    let checkbox = $('#batch_' + bid);
                    checkbox.prop('checked', true);
                    checkbox.closest('.batch-select-card').addClass('selected');
                });
            });

            $("#registerForm").submit(function(event) {
                event.preventDefault();
                $(".error-message").text("");

                let isValid = true;
                let checkedCount = $(".batch-checkbox:checked").length;

                if (checkedCount === 0) {
                    $("#batchError").text("Please select at least one batch.");
                    isValid = false;
                }

                if (isValid) {
                    this.submit();
                }
            });
        });
    </script>
@endsection
