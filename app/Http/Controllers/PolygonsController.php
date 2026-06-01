<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\polygonsModel; // ← import model

class PolygonsController extends Controller
{
    protected $polygon; // ← deklarasi properti

    public function __construct() // ← fix typo
    {
        $this->polygon = new polygonsModel();
    }

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate(
            [
                'geometry_polygon' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'geometry_polygon.required' => 'Field geometry polygon harus diisi.',
                'name.required' => 'Field name harus diisi.',
                'name.string' => 'Field name harus berupa string.',
                'name.max' => 'Field name tidak boleh lebih dari 255 karakter.',
                'description.required' => 'Field description harus diisi.',
                'description.string' => 'Field description harus berupa string.',
                'image.image' => 'Field image harus berupa file gambar.',
                'image.max' => 'Field image tidak boleh lebih dari 2MB.',

            ]
        );

        // Create directory for images if it doesn't exist
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        //Get the uploaded image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_polygon." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);
        } else {
            $name_image = null;
        }

        $data = [
            'geom' => $request->geometry_polygon,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $name_image,
        ];
        //simpan data ke database
        if ($this->polygon->create($data)) {
            //kembalikan ke halaman peta
            return redirect()->route('peta')->with('success', 'Data Polygon berhasil ditambahkan!');
        }

        return redirect()->route('peta')->with('error', 'Data Polygon gagal ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $polygon = $this->polygon->geojson_polygons($id);

        $data=[
            'title' => 'Edit Polygon',
            'polygon' => $polygon,
        ];
        return view('map-edit-polygon', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'geometry' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ],
            [
                'geometry_polygon.required' => 'Field geometry polygon harus diisi.',
                'name.required' => 'Field name harus diisi.',
                'name.string' => 'Field name harus berupa string.',
                'name.max' => 'Field name tidak boleh lebih dari 255 karakter.',
                'description.required' => 'Field description harus diisi.',
                'description.string' => 'Field description harus berupa string.',
                'image.image' => 'File harus berupa file gambar',
                'image.mimes' => 'File gambar harus berformat jpeg, png, atau jpg',
                'image.max' => 'File gambar tidak boleh lebih dari 2MB',
            ]
        );

        //Create Directory for mages if it doesn't exist
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        $image_old = $this->polygon->find($id)->image;

        //Get the upload images
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_polygon." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);
            //menghapus file gambar jika ada
        if ($image_old != null) {
            if (file_exists('./storage/images/' . $image_old)) {
                unlink('./storage/images/' . $image_old);
            }
        }
        } else {
            $name_image = $image_old;
        }

        $data = [
            'geom' => $request->geometry,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $name_image,
        ];

        // Simpan data ke database
        if (!$this->polygon->find($id)->update($data)) {
            return redirect()->route('peta')
                ->with('error', 'Gagal Memperbarui Data Polygon.');
        }

        return redirect()->route('peta')
            ->with('success', 'Data Polygon Berhasil Diperbaharui.');
    }

    public function destroy(string $id)
    {
        //mencari nama file gambar
        $image = $this->polygon->find($id)->image;

        //menghapus file gambar jika ada
        if ($image != null) {
            if (file_exists('./storage/images/' . $image)) {
                unlink('./storage/images/' . $image);
            }
        }

        //menghapus data dari database
        if (!$this->polygon->destroy($id)) {
            return redirect()->route('peta')
                ->with('error', 'Gagal menghapus data polygon.');
        }

        //kembali ke halaman peta
        return redirect()->route('peta')
            ->with('success', 'Data polygon berhasil dihapus.');
    }
}
