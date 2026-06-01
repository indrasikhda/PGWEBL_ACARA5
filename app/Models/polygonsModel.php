<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class polygonsModel extends Model
{
    protected $table = 'polygon';
    protected $guarded = ['id'];

    public function geojson_polygon()
    {
        $polygon = $this->select(DB::raw('id, ST_AsGeoJSON(geom) AS geojson, name, description, image, created_at, updated_at'))->get();

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => []
        ];

        //perulangan setiap titik dan buat fitur geojson
        foreach ($polygon as $p) {
            $feature = [
                'type' => 'Feature',
                'geometry' => json_decode($p->geojson),
                'properties' => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'description' => $p->description,
                    'image' => $p->image,
                    'created_at' => $p->created_at,
                    'updated_at' => $p->updated_atu
                ]
            ];

            array_push($geojson['features'], $feature);
        }

        return $geojson;
    }
    public function geojson_polygons($id)
    {
        $polygon = $this->select(DB::raw('id, ST_AsGeoJSON(geom) AS geojson, name, description, image, created_at, updated_at'))->where('id', $id)->get();

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => []
        ];

        //perulangan setiap titik dan buat fitur geojson
        foreach ($polygon as $p) {
            $feature = [
                'type' => 'Feature',
                'geometry' => json_decode($p->geojson),
                'properties' => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'description' => $p->description,
                    'image' => $p->image,
                    'created_at' => $p->created_at,
                    'updated_at' => $p->updated_atu
                ]
            ];

            array_push($geojson['features'], $feature);
        }

        return $geojson;
    }
}
