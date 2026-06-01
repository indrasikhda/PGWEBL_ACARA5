<?php

namespace App\Http\Controllers;

use App\Models\polylinesModel;
use Illuminate\Http\Request;

class PolylinesController extends Controller
{
    protected $polyline; // ← tambahkan ini

    public function __construct()
    {
        $this->polyline = new polylinesModel();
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
                'geometry_polyline' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'geometry_polyline.required' => 'Field geometry polyline harus diisi.',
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
            $name_image = time() . "_polyline." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);
        } else {
            $name_image = null;
        }


        $data = [
            'geom' => $request->geometry_polyline,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $name_image,
        ];

        //simpan data ke database
        if ($this->polyline->create($data)) {
            //kembalikan ke halaman peta
            return redirect()->route('peta')->with('success', 'Data Polyline berhasil ditambahkan!');
        }

        return redirect()->route('peta')->with('error', 'Data Polyline gagal ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $polyline = $this->polyline->geojson_polylines($id);

        $data=[
            'title' => 'Edit Polyline',
            'polyline' => $polyline,
        ];
        return view('map-edit-polyline', $data);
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
                'geometry_polyline.required' => 'Field geometry polyline harus diisi.',
                'name.required' => 'Field nama harus diisi.',
                'name.string' => 'Field nama harus berupa string.',
                'name.max' => 'Field nama tidak boleh lebih dari 255 karakter.',
                'description.required' => 'Field deskripsi harus diisi.',
                'description.string' => 'Field deskripsi harus berupa string.',
                'image.image' => 'File harus berupa file gambar',
                'image.mimes' => 'File gambar harus berformat jpeg, png, atau jpg',
                'image.max' => 'File gambar tidak boleh lebih dari 2MB',
            ]
        );

        //Create Directory for mages if it doesn't exist
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        $image_old = $this->polyline->find($id)->image;

        //Get the upload images
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_polyline." . strtolower($image->getClientOriginalExtension());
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
        if (!$this->polyline->find($id)->update($data)) {
            return redirect()->route('peta')
                ->with('error', 'Gagal Memperbarui Data Polyline.');
        }

        return redirect()->route('peta')
            ->with('success', 'Data Polyline Berhasil Diperbaharui.');
    }

    public function destroy(string $id)
    {
        //mencari nama file gambar
        $image = $this->polyline->find($id)->image;

        //menghapus file gambar jika ada
        if ($image != null) {
            if (file_exists('./storage/images/' . $image)) {
                unlink('./storage/images/' . $image);
            }
        }

        //menghapus data dari database
        if (!$this->polyline->destroy($id)) {
            return redirect()->route('peta')
                ->with('error', 'Gagal menghapus data polyline.');
        }

        //kembali ke halaman peta
        return redirect()->route('peta')
            ->with('success', 'Data polyline berhasil dihapus.');
    }
}
