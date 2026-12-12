@extends('master.master')
@section('title')
    {{ __('Teacher List') }}
@endsection
@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
                                <li class="breadcrumb-item" aria-current="page">Teacher List</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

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

            <div class="row">
                <div class="col-sm-12">
                    <div class="card table-card">
                        <div class="card-body">

                            <div class="d-flex justify-content-end gap-2 p-sm-4 pb-sm-2">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addTeacherModal">
                                    <i class="ti ti-plus"></i> Add Teacher
                                </button>
                            </div>

                            <!-- [ Add Modal ] -->
                            <div id="addTeacherModal" class="modal fade" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Teacher</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form id="addTeacherForm" action="{{ route('teacher_module.store') }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row g-2">
                                                    <div class="col-12">
                                                        <input type="text" class="form-control" name="teacher_name"
                                                            placeholder="Teacher name" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <input type="email" class="form-control" name="email"
                                                            placeholder="Teacher email" required>
                                                    </div>
                                                    {{-- <div class="col-12">
                                                        <input type="text" class="form-control" name="mobile"
                                                            placeholder="Phone number" required>
                                                    </div> --}}
                                                  
                                                    <div class="col-12">
                                                        <label class="form-label mb-1">Assign Batches</label>
                                                        <div id="addBatchGroup"
                                                            style="display:flex;flex-wrap:wrap;gap:8px;padding:10px;border:1px solid #dee2e6;border-radius:8px;max-height:160px;overflow-y:auto;">
                                                            @foreach ($batches as $batch)
                                                                <label class="batch-card-label" style="cursor:pointer;">
                                                                    <input type="checkbox" name="batch_ids[]"
                                                                        value="{{ $batch->id }}"
                                                                        class="batch-checkbox d-none add-batch-check">
                                                                    <span class="batch-card-item">{{ $batch->name }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                        <span class="text-danger d-none" id="addBatchError">কমপক্ষে একটি batch select করুন।</span>
                                                    </div>
                                                    <div class="col-12">
                                                        <input type="password" class="form-control" name="password"
                                                            id="addPassword" placeholder="Password" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <input type="password" class="form-control"
                                                            id="addConfirmPassword" placeholder="Confirm password" required>
                                                        <span class="text-danger" id="addPasswordMatchError"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- [ /Add Modal ] -->

                            <!-- [ Edit Modal ] -->
                            <div id="editTeacherModal" class="modal fade" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Teacher</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form id="editTeacherForm" action="" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <input type="hidden" id="editTeacherId">
                                                <div class="row g-2">
                                                    <div class="col-12">
                                                        <input type="text" class="form-control" name="teacher_name"
                                                            id="editName" placeholder="Teacher name" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <input type="email" class="form-control" name="email"
                                                            id="editEmail" placeholder="Teacher email" required>
                                                    </div>
                                                    {{-- <div class="col-12">
                                                        <input type="text" class="form-control" name="mobile"
                                                            id="editPhone" placeholder="Phone number" required>
                                                    </div> --}}
                                                   
                                                    <div class="col-12">
                                                        <label class="form-label mb-1">Assign Batches</label>
                                                        <div id="editBatchGroup"
                                                            style="display:flex;flex-wrap:wrap;gap:8px;padding:10px;border:1px solid #dee2e6;border-radius:8px;max-height:160px;overflow-y:auto;">
                                                            @foreach ($batches as $batch)
                                                                <label class="batch-card-label" style="cursor:pointer;">
                                                                    <input type="checkbox" name="batch_ids[]"
                                                                        value="{{ $batch->id }}"
                                                                        class="batch-checkbox d-none edit-batch-check">
                                                                    <span class="batch-card-item">{{ $batch->name }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                        <span class="text-danger d-none" id="editBatchError">কমপক্ষে একটি batch select করুন।</span>
                                                    </div>
                                                    <div class="col-12">
                                                        <input type="password" class="form-control" name="password"
                                                            id="editPassword" placeholder="New password (leave blank to keep)">
                                                    </div>
                                                    <div class="col-12">
                                                        <input type="password" class="form-control"
                                                            id="editConfirmPassword" placeholder="Confirm new password">
                                                        <span class="text-danger" id="editPasswordMatchError"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- [ /Edit Modal ] -->

                            <!-- [ Delete Modal ] -->
                            <div id="deleteTeacherModal" class="modal fade" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Confirm Delete</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete <strong id="deleteTeacherName"></strong>?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form id="deleteTeacherForm" action="" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ /Delete Modal ] -->

                            <!-- [ Table ] -->
                            <div class="table-responsive">
                                <table class="table table-hover" id="pc-dt-simple">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            {{-- <th>Phone</th> --}}
                                          
                                            <th>Password</th>
                                            <th>Batches</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($teachers as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->teacher_name }}</td>
                                                <td>{{ $item->teacher_email }}</td>
                                                {{-- <td>{{ $item->teacher_phone }}</td> --}}
                                                
                                                <td>{{ $item->password }}</td>
                                                <td>
                                                    @foreach ($item->batches as $batch)
                                                        <span class="badge bg-primary me-1">{{ $batch->name }}</span>
                                                    @endforeach
                                                </td>
                                                <td class="d-flex gap-1">
                                                    <button type="button" class="btn btn-warning btn-sm btn-edit"
                                                        data-id="{{ $item->id }}"
                                                        data-name="{{ $item->teacher_name }}"
                                                        data-email="{{ $item->teacher_email }}"
                                                        data-phone="{{ $item->teacher_phone }}"
                                                        data-type="{{ $item->teacher_type }}"
                                                        data-batches="{{ $item->batches->pluck('id')->toJson() }}"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editTeacherModal">
                                                        Edit
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm btn-delete"
                                                        data-id="{{ $item->id }}"
                                                        data-name="{{ $item->teacher_name }}"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteTeacherModal">
                                                        Delete
                                                    </button>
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
        </div>
    </div>

    <style>
        .batch-card-item {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            border: 1.5px solid #dee2e6;
            font-size: 13px;
            background: #fff;
            color: #333;
            transition: all .15s;
            user-select: none;
        }
        .batch-card-item:hover {
            border-color: #0d6efd;
            color: #0d6efd;
        }
        .batch-checkbox:checked + .batch-card-item {
            background: #0d6efd !important;
            color: #fff !important;
            border-color: #0d6efd !important;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {

            // Card click toggle
            $(document).on('click', '.batch-card-label', function () {
                const checkbox = $(this).find('.batch-checkbox');
                checkbox.prop('checked', !checkbox.prop('checked'));
            });

            // Add: batch validation + password match
            $('#addTeacherForm').on('submit', function (e) {
                let valid = true;
                if ($('#addBatchGroup .batch-checkbox:checked').length === 0) {
                    $('#addBatchError').removeClass('d-none');
                    valid = false;
                } else {
                    $('#addBatchError').addClass('d-none');
                }
                if ($('#addPassword').val() !== $('#addConfirmPassword').val()) {
                    $('#addPasswordMatchError').text('Passwords do not match.');
                    valid = false;
                } else {
                    $('#addPasswordMatchError').text('');
                }
                if (!valid) e.preventDefault();
            });

            $('#addConfirmPassword').on('input', function () {
                $('#addPasswordMatchError').text(
                    this.value && this.value !== $('#addPassword').val() ? 'Passwords do not match.' : ''
                );
            });

            // Add modal reset
            $('#addTeacherModal').on('hidden.bs.modal', function () {
                $('#addBatchGroup .batch-checkbox').prop('checked', false);
                $('#addBatchError').addClass('d-none');
                $('#addPasswordMatchError').text('');
            });

            // Edit: populate modal
            $(document).on('click', '.btn-edit', function () {
                const id      = $(this).data('id');
                const batches = $(this).data('batches');

                $('#editTeacherId').val(id);
                $('#editName').val($(this).data('name'));
                $('#editEmail').val($(this).data('email'));
                $('#editPhone').val($(this).data('phone'));
                $('#editType').val($(this).data('type'));
                $('#editPassword').val('');
                $('#editConfirmPassword').val('');
                $('#editPasswordMatchError').text('');
                $('#editBatchError').addClass('d-none');

                // uncheck all, then check assigned
                $('#editBatchGroup .batch-checkbox').prop('checked', false);
                if (batches && batches.length) {
                    batches.forEach(function (bid) {
                        $('#editBatchGroup .batch-checkbox[value="' + bid + '"]').prop('checked', true);
                    });
                }

                $('#editTeacherForm').attr('action',
                    '{{ route("teacher_module.update", ":id") }}'.replace(':id', id)
                );
            });

            // Edit: batch validation + password match
            $('#editTeacherForm').on('submit', function (e) {
                let valid = true;
                if ($('#editBatchGroup .batch-checkbox:checked').length === 0) {
                    $('#editBatchError').removeClass('d-none');
                    valid = false;
                } else {
                    $('#editBatchError').addClass('d-none');
                }
                const pass = $('#editPassword').val();
                if (pass && pass !== $('#editConfirmPassword').val()) {
                    $('#editPasswordMatchError').text('Passwords do not match.');
                    valid = false;
                } else {
                    $('#editPasswordMatchError').text('');
                }
                if (!valid) e.preventDefault();
            });

            $('#editConfirmPassword').on('input', function () {
                $('#editPasswordMatchError').text(
                    this.value && this.value !== $('#editPassword').val() ? 'Passwords do not match.' : ''
                );
            });

            // Delete: populate modal
            $(document).on('click', '.btn-delete', function () {
                $('#deleteTeacherName').text($(this).data('name'));
                $('#deleteTeacherForm').attr('action',
                    '{{ route("teacher_module.destroy", ":id") }}'.replace(':id', $(this).data('id'))
                );
            });

        });
    </script>
@endsection