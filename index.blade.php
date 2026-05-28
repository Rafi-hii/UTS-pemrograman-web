@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-user mr-2"></i>
        {{ $title }}
    </h1>
    <div class="card">
        <div class="card-header">
            <div>
                <a href="{{ route('dosen.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i>
                    Tambah Data
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center">
                            <th>Prodi</th>
                            <th>Kls</th>
                            <th>Smstr</th>
                            <th>Dari</th>
                            <th>Sampai</th>
                            <th>Ruang</th>
                            <th><i class="fas fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dosens as $d)
                            <tr>
                                <td>{{ $d->prodi }}</td>
                                <td>{{ $d->kls }}</td>
                                <td>{{ $d->smstr }}</td>
                                <td>{{ $d->dari }}</td>
                                <td>{{ $d->sampai }}</td>
                                <td>{{ $d->ruang }}</td>
                                <td class="text-center" style="white-space:nowrap">
                                    <a href="{{ route('dosen.edit', $d->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('dosen.destroy', $d->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data dosen ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

