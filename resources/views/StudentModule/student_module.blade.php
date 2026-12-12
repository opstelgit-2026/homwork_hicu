{{-- @extends('master.master')
@section('title')
    {{ __('Student List') }}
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
                                <li class="breadcrumb-item" aria-current="page">Student List</li>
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
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#exampleModalLive">Add Student Enrollment</button>
                            </div>
                            <div id="exampleModalLive" class="modal fade" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLiveLabel">Create Student Enrollment
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>


                                        <form id="registerForm" action="{{ route('student_module.store') }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row">

                                                    <div class="col-lg-12">
                                                        <input type="text" class="form-control mt-2" name="student_name"
                                                            id="name" placeholder="Enter your student name" required>

                                                        <span class="text-danger error-message" id="nameError"></span>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <input type="text" class="form-control mt-2" name="email"
                                                            placeholder="Enter your student email">

                                                        @error('email')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror

                                                    </div>

                                                    <div class="col-lg-12">
                                                        <input type="text" class="form-control mt-2" name="phone_number"
                                                            placeholder="Enter your phone number">
                                                        @error('phone_number')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <select class="form-select mt-2" name="batch_name" required>
                                                            <option value="">Student Batch
                                                            </option>
                                                            @foreach ($student_batch as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ $item->name ?? '' }}
                                                                </option>
                                                            @endforeach


                                                        </select>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <select class="form-select mt-2" name="type_name" required>
                                                            <option value="">Type
                                                            </option>
                                                            @foreach ($module_type as $item)
                                                                <option value="{{ $item->name }}">
                                                                    {{ $item->name ?? '' }}
                                                                </option>
                                                            @endforeach


                                                        </select>
                                                    </div>


                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover tbl-product" id="pc-dt-simple">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Batch</th>
                                            <th>Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($enrolled_students as $item)
                                        @php
                                            $batch = DB::table('batches')->where('batches.id',$item->batch)->first();
                                        @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->exam_name }}</td>
                                                <td>{{ $item->student_email }}</td>
                                                <td>{{ $item->password }}</td>
                                                <td>{{ $batch->name ?? '' }}</td>
                                                <td>{{ $item->student_type }}</td>
                                                <td>
                                                    <a href="{{ route('student_module.destroy', ['id' => $item->student_id]) }}"
                                                        class="btn btn-primary">
                                                        Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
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
            $("#registerForm").submit(function(event) {
                event.preventDefault(); // Prevent form submission

                // Clear previous error messages
                $(".error-message").text("");

                let isValid = true;
                let name = $("#name").val();


                // Name validation
                if (name.trim() === "") {
                    $("#nameError").text("Exam ame  is required.");
                    isValid = false;
                }

                if (isValid) {
                    this.submit();
                }
            });
        });
    </script>
