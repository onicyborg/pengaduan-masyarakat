@extends('layouts.main')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="row">
        <div class="col-12">
            <h4 class="card-title mb-4">Ringkasan Sistem</h4>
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
                            <h2 class="mt-1 mb-0">{{ $totalPengaduans }}</h2>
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
                            <i class="bi bi-people-fill fs-1 text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-0">Total Masyarakat</h6>
                            <h2 class="mt-1 mb-0">{{ $totalMasyarakat }}</h2>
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
                            <i class="bi bi-person-fill fs-1 text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-0">Total Petugas</h6>
                            <h2 class="mt-1 mb-0">{{ $totalPetugas }}</h2>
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
                            <i class="bi bi-star-fill fs-1 text-warning"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase mb-0">Rata-rata Rating</h6>
                            <h2 class="mt-1 mb-0">{{ number_format($averageRating, 2) }} / 5</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-8 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Pengaduan Tahunan ({{ date('Y') }})</h4>
                </div>
                <div class="card-body">
                    <canvas id="pengaduanChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Pengaduan Berdasarkan Status</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach ($pengaduanPerStatus as $status)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="bi bi-dot me-2"></i>{{ ucfirst($status->name) }}</div>
                                <span class="badge bg-secondary rounded-pill">{{ $status->pengaduans_count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Rata-rata Rating Tahunan ({{ date('Y') }})</h4>
                </div>
                <div class="card-body">
                    <canvas id="ratingChart"></canvas>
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
                                    <th>Pengadu</th>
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
                                        <td>{{ $pengaduan->user->name }}</td>
                                        <td><span class="badge bg-info">{{ $pengaduan->status->name }}</span></td>
                                        <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}"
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

            const ratingChartData = @json($ratingChartData);
            const ctxRating = document.getElementById('ratingChart').getContext('2d');

            const ratingChart = new Chart(ctxRating, {
                type: 'line',
                data: {
                    labels: ratingChartData.labels,
                    datasets: [{
                        label: 'Rata-rata Rating',
                        data: ratingChartData.data,
                        backgroundColor: 'rgba(75, 192, 192, 0.2)', 
                        borderColor: 'rgba(75, 192, 192, 1)',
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
                            beginAtZero: true,
                            max: 5,
                            ticks: {
                                stepSize: 1 
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush