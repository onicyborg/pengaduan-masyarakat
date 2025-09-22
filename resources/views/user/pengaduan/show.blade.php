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
                            <strong>Subjek:</strong> {{ $pengaduan->subject }}
                        </div>

                        {{-- Tampilkan rating dan komentar jika sudah ada --}}
                        @if ($pengaduan->rating !== null)
                            <hr>
                            <h5>Rating Anda</h5>
                            <p><strong>Nilai:</strong> {{ $pengaduan->rating }} / 5</p>
                            @if ($pengaduan->comment)
                                <p><strong>Komentar:</strong> {{ $pengaduan->comment }}</p>
                            @endif
                        @endif

                        {{-- Form rating hanya tampil jika status selesai dan belum dinilai --}}
                        @if ($pengaduan->status->name === 'selesai' && $pengaduan->rating === null)
                            <hr>
                            <h5>Berikan Rating Anda</h5>
                            <form action="{{ route('user.pengaduan.rate', $pengaduan->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating (1-5)</label>
                                    <select class="form-control" name="rating" id="rating" required>
                                        <option value="">Pilih Rating</option>
                                        <option value="1">1 (Sangat Buruk)</option>
                                        <option value="2">2 (Buruk)</option>
                                        <option value="3">3 (Cukup)</option>
                                        <option value="4">4 (Baik)</option>
                                        <option value="5">5 (Sangat Baik)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Komentar (Opsional)</label>
                                    <textarea class="form-control" name="comment" id="comment" rows="3" placeholder="Tulis komentar Anda..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Kirim Rating</button>
                            </form>
                        @endif

                        <hr>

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
                            @foreach ($tickets as $ticket)
                                @if ($ticket->type === 'status_update')
                                    <div class="list-group-item list-group-item-warning">
                                        <p class="mb-1"><strong>Status Diperbarui:</strong> {{ $ticket->message }}</p>
                                        <small>{{ $ticket->created_at->diffForHumans() }}</small>
                                    </div>
                                @else
                                    <div class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">
                                                @if ($ticket->user->role->name === 'admin' || $ticket->user->role->name === 'petugas')
                                                    {{ $ticket->user->name }} ({{ $ticket->user->role->name }})
                                                @else
                                                    Anda
                                                @endif
                                            </h6>
                                            <small>{{ $ticket->created_at->diffForHumans() }}</small>
                                        </div>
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
                                                            <div class="mt-2">
                                                                <a href="{{ Storage::url($attachment->file_path) }}" target="_blank">
                                                                    <img src="{{ Storage::url($attachment->file_path) }}" alt="{{ $attachment->filename }}" style="max-width: 200px; height: auto;">
                                                                </a>
                                                            </div>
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
                                                                <a href="{{ Storage::url($attachment->file_path) }}" 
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

                        @if ($pengaduan->status->name !== 'selesai' && $pengaduan->status->name !== 'ditolak')
                            <h5>Balas Pengaduan</h5>
                            <form action="{{ route('user.pengaduan.reply', $pengaduan->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <textarea class="form-control" name="message" rows="3" placeholder="Tulis balasan Anda..." required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="attachments" class="form-label">Lampiran (Opsional)</label>
                                    <input type="file" class="form-control" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt">
                                </div>
                                <button type="submit" class="btn btn-primary">Kirim Balasan</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection