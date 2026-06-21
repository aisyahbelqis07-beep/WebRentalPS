@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">

        <h3>Data Playstation</h3>

        <a href="#" class="btn btn-primary">
            Tambah Unit
        </a>

    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($playstations as $ps)
                <tr>

                    <td>{{ $ps->kode_ps }}</td>

                    <td>{{ $ps->nama_unit }}</td>

                    <td>{{ $ps->tipe_ps }}</td>

                    <td>{{ $ps->harga_sewa_per_hari }}</td>

                    <td>{{ $ps->status }}</td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        Belum Ada Data
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>
@endsection
