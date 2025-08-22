<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarManufacturer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarManufacturersController extends Controller
{
    private const ON_PAGE_COUNT = 10;

    public function get(): JsonResponse
    {
        $carManufacturers = CarManufacturer::query()
            ->paginate(self::ON_PAGE_COUNT);

        return response()->json($carManufacturers);
    }


}
