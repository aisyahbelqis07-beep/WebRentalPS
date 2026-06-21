@extends('layouts.app')

@section('content')
    <h2 class="mb-4">
        Dashboard
    </h2>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card card-stat shadow">
                <div class="card-body">
                    <h5>Total Unit</h5>
                    <h2>{{ $totalUnit }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card card-stat shadow">
                <div class="card-body">
                    <h5>Available</h5>
                    <h2>{{ $available }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card card-stat shadow">
                <div class="card-body">
                    <h5>Disewa</h5>
                    <h2>{{ $disewa }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card card-stat shadow">
                <div class="card-body">
                    <h5>Jatuh Tempo</h5>
                    <h2>{{ $jatuhTempo }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow mt-4">

        <div class="card-body">

            <h4>
                Total Pendapatan
            </h4>

            <h2>
                Rp {{ number_format($pendapatan, 0, ',', '.') }}
            </h2>

        </div>

    </div>
@endsection
