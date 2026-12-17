@extends('layouts.app')
@section('title', 'Data Peminjaman (AJAX)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Peminjaman (AJAX)</h3>
    <button class="btn btn-primary" id="btnTambah">+ Tambah Peminjaman</button>
</div>

<div id="ajaxAlert"></div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped" id="tablePeminjaman">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalPeminjaman" tabindex="-1">
    <div class="modal-dialog">
        <form id="formPeminjaman" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="peminjaman_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label>Nama Peminjam</label>
                        <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control">
                        <div class="invalid-feedback" id="err_nama_peminjam"></div>
                    </div>
                    <div class="mb-2">
                        <label>Judul Buku</label>
                        <input type="text" name="judul_buku" id="judul_buku" class="form-control">
                        <div class="invalid-feedback" id="err_judul_buku"></div>
                    </div>
                    <div class="mb-2">
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control">
                        <div class="invalid-feedback" id="err_tanggal_pinjam"></div>
                    </div>
                    <div class="mb-2">
                        <label>Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control">
                        <div class="invalid-feedback" id="err_tanggal_kembali"></div>
                    </div>
                    <div class="mb-2">
                        <label>Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Dikembalikan">Dikembalikan</option>
                        </select>
                        <div class="invalid-feedback" id="err_status"></div>
                    </div>
                    <div class="mb-2">
                        <label>Bukti Peminjaman (jpg/png/pdf, maks 2MB)</label>
                        <input type="file" name="bukti_file" id="bukti_file" class="form-control">
                        <div class="invalid-feedback" id="err_bukti_file"></div>
                        <small id="currentFileLink" class="d-block mt-1"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const modal = new bootstrap.Modal(document.getElementById('modalPeminjaman'));

$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

function showAlert(message, type = 'success') {
    $('#ajaxAlert').html(`
        <div class="alert alert-${type} alert-dismissible fade show">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
}

function clearErrors() {
    $('#formPeminjaman .form-control, #formPeminjaman .form-select').removeClass('is-invalid');
    $('#formPeminjaman .invalid-feedback').text('');
}

function loadData() {
    $.get("{{ route('peminjaman.data') }}", function (res) {
        let rows = '';
        res.data.forEach((item, index) => {
            let bukti = item.bukti_url
                ? `<a href="${item.bukti_url}" target="_blank" class="btn btn-sm btn-info text-white">Lihat</a>`
                : '-';
            let badge = item.status === 'Dipinjam' ? 'bg-warning text-dark' : 'bg-success';

            rows += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.nama_peminjam}</td>
                    <td>${item.judul_buku}</td>
                    <td>${item.tanggal_pinjam}</td>
                    <td>${item.tanggal_kembali}</td>
                    <td><span class="badge ${badge}">${item.status}</span></td>
                    <td>${bukti}</td>
                    <td>
                        <button class="btn btn-sm btn-warning btnEdit" data-id="${item.id}">Edit</button>
                        <button class="btn btn-sm btn-danger btnHapus" data-id="${item.id}">Hapus</button>
                    </td>
                </tr>
            `;
        });
        $('#tablePeminjaman tbody').html(rows || '<tr><td colspan="8" class="text-center">Belum ada data.</td></tr>');
    });
}

$('#btnTambah').click(function () {
    clearErrors();
    $('#formPeminjaman')[0].reset();
    $('#peminjaman_id').val('');
    $('#currentFileLink').html('');
    $('#modalTitle').text('Tambah Peminjaman');
    modal.show();
});

$('#formPeminjaman').submit(function (e) {
    e.preventDefault();
    clearErrors();

    let id = $('#peminjaman_id').val();
    let url = id ? `/peminjaman/${id}` : "{{ route('peminjaman.store') }}";
    let formData = new FormData(this);
    if (id) {
        formData.append('_method', 'PUT');
    }

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            modal.hide();
            showAlert(res.message, 'success');
            loadData();
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (field, messages) {
                    $(`#${field}`).addClass('is-invalid');
                    $(`#err_${field}`).text(messages[0]);
                });
            } else {
                showAlert('Terjadi kesalahan sistem.', 'danger');
            }
        }
    });
});

$(document).on('click', '.btnEdit', function () {
    let id = $(this).data('id');
    clearErrors();
    $.get(`/peminjaman/${id}`, function (res) {
        let d = res.data;
        $('#peminjaman_id').val(d.id);
        $('#nama_peminjam').val(d.nama_peminjam);
        $('#judul_buku').val(d.judul_buku);
        $('#tanggal_pinjam').val(d.tanggal_pinjam);
        $('#tanggal_kembali').val(d.tanggal_kembali);
        $('#status').val(d.status);
        $('#bukti_file').val('');
        $('#currentFileLink').html(res.bukti_url ? `Berkas saat ini: <a href="${res.bukti_url}" target="_blank">Buka Berkas</a>` : '');
        $('#modalTitle').text('Edit Peminjaman');
        modal.show();
    });
});

$(document).on('click', '.btnHapus', function () {
    if (!confirm('Yakin ingin menghapus data ini beserta berkas buktinya?')) return;
    let id = $(this).data('id');
    $.ajax({
        url: `/peminjaman/${id}`,
        type: 'DELETE',
        success: function (res) {
            showAlert(res.message, 'success');
            loadData();
        }
    });
});

$(document).ready(loadData);
</script>
@endpush