@endsection --}}
@extends('master.master')
@section('title')
    {{ __('Student List') }}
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
                                <li class="breadcrumb-item" aria-current="page">Student List</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <!-- [ flash messages ] start -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mx-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('import_errors'))
                <div class="alert alert-warning alert-dismissible fade show mx-3" role="alert">
                    <strong>Skipped rows:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach (session('import_errors') as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <!-- [ flash messages ] end -->

            <!-- [ Main Content ] start -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card table-card">
                        <div class="card-body">

                            <!-- [ action buttons ] -->
                            <div class="d-flex justify-content-end gap-2 p-sm-4 pb-sm-2">
                                <a href="{{ route('student_module.sample_csv') }}" class="btn btn-outline-secondary">
                                    <i class="ti ti-download"></i> Sample CSV
                                </a>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#importCsvModal">
                                    <i class="ti ti-file-import"></i> Import CSV
                                </button>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addStudentModal">
                                    <i class="ti ti-plus"></i> Add Student Enrollment
                                </button>
                            </div>


                            {{-- [ Batch Filter ] --}}
                            <div class="px-sm-4 pb-2">
                                <form method="GET" action="{{ url()->current() }}" class="row g-2 align-items-end">
                                    <div class="col-auto">
                                        <label class="form-label mb-1">Batch Filter</label>
                                        <select name="batch_id" class="form-select form-select-sm" style="min-width: 180px;">
                                            <option value="">-- All Batches --</option>
                                            @foreach ($student_batch as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ request('batch_id') == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-auto d-flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                        <a href="{{ url()->current() }}" class="btn btn-secondary btn-sm">Reset</a>
                                    </div>
                                </form>
                            </div>
                            <!-- [ Add Student Modal ] -->
                            <div id="addStudentModal" class="modal fade" tabindex="-1" role="dialog"
                                aria-labelledby="addStudentModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addStudentModalLabel">Create Student Enrollment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form id="registerForm" action="{{ route('student_module.store') }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <input type="text" class="form-control mt-2" name="student_name"
                                                            id="name" placeholder="Enter your student name" required>
                                                        <span class="text-danger error-message" id="nameError"></span>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <input type="text" class="form-control mt-2" name="email"
                                                            placeholder="Enter your student email">
                                                        @error('email')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <input type="text" class="form-control mt-2" name="phone_number"
                                                            placeholder="Enter your phone number(optional)">
                                                        @error('phone_number')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <select class="form-select mt-2" name="batch_name" required>
                                                            <option value="">Student Batch</option>
                                                            @foreach ($student_batch as $item)
                                                                <option value="{{ $item->id }}">{{ $item->name ?? '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <input type="password" class="form-control mt-2" name="password"
                                                            id="password" placeholder="Enter your password">
                                                        @error('password')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <input type="password" class="form-control mt-2"
                                                            id="confirm_password" placeholder="Confirm your password">
                                                        <span class="text-danger" id="passwordMatchError"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- [ Add Student Modal end ] -->

                            <!-- [ Import CSV Modal ] -->
                            <div id="importCsvModal" class="modal fade" tabindex="-1" role="dialog"
                                aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Import Students via CSV</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('student_module.import_csv') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="form-label">Batch Select করুন <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-select" name="batch_id" required>
                                                        <option value="">-- Batch Select করুন --</option>
                                                        @foreach ($student_batch as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">CSV File <span
                                                            class="text-danger">*</span></label>
                                                    <input type="file"
                                                        class="form-control @error('csv_file') is-invalid @enderror"
                                                        name="csv_file" accept=".csv">
                                                    @error('csv_file')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="mt-2">
                                                        <a href="{{ route('student_module.sample_csv') }}"
                                                            class="text-decoration-none small">
                                                            <i class="ti ti-download"></i> Sample CSV download করুন
                                                        </a>
                                                    </div>
                                                    <small class="text-muted">CSV columns: <code>student_name, email,
                                                            phone_number(optional), password</code></small>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">
                                                    <i class="ti ti-upload"></i> Import
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- [ Import CSV Modal end ] -->

                            <!-- [ table ] -->
                            <div class="table-responsive">
                                <table class="table table-hover tbl-product" id="pc-dt-simple">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Batch</th>

                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($enrolled_students as $item)
                                            @php
                                                $batch = DB::table('batches')->where('id', $item->batch)->first();
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->exam_name }}</td>
                                                <td>{{ $item->student_email }}</td>
                                                <td>{{ $item->password }}</td>
                                                <td>{{ $batch->name ?? '' }}</td>

                                                <td>
                                                    <a href="{{ route('student_module.destroy', ['id' => $item->student_id]) }}"
                                                        class="btn btn-danger btn-sm">
                                                        Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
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
            $("#registerForm").submit(function(event) {
                event.preventDefault();
                $(".error-message").text("");
                let isValid = true;
                let name = $("#name").val();
                if (name.trim() === "") {
                    $("#nameError").text("Exam name is required.");
                    isValid = false;
                }
                if (isValid) {
                    this.submit();
                }
            });
        });
    </script>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const errorSpan = document.getElementById('passwordMatchError');

            if (password !== confirmPassword) {
                e.preventDefault();
                errorSpan.textContent = 'Passwords do not match.';
            } else {
                errorSpan.textContent = '';
            }
        });

        // Real-time check
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const errorSpan = document.getElementById('passwordMatchError');

            if (this.value && this.value !== password) {
                errorSpan.textContent = 'Passwords do not match.';
            } else {
                errorSpan.textContent = '';
            }
        });
    </script>
@endsection
