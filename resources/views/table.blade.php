@extends('layouts.template')
@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Daftar Lokasi</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kota/Lokasi</th>
                            <th>Provinsi</th>
                            <th>Deskripsi Singkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td>Jakarta Pusat</td>
                            <td>DKI Jakarta</td>
                            <td>Pusat pemerintahan Indonesia dan lokasi berdirinya Monumen Nasional (Monas).</td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td>Yogyakarta</td>
                            <td>Daerah Istimewa Yogyakarta</td>
                            <td>Kota pelajar yang kaya akan budaya Jawa dan sejarah kesultanan.</td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td>Bandung</td>
                            <td>Jawa Barat</td>
                            <td>Dikenal dengan julukan Kota Kembang, pusat kreativitas dan tata ruang kota tua.</td>
                        </tr>
                        <tr>
                            <td class="text-center">4</td>
                            <td>Surabaya</td>
                            <td>Jawa Timur</td>
                            <td>Kota Pahlawan yang menjadi pusat perdagangan dan bisnis di wilayah timur Pulau Jawa.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
