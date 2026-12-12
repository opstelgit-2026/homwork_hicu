@extends('master.master')
@section('title')
    {{ __('Result List') }}
@endsection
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
                                <li class="breadcrumb-item" aria-current="page">
                                    <span style="color: red;">Delete Old Results (30 Days)</span>
                                </li>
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
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-hover tbl-product" id="pc-dt-simple">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name & Email</th>
                                            <th>Batch</th>
                                            <th>Day</th>
                                            <th>Complete Module</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($results as $item)
                                            @php
                                                $student = DB::table('users')->where('id', $item->student_id)->first();
                                                $batchItem = DB::table('batches')
                                                    ->where('id', $item->batch_id)
                                                    ->first();
                                            @endphp
                                            <tr id="row-{{ $item->id }}">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $student->name ?? '' }}
                                                    ({{ $student->email ?? '' }})
                                                </td>
                                                <td>{{ $batchItem->name ?? '' }}</td>
                                                <td>{{ $item->day_name }}</td>
                                                <td>
                                                    {{ $item->listening_name }}<br>
                                                    {{ $item->reading_name }}<br>
                                                    {{ $item->writing_name }}<br>
                                                    {{ $item->speaking_name }}
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
                                                <td>
                                                    <a href="{{ route('result.destroy', [
                                                        'day_id' => $item->day_id,
                                                        'batch_id' => $item->batch_id,
                                                        'student_id' => $item->student_id,
                                                        'listening_id' => $item->listening_id,
                                                        'reading_id' => $item->reading_id,
                                                        'writing_id' => $item->writing_id,
                                                        'speaking_id' => $item->speaking_id,
                                                    ]) }}"
                                                        class="btn btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this result?')">
                                                        Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted">No results found in last
                                                    30 days.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".btn-delete").on("click", function() {
                const id = $(this).data("id");
                const url = $(this).data("url");

                if (!confirm("Are you sure you want to delete this result?")) return;

                $.ajax({
                    url: url,
                    type: "GET",
                    success: function(response) {
                        $("#row-" + id).fadeOut(300, function() {
                            $(this).remove();
                        });
                    },
                    error: function() {
                        alert("Something went wrong. Please try again.");
                    }
                });
            });
        });
    </script>
@endsection
