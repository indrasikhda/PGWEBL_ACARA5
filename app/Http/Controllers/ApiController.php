<?php

namespace App\Http\Controllers;

use App\Models\PointsModel;
use App\Models\polygonsModel;
use App\Models\polylinesModel;
use Illuminate\Http\JsonResponse;

class ApiController extends Controller
{
    protected PointsModel $points;

    public function __construct()
    {
        $this->points = new PointsModel();
        $this->polyline = new polylinesModel();
        $this->polygon = new polygonsModel();

    }

    public function geojsonPoints(): JsonResponse
    {
        $points = $this->points->geojson_points();

        return response()->json(
            $points,
            200,
            [],
            JSON_NUMERIC_CHECK
        );
    }
    public function geojsonPoint($id): JsonResponse
    {
        $point = $this->points->geojson_point($id);

        return response()->json(
            $point,
            200,
            [],
            JSON_NUMERIC_CHECK
        );
    }

    public function geojsonPolyline(): JsonResponse
    {
        $polyline = $this->polyline->geojson_polyline();

        return response()->json(
            $polyline,
            200,
            [],
            JSON_NUMERIC_CHECK
        );
    }
    public function geojsonPolylines($id): JsonResponse
    {
        $polyline = $this->polyline->geojson_polyline($id);

        return response()->json(
            $polyline,
            200,
            [],
            JSON_NUMERIC_CHECK
        );
    }
    public function geojsonPolygon(): JsonResponse
    {
        $polygon = $this->polygon->geojson_polygon();

        return response()->json(
            $polygon,
            200,
            [],
            JSON_NUMERIC_CHECK
        );
    }
    public function geojsonPolygons($id): JsonResponse
    {
        $polygon = $this->polygon->geojson_polygon($id);

        return response()->json(
            $polygon,
            200,
            [],
            JSON_NUMERIC_CHECK
        );
    }

}
