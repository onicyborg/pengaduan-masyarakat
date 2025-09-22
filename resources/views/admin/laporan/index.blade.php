@extends('layouts.main')

@section('title', 'Laporan Pengaduan')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Filter Laporan Pengaduan</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form id="filterForm" action="{{ route('admin.laporan.index') }}" method="GET">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="startDate" class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="startDate" name="start_date"
                                        value="{{ old('start_date', $startDate ?? '') }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="endDate" class="form-label">Tanggal Selesai</label>
                                    <input type="date" class="form-control" id="endDate" name="end_date"
                                        value="{{ old('end_date', $endDate ?? '') }}">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">Tampilkan Laporan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title">Data Pengaduan</h4>
                        <button type="button" class="btn btn-danger" onclick="exportToPdf()">Ekspor PDF</button>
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
                                        <th>Pengadu</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengaduans as $pengaduan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $pengaduan->subject }}</td>
                                            <td>{{ $pengaduan->user->name }}</td>
                                            <td><span class="badge bg-info">{{ $pengaduan->status->name }}</span></td>
                                            <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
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

    <script>
        function exportToPdf() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            let url = '{{ route('admin.laporan.generate') }}';

            if (startDate) {
                url += (url.includes('?') ? '&' : '?') + 'start_date=' + startDate;
            }
            if (endDate) {
                url += (url.includes('?') ? '&' : '?') + 'end_date=' + endDate;
            }

            window.open(url, '_blank');
        }
    </script>
@endsection
