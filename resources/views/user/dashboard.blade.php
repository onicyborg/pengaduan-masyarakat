@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-12">
            <h4 class="card-title mb-4">Ringkasan Pengaduan Anda</h4>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="bi bi-file-earmark-text-fill fs-1 text-primary"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-0">Total Pengaduan</h6>
                            <h2 class="mt-1 mb-0">{{ $totalPengaduanUser }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="bi bi-clock-fill fs-1 text-warning"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-0">Pengaduan Baru</h6>
                            <h2 class="mt-1 mb-0">{{ $pengaduanBaru }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="bi bi-arrow-repeat fs-1 text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-0">Pengaduan Diproses</h6>
                            <h2 class="mt-1 mb-0">{{ $pengaduanDiproses }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-0">Pengaduan Selesai</h6>
                            <h2 class="mt-1 mb-0">{{ $pengaduanSelesai }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Pengaduan Tahunan ({{ date('Y') }})</h4>
                </div>
                <div class="card-body">
                    <canvas id="pengaduanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Pengaduan Terbaru</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-xl">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Subjek</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentPengaduans as $pengaduan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pengaduan->subject }}</td>
                                        <td><span class="badge bg-info">{{ $pengaduan->status->name }}</span></td>
                                        <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('user.pengaduan.show', $pengaduan->id) }}"
                                                class="btn btn-sm btn-primary">Lihat</a>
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
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = @json($chartData);
            const ctx = document.getElementById('pengaduanChart').getContext('2d');

            const pengaduanChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Jumlah Pengaduan',
                        data: chartData.data,
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
@endpush
