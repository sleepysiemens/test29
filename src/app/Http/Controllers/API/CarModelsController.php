<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use Illuminate\Http\JsonResponse;

class CarModelsController extends Controller
{
    private const ON_PAGE_COUNT = 10;

    public function get(): JsonResponse
    {
        $models = CarModel::query()->select(['id', 'name', 'manufacturer_id'])
            ->with('manufacturer')
            ->paginate(self::ON_PAGE_COUNT);

        return response()->json($models);
    }
}
