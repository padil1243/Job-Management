@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-users mr-2"></i>
        {{ $title }}
    </h1>
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between bg-warning">

            <div>
                @if (auth()->user()->is_tugas == true)
                <a href="{{ route('tugasPdf') }}" class="btn btn-sm btn-danger" target="__blank">
                    <i class="fas fa-file-pdf mr-2"></i>
                    PDF
                </a>
                @endif
            </div>


        </div>
        <div class="card-body">
            @if (auth()->user()->is_tugas == true)
            <div class="row">
                <div class="col-6">
                    nama
                </div>
                <div class="col-6">
                    : {{ $tugas->user->nama }}
                </div>

            </div>

            <div class="row">
                <div class="col-6">
                    email
                </div>
                <div class="col-6">
                    :
                    <span class="badge badge-primary">
                     {{ $tugas->user->email }}
                    </span>
                </div>

            </div>

             <div class="row">
                <div class="col-6">
                    tugas
                </div>
                <div class="col-6">
                    :
                    {{-- <span class="badge badge-primary"> --}}
                     {{ $tugas->tugas }}
                    {{-- </span> --}}
                </div>

            </div>

             <div class="row">
                <div class="col-6">
                    tanggal mulai
                </div>
                <div class="col-6">
                    :
                    <span class="badge badge-info">
                     {{ $tugas->tanggal_mulai}}
                    </span>
                </div>

            </div>

             <div class="row">
                <div class="col-6">
                    tanggal selesai
                </div>
                <div class="col-6">
                    :
                    <span class="badge badge-info">
                     {{ $tugas->email }}
                     {{ $tugas->tanggal_selesai }}
                    </span>
                </div>

            </div>
            @else
            <div class="alert alert-danger">
                <h4 class="alert-heading">Anda tidak memiliki tugas!</h4>
                <p>Silakan hubungi atasan Anda untuk mendapatkan tugas.</p>
            @endif
        </div>
    </div>
@endsection
