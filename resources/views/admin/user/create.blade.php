@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-plus mr-2"></i>
    {{ $title }}
</h1>
<div class="card">
    <div class="card-header bg-warning">
            <a href="{{route('user')}}" class="btn btn-sm btn-danger">
                <i class="fas fa-arrow-left"></i>
                Keluar
            </a>
    </div>
    <div class="card-body">
    <form action="{{route('userStore')}}" method="post">
        @csrf
    <div class="row mb-2">
        <div class="col-xl-6">
            <span class="text-danger">*</span>
            <label class="form-label"> nama : </label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
            @error('nama')
            <small class="text-danger">
                {{ $message }}
            </small>
            @enderror
        </div>
        <div class="col-xl-6">
            <span class="text-danger">*</span>
            <label class="form-label"> email : </label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
            @error('email')
            <small class="text-danger">
                {{ $message }}
            </small>
            @enderror
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-12">
            <span class="text-danger">*</span>
            <label class="form-label"> jabatan : </label>
            <select name="jabatan" class="form-control">
                <option selected>-- pilih jabatan ---</option>
                <option value="Admin">Admin</option>
                <option value="Karyawan">karyawan</option>
            </select>
                   @error('jabatan')
            <small class="text-danger">
                {{ $message }}
            </small>
            @enderror
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-xl-6">
            <span class="text-danger">*</span>
            <label class="form-label"> password : </label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}">
            @error('password')
            <small class="text-danger">
                {{ $message }}
            </small>
            @enderror
        </div>
        <div class="col-xl-6">
            <span class="text-danger">*</span>
            <label class="form-label"> re-attempt password : </label>
            <input type="password" name="password_confirmation" class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}">
            @error('password_confirmation')
            <small class="text-danger">
                {{ $message }}
            </small>
            @enderror
        </div>
    </div>

    <div>
        <button type="submit" class="btn btn-primary mt-2">
            <i class="fas fa-save mr-2"></i>
            Simpan
        </button>
    </div>
         </form>
    </div>
</div>
@endsection
