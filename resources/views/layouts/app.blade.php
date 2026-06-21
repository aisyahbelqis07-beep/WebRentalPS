<!DOCTYPE html>
<html>

<head>
    <title>Rental Playstation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .sidebar {
            min-height: 100vh;
            background: #212529;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px;
        }

        .sidebar a:hover {
            background: #343a40;
        }

        .card-stat {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>

<body>

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-2 sidebar">

                <h4 class="text-white p-3">
                    Rental PS
                </h4>

                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>

                <a href="{{ route('playstations.index') }}">
                    Unit PS
                </a>

                <a href="{{ route('customers.index') }}">
                    Pelanggan
                </a>

                <a href="{{ route('rentals.index') }}">
                    Rental
                </a>

                <a href="{{ route('returns.index') }}">
                    Pengembalian
                </a>

            </div>

            <div class="col-md-10 p-4">

                @yield('content')

            </div>

        </div>

    </div>
    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="{{ route('playstations.store') }}" method="POST">

                    @csrf

                    <div class="modal-header">
                        <h5>Tambah Playstation</h5>
                    </div>

                    <div class="modal-body">

                        <input type="text" name="kode_ps" class="form-control mb-2" placeholder="Kode PS">

                        <input type="text" name="nama_unit" class="form-control mb-2" placeholder="Nama Unit">

                        <select name="tipe_ps" class="form-control mb-2">

                            <option>PS3</option>
                            <option>PS4</option>
                            <option>PS5</option>

                        </select>

                        <input type="text" name="kondisi" class="form-control mb-2" placeholder="Kondisi">

                        <input type="number" name="harga_sewa_per_hari" class="form-control mb-2" placeholder="Harga">

                        <select name="status" class="form-control">

                            <option>Available</option>
                            <option>Disewa</option>
                            <option>Maintenance</option>

                        </select>

                    </div>

                    <div class="modal-footer">

                        <button type="submit" class="btn btn-success">

                            Simpan

                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
