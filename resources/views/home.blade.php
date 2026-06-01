@extends('layouts.template')

@section('styles')
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }
    </style>
@endsection


@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3>Aplikasi Geospasial CRUD</h3>
        </div>
        <div class="card-body">
            <p> Aplikasi ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web Lanjut menampilkan peta interktif yang
            menunjukkan objek dengan geometri titik, garis, dan area dengan fungsionalitas tambah data, edit data, dan hapus data.
            Dikembangkan dengan Laravel dan PostgreSQL - PostGIS. </p>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-3">
            <div class="card border-primary">
                <div class="card-header">
                    <h3>Jumlah Point</h3>
                </div>
                <div class="card-body text-center">
                    <h1>
                        {{ $points_count }}
                    </h1>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card border-info">
                <div class="card-header">
                    <h3>Jumlah Polyline</h3>
                </div>
                <div class="card-body text-center">
                    <h1>
                        {{ $polylines_count }}
                    </h1>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card border-success">
                <div class="card-header">
                    <h3>Jumlah Poligon</h3>
                </div>
                <div class="card-body text-center">
                    <h1>
                        {{ $polygons_count }}
                    </h1>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card border-warning">
                <div class="card-header">
                    <h3>Jumlah Pengguna</h3>
                </div>
                <div class="card-body text-center">
                    <h1>
                        {{ $users_count }}
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
