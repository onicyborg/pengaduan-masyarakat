@extends('layouts.main')

@section('title', 'Data Masyarakat')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title">Data Masyarakat</h4>
                    </div>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-xl">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($masyarakats as $masyarakat)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $masyarakat->name }}</td>
                                            <td>{{ $masyarakat->email }}</td>
                                            <td class="text-nowrap">
                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                    data-bs-target="#editMasyarakatModal"
                                                    onclick="openEditModal('{{ $masyarakat->id }}', '{{ $masyarakat->name }}', '{{ $masyarakat->email }}')">
                                                    Ubah
                                                </button>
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

    <div class="modal fade" id="editMasyarakatModal" tabindex="-1" aria-labelledby="editMasyarakatModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMasyarakatModalLabel">Ubah Data Masyarakat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMasyarakatForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="editName" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="editName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(id, name, email) {
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editMasyarakatForm').action = '{{ route('admin.masyarakat.update', '') }}/' + id;
            var myModal = new bootstrap.Modal(document.getElementById('editMasyarakatModal'));
            myModal.show();
        }
    </script>
@endsection
