@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h2>Edit Staff</h2>

    <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Nama Staff</label>
            <input type="text" name="name" class="form-control" value="{{ $staff->name }}" required>
        </div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="position" class="form-control" value="{{ $staff->position }}" required>
        </div>

        <div class="mb-3">
            <label>Foto Baru</label>
            <input type="file" name="photo" class="form-control">

            @if($staff->photo)
                <img src="{{ asset('uploads/staff/'.$staff->photo) }}" width="100" class="mt-2">
            @endif
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
