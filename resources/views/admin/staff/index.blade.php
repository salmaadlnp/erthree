@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h2>Data Staff</h2>

    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary mb-3">+ Tambah Staff</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staff as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>
                    @if($s->photo)
                        <img src="{{ asset('uploads/staff/'.$s->photo) }}" width="70">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->position }}</td>
                <td>
                    <a href="{{ route('admin.staff.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.staff.destroy', $s->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus data?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
