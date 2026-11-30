@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">MANAJEMEN KEANGGOTAAN</div><h1>Tambah anggota</h1><p class="muted">Tambah anggota sekaligus membuat akun USER. Akun pengelola dikelola melalui mekanisme terpisah.</p></div>
</div>
<form class="panel stack-form" method="POST" action="{{ route('members.store') }}" id="member-create-form">
    @csrf
    @include('members._form')

    <input type="hidden" name="accounts[0][role]" value="USER">

    <div id="user-account-fields" class="panel" style="background:var(--surface-2)">
        <h2>Akun anggota (USER)</h2>
        <div class="field">
            <label for="user-password">Password awal</label>
            <input id="user-password" type="password" name="accounts[0][password]" minlength="8" autocomplete="new-password" required>
        </div>
        <p class="muted" style="margin-bottom:0">Akun USER masuk menggunakan NRP dan diwajibkan mengganti password awal saat pertama kali masuk. Form Manajemen Anggota hanya membuat akun USER.</p>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Simpan anggota</button>
        <a class="btn btn-secondary" href="{{ route('members.index') }}">Batal</a>
    </div>
</form>

@endsection
