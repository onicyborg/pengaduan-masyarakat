@extends('layouts.main')

@section('title', 'Detail Pengaduan #' . $pengaduan->id)

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Detail Pengaduan #{{ $pengaduan->id }}</h4>
                    <span class="badge bg-info">{{ $pengaduan->status->name }}</span>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="mb-4">
                            <strong>Pengadu:</strong> {{ $pengaduan->user->name }}
                            <br>
                            <strong>Subjek:</strong> {{ $pengaduan->subject }}
                        </div>

                        <hr>
                        
                        {{-- Tampilan Rating dan Komentar --}}
                        @if ($pengaduan->rating)
                            <div class="mb-4">
                                <h5>Rating dan Komentar</h5>
                                <div class="p-3 border rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <strong>Rating:</strong>
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $pengaduan->rating)
                                                <i class="bi bi-star-fill text-warning ms-1"></i>
                                            @else
                                                <i class="bi bi-star text-secondary ms-1"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    @if ($pengaduan->comment)
                                        <p class="mb-0"><strong>Komentar:</strong> {{ $pengaduan->comment }}</p>
                                    @endif
                                </div>
                            </div>
                            <hr>
                        @endif
                        {{-- Akhir Tampilan Rating --}}

                        <h5>Status Pengaduan</h5>
                        <form action="{{ route('admin.pengaduan.update-status', $pengaduan->id) }}" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <select name="status_id" class="form-select">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->id }}"
                                            {{ $pengaduan->status_id == $status->id ? 'selected' : '' }}>
                                            {{ $status->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary">Update Status</button>
                            </div>
                        </form>

                        <h5>Lampiran</h5>
                        @if ($pengaduan->attachments->isNotEmpty())
                            <ul class="list-group mb-4">
                                @foreach ($pengaduan->attachments as $attachment)
                                    <li class="list-group-item">
                                        <a href="{{ asset('storage/' . $attachment->file_path) }}"
                                            target="_blank">{{ $attachment->filename }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Tidak ada lampiran.</p>
                        @endif

                        <hr>

                        <h5>Riwayat Tiket</h5>
                        <div class="list-group mb-4">
                            @foreach ($pengaduan->tickets as $ticket)
                                @if ($ticket->type === 'status_update')
                                    <div class="list-group-item list-group-item-warning">
                                        <p class="mb-1"><strong>Status Diperbarui:</strong> {{ $ticket->message }}</p>
                                        <small>{{ $ticket->created_at->diffForHumans() }}</small>
                                    </div>
                                @else
                                    <div class="list-group-item">
                                        <p class="mb-1">{{ $ticket->message }}</p>
                                        
                                        @if ($ticket->attachments->isNotEmpty())
                                            <div class="mt-3">
                                                <strong>Lampiran:</strong>
                                                @foreach ($ticket->attachments as $attachment)
                                                    @php
                                                        $isImage = in_array(strtolower(pathinfo($attachment->filename, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    @endphp
                                                    
                                                    <div class="mt-2">
                                                        <small class="text-muted d-block">{{ $attachment->filename }}</small>
                                                        
                                                        @if ($isImage)
                                                            <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank">
                                                                <img src="{{ asset('storage/' . $attachment->file_path) }}" class="img-fluid" alt="{{ $attachment->filename }}" style="max-width: 200px; height: auto;">
                                                            </a>
                                                        @else
                                                            <div class="d-flex align-items-center mt-1">
                                                                @php
                                                                    $extension = strtolower(pathinfo($attachment->filename, PATHINFO_EXTENSION));
                                                                    $iconClass = match($extension) {
                                                                        'pdf' => 'bi-file-earmark-pdf text-danger',
                                                                        'doc', 'docx' => 'bi-file-earmark-word text-primary', 
                                                                        'txt' => 'bi-file-earmark-text text-secondary',
                                                                        default => 'bi-file-earmark text-dark'
                                                                    };
                                                                @endphp
                                                                <i class="bi {{ $iconClass }} me-2" style="font-size: 1.5rem;"></i>
                                                                <a href="{{ asset('storage/' . $attachment->file_path) }}" 
                                                                    target="_blank" 
                                                                    class="btn btn-sm btn-outline-primary">
                                                                    <i class="bi bi-download"></i> Download
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        
                        <hr>
                        
                        <h5>Balas Pengaduan</h5>
                        <form action="{{ route('admin.pengaduan.reply', $pengaduan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <textarea class="form-control" name="message" rows="3" placeholder="Tulis balasan Anda..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="attachments" class="form-label">Lampiran (Opsional, maks. 5 file)</label>
                                <input class="form-control" type="file" name="attachments[]" id="attachments" multiple>
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim Balasan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function showImageModal(imageUrl, filename) {
            document.getElementById('modalImage').src = imageUrl;
            document.getElementById('imageModalLabel').textContent = filename;
            new bootstrap.Modal(document.getElementById('imageModal')).show();
        }
    </script>
@endsection