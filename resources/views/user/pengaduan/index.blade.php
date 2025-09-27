@extends('layouts.main')

@section('title', 'Daftar Pengaduan')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title">Daftar Pengaduan Anda</h4>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                            data-bs-target="#createPengaduanModal">
                            Buat Pengaduan
                        </button>
                    </div>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-xl">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Subjek</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengaduans as $pengaduan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $pengaduan->subject }}</td>
                                            <td><span class="badge bg-primary">{{ $pengaduan->status->name }}</span></td>
                                            <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-nowrap">
                                                <a href="{{ route('user.pengaduan.show', $pengaduan->id) }}"
                                                    class="btn btn-sm btn-info">Lihat Detail</a>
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

    <div class="modal fade" id="createPengaduanModal" tabindex="-1" aria-labelledby="createPengaduanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createPengaduanModalLabel">Buat Pengaduan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createPengaduanForm" method="POST" action="{{ route('user.pengaduan.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek Pengaduan</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="body" class="form-label">Isi Pengaduan</label>
                            <textarea class="form-control" id="body" name="body" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="attachments" class="form-label">Bukti Pengaduan (Opsional)</label>
                            <input type="file" class="form-control" id="attachments" name="attachments[]" multiple>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
