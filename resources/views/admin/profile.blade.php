@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">Pengaturan Profil Admin</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('adminProfileUpdate') }}" method="POST" class="card p-4 shadow">
        @csrf

        <div class="mb-3">
            <label>Nama Admin :</label>
            <input type="text" name="nama" value="{{ $admin->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email :</label>
            <input type="text" value="{{ $admin->email }}" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control" placeholder="Isi jika ingin ganti password">
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
    </form>
</div>
@endsection
