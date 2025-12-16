@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0"> Laporan banjir</h3>
                </div>

                <div class="card-body">

                    <!-- Button Tambah -->
                    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#syncModal">
                        <i class="fas fa-plus"></i> Tambah Data
                    </button>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="sync-table">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>user id</th>
                                    <th>lokasi sensor id</th>
                                    <th>ketinggian air</th>
                                    <th>status risiko</th>
                                    <th>deskripsi</th>
                                    <th>foto</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data via AJAX -->
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="syncModal" tabindex="-1" aria-labelledby="syncModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="syncModalLabel">Form lokasi sensor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="syncForm">
                    @csrf
                    <input type="hidden" name="id" id="id">

                    <div class="mb-3">
                        <label for="user_id" class="form-label">user id<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="user_id" name="user_id" required>
                        <div class="invalid-feedback" id="user_id-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="lokasi_sensor_id" class="form-label">lokasi_sensor_id <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lokasi_sensor_id" name="lokasi_sensor_id" required>
                        <div class="invalid-feedback" id="lokasi_sensor_id-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="ketinggian_air" class="form-label">ketinggian_air<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ketinggian_air" name="ketinggian_air" required>
                        <div class="invalid-feedback" id="ketinggian_air-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="status_risiko" class="form-label">status_risiko<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="status_risiko" name="status_risiko" required>
                        <div class="invalid-feedback" id="status_risiko-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">description<span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" required></textarea>
                        <div class="invalid-feedback" id="description-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">foto<span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="foto" name="foto" required>
                        <div class="invalid-feedback" id="foto-error"></div>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>

                <button type="button" class="btn btn-primary" id="saveBtn">
                    <span class="submit-text">Simpan</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .invalid-feedback {
        display: block;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {

    // CSRF Token
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Load Data
    loadData();

    function loadData() {
        $.ajax({
            url: "{{ route('laporanbanjir.data') }}",
            type: "GET",
            dataType: "json",
            success: function(data) {
                let html = '';
                let no = 1;

                if (data.length > 0) {
                    data.forEach(item => {
                        html += `
                            <tr>
                                <td>${no++}</td>
                                <td>${item.user_id}</td>
                                <td>${item.lokasi_sensor_id}</td>
                                <td>${item.ketinggian_air}</td>
                                <td>${item.status_risiko}</td>
                                <td>${item.description}</td>
                                <td>${item.foto}</td>
                                <td class="text-center">
                                    <button data-id="${item.id}" class="edit btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button data-id="${item.id}" class="delete btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html = `<tr><td colspan="8" class="text-center">Tidak ada data</td></tr>`;
                }

                $('#sync-table tbody').html(html);
            },
            error: function(xhr) {
                alert('Gagal memuat data.');
            }
        });
    }

    const syncModal = new bootstrap.Modal('#syncModal');

    // Reset modal saat ditutup
    $('#syncModal').on('hidden.bs.modal', function () {
        $('#syncForm').trigger("reset");
        $('.invalid-feedback').text('');
        $('.is-invalid').removeClass('is-invalid');
        $('#id').val('');
    });

    // Simpan Data
    $('#saveBtn').click(function(e) {
    e.preventDefault();

    const btn = $(this);
    btn.prop('disabled', true);
    btn.find('.submit-text').text('Menyimpan...');
    btn.find('.spinner-border').removeClass('d-none');

    $('.invalid-feedback').text('');
    $('.is-invalid').removeClass('is-invalid');

    let formData = new FormData($('#syncForm')[0]);

    // store
    $.ajax({
            url: "{{ route('laporanbanjir.store') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            cache: false,
            dataType: "json",

            success: function(response) {
                if (response.success) {
                    bootstrap.Modal.getInstance(document.getElementById('syncModal')).hide();
                    loadData();
                }
            },

            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;

                    $.each(errors, function(key, value) {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}-error`).text(value[0]);
                    });
                } else {
                    alert('Terjadi kesalahan server.');
                }
            },

            complete: function() {
                btn.prop('disabled', false);
                btn.find('.submit-text').text('Simpan');
                btn.find('.spinner-border').addClass('d-none');
            }
        });
    });


    // Edit
    $(document).on('click', '.edit', function() {
    const id = $(this).data('id');

        $.get("{{ route('laporanbanjir.index') }}/" + id + "/edit", function(data) {
            $('#syncModalLabel').text("Edit Laporan Banjir");

            $('#id').val(data.id);
            $('#user_id').val(data.user_id);
            $('#lokasi_sensor_id').val(data.lokasi_sensor_id);
            $('#ketinggian_air').val(data.ketinggian_air);
            $('#status_risiko').val(data.status_risiko);
            $('#description').val(data.description);

            // Tidak bisa set value input file
            $('#foto').val("");

            // tampilkan file sebelumnya (opsional)
            $('#foto-error').html(
                `<small class="text-info">File sebelumnya: ${data.foto}</small>`
            );

            syncModal.show();
        });
    });


    // Hapus
    $(document).on('click', '.delete', function() {
        const id = $(this).data('id');

        if (confirm("Yakin ingin menghapus?")) {
            $.ajax({
                type: "DELETE",
                url: "{{ route('laporanbanjir.index') }}/" + id,
                success: function(res) {
                    if (res.success) loadData();
                }
            });
        }
    });

});
</script>
@endpush
