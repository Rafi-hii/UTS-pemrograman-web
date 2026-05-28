@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('dosen.store') }}">
                @csrf

                <div class="form-group mb-3">
                    <label>Prodi</label>
                    <input type="text" name="prodi" class="form-control" value="{{ old('prodi') }}" required>
                    @error('prodi')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Kls</label>
                    <input type="text" name="kls" class="form-control" value="{{ old('kls') }}" required>
                    @error('kls')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Smstr</label>
                    <input type="text" name="smstr" class="form-control" value="{{ old('smstr') }}" required>
                    @error('smstr')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Dari</label>
                    <input type="date" name="dari" class="form-control" value="{{ old('dari') }}" required>
                    @error('dari')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Sampai</label>
                    <input type="date" name="sampai" class="form-control" value="{{ old('sampai') }}" required>
                    @error('sampai')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-group mb-3">
                    <label>Ruang</label>
                    <input type="text" name="ruang" class="form-control" value="{{ old('ruang') }}" required>
                    @error('ruang')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                    <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection

