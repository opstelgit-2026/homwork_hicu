@extends('master.master')
@section('title', 'Listening Answer List')
@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body">

                            <div id="ajaxMessage" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="fw-semibold">Add Listening Answers</h5>
                                <div>
                                    <button class="btn btn-light me-2" onclick="discardChanges()">Discard</button>
                                    <button class="btn btn-primary" onclick="saveAllAnswers()">Save All</button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Select Listening Module</label>
                                <select class="form-select" id="module_id">
                                    <option value="">Select Listening Module</option>
                                    @foreach ($listening_module as $module)
                                        <option value="{{ $module->id }}">{{ $module->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="card bg-light border mb-4">
                                <div class="card-body py-3">
                                    <div class="d-flex flex-wrap align-items-end gap-2">
                                        <div class="flex-grow-1">
                                            <label class="form-label fw-medium mb-1">Import from CSV</label>
                                            <input type="file" class="form-control" id="csvFile" accept=".csv,text/csv">
                                            <small class="text-muted">
                                                Format: <code>question_serial_no, answer</code> (header row optional).
                                                Max {{ 40 }} rows.
                                            </small>
                                        </div>
                                        <button class="btn btn-dark" onclick="importCsv()">
                                            <i class="ph ph-upload-simple"></i> Import
                                        </button>
                                        <a class="btn btn-outline-secondary"
                                           href="{{ route('listening_answer_module.demo_csv') }}">
                                            <i class="ph ph-download-simple"></i> Demo CSV
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-medium">Answers</span>
                                <span class="badge bg-secondary" id="countBadge">0 / 40</span>
                            </div>

                            <div id="answersContainer"></div>

                            <button class="btn btn-success mt-2" id="addBtn" onclick="addAnswer()">
                                <i class="ph ph-plus"></i> Add Answer
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const MAX_QUESTIONS = 40;
        const CSRF = '{{ csrf_token() }}';

        $('#module_id').change(function() {
            let moduleId = $(this).val();
            $('#answersContainer').html('');
            updateUi();
            if (!moduleId) return;
            loadAnswers(moduleId);
        });

        function showMessage(message, type = 'success') {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`;
            $('#ajaxMessage').html(alertHtml);
            setTimeout(function() {
                $('#ajaxMessage .alert').alert('close');
            }, 3000);
        }

        function rowCount() {
            return $('.answer-row').length;
        }

        function updateUi() {
            renumber();
            $('#countBadge').text(rowCount() + ' / ' + MAX_QUESTIONS);
            $('#addBtn').prop('disabled', rowCount() >= MAX_QUESTIONS);
        }

        function addAnswer(value = '', id = '') {
            if (rowCount() >= MAX_QUESTIONS) {
                showMessage('Maximum ' + MAX_QUESTIONS + ' questions are allowed.', 'warning');
                return false;
            }

            const safeValue = $('<div>').text(value).html();

            const row = `
                <div class="d-flex align-items-center gap-2 mb-3 answer-row" data-id="${id}">
                    <div class="fw-semibold serial-no" style="width:40px;"></div>
                    <input type="text" class="form-control answer-input" maxlength="255"
                           placeholder="Enter correct answer" value="${safeValue}">
                    <button class="btn btn-outline-primary btn-sm" type="button" onclick="editAnswer(this)">
                        <i class="ph ph-pencil-simple"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-sm" type="button" onclick="deleteAnswer(this)">
                        <i class="ph ph-trash"></i>
                    </button>
                </div>`;

            $('#answersContainer').append(row);
            updateUi();
            return true;
        }

        function editAnswer(btn) {
            $(btn).closest('.answer-row').find('.answer-input').focus().select();
        }

        function deleteAnswer(btn) {
            const $row = $(btn).closest('.answer-row');
            const id = $row.data('id');

            if (!confirm('Delete this answer?')) return;

            if (!id) {
                $row.remove();
                updateUi();
                return;
            }

            $.ajax({
                url: "{{ route('listening_answer_module.destroy', ':id') }}".replace(':id', id),
                type: 'POST',
                data: {
                    _token: CSRF,
                    _method: 'DELETE'
                },
                success: function(res) {
                    $row.remove();
                    updateUi();
                    showMessage(res.message);
                },
                error: function() {
                    showMessage('Could not delete the answer.', 'danger');
                }
            });
        }

        function renumber() {
            let i = 0;
            $('.answer-row').each(function() {
                i++;
                $(this).find('.serial-no').text(i + '.');
            });
        }

        function loadAnswers(moduleId) {
            $('#answersContainer').html('');

            $.get("{{ route('listening_answer_module.answer', ':id') }}".replace(':id', moduleId), function(data) {
                if (!data || data.length === 0) {
                    addAnswer();
                    updateUi();
                    return;
                }
                data.forEach(item => addAnswer(item.answer, item.id));
                updateUi();
            });
        }

        function importCsv() {
            const fileInput = document.getElementById('csvFile');

            if (!$('#module_id').val()) {
                showMessage('Select a module first.', 'warning');
                return;
            }
            if (!fileInput.files.length) {
                showMessage('Choose a CSV file first.', 'warning');
                return;
            }

            const formData = new FormData();
            formData.append('_token', CSRF);
            formData.append('csv_file', fileInput.files[0]);

            $.ajax({
                url: '{{ route('listening_answer_module.import_csv') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#answersContainer').html('');
                    res.answers.forEach(a => addAnswer(a));
                    updateUi();
                    fileInput.value = '';
                    showMessage(res.message);
                },
                error: function(xhr) {
                    let msg = 'Import failed.';
                    if (xhr.responseJSON) {
                        msg = xhr.responseJSON.message || msg;
                    }
                    showMessage(msg, 'danger');
                }
            });
        }

        function saveAllAnswers() {
            let moduleId = $('#module_id').val();
            if (!moduleId) {
                showMessage('Select module first.', 'warning');
                return;
            }

            let answers = [];
            $('.answer-input').each(function() {
                let val = $(this).val().trim();
                if (val) answers.push(val);
            });

            if (answers.length === 0) {
                showMessage('Add at least one answer.', 'warning');
                return;
            }
            if (answers.length > MAX_QUESTIONS) {
                showMessage('Maximum ' + MAX_QUESTIONS + ' questions are allowed.', 'warning');
                return;
            }

            $.post('{{ route('listening_answer_module.store') }}', {
                _token: CSRF,
                module_id: moduleId,
                answers: answers
            }, function(res) {
                showMessage(res.message);
                loadAnswers(moduleId);
            }).fail(function(xhr) {
                let msg = 'Save failed.';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showMessage(msg, 'danger');
            });
        }

        function discardChanges() {
            $('#module_id').val('');
            $('#answersContainer').html('');
            $('#csvFile').val('');
            updateUi();
        }

        updateUi();
    </script>
@endsection