@extends('layouts.main')

@section('title', 'Daftar Pengaduan Masyarakat')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daftar Pengaduan Masyarakat</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            @foreach ($statuses as $status)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="{{ $status->name }}-tab"
                                        data-bs-toggle="tab" data-bs-target="#{{ $status->name }}" type="button"
                                        role="tab" aria-controls="{{ $status->name }}"
                                        aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                        {{ ucfirst($status->name) }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tab-content pt-2" id="myTabContent">
                            @foreach ($statuses as $status)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $status->name }}"
                                    role="tabpanel" aria-labelledby="{{ $status->name }}-tab">
                                    <div class="table-responsive">
                                        <table class="table table-xl">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nomor Tiket</th>
                                                    <th>Subjek</th>
                                                    <th>Pengadu</th>
                                                    <th>Tanggal Dibuat</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($status->pengaduans as $pengaduan)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>TIKET-{{ str_pad($pengaduan->id, 4, '0', STR_PAD_LEFT) }}</td>
                                                        <td>{{ $pengaduan->subject }}</td>
                                                        <td>{{ $pengaduan->user->name }}</td>
                                                        <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
                                                        <td class="text-nowrap">
                                                            <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}"
                                                               class="btn btn-sm btn-primary">Lihat Detail</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
