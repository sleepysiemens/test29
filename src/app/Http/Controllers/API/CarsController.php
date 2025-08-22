<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class CarsController extends Controller
{
    private const ON_PAGE_COUNT = 10;


    public function get(): JsonResponse
    {
        $cars = Car::query()
            ->select(['id', 'model_id', 'year_of_manufacture', 'mileage', 'color'])
            # Доп. задание
            ->whereHas('owners', fn (BelongsToMany|Builder $q) => $q->where('email', request()->header('php-auth-user')))
            ->with(['model.manufacturer'])
            ->paginate(self::ON_PAGE_COUNT);

        return response()->json($cars);
    }

    public function view(): JsonResponse
    {
        $carId = Arr::get(request()->query(), 'id');

        if (! $carId || intval($carId) != $carId) {
            return response()->json('incorrect request data', 400);
        }

        $car = Car::query()
            ->select(['id', 'model_id', 'year_of_manufacture', 'mileage', 'color'])
            ->with(['model.manufacturer'])
            ->find($carId);

        if (! $car) {
            return response()->json('nothing found');
        }

        return response()->json($car);
    }

    public function create(): JsonResponse
    {
        $modelId = Arr::get(request()->query(), 'model_id');

        if (! $modelId || intval($modelId) != $modelId) {
            return response()->json('incorrect request data', 400);
        }

        $data = [
            'model_id'            => $modelId,
            'year_of_manufacture' => Arr::get(request()->query(), 'year_of_manufacture'),
            'mileage'             => Arr::get(request()->query(), 'mileage'),
            'color'               => Arr::get(request()->query(), 'color'),
        ];

        $newCar = Car::query()->create($data);

        if ($email = request()->header('php-auth-user')) {
            $user = User::query()->select('id')->where('email', $email)->first();

            if ($user) {
                $newCar->owners()->attach($user);
            }
        }

        return response()->json('success');
    }

    public function delete(): JsonResponse
    {
        $carId = Arr::get(request()->query(), 'id');

        if (! $carId || intval($carId) != $carId) {
            return response()->json('incorrect request data', 400);
        }

        $car = Car::query()->select('id')->find($carId);

        if (! $car) {
            return response()->json('Car not found');
        }

        $car->delete();

        return response()->json('success');
    }

    public function update(): JsonResponse
    {
        $carId = Arr::get(request()->query(), 'id');

        if (! $carId || intval($carId) != $carId) {
            return response()->json('incorrect request data', 400);
        }

        $car = Car::query()->find($carId);

        if (! $car) {
            return response()->json('Car not found');
        }

        $data = [
            'model_id'            => Arr::get(request()->query(), 'year_of_manufacture', $car->model_id),
            'year_of_manufacture' => Arr::get(request()->query(), 'year_of_manufacture', $car->year_of_manufacture),
            'mileage'             => Arr::get(request()->query(), 'mileage', $car->mileage),
            'color'               => Arr::get(request()->query(), 'color', $car->color),
        ];

        $car->update($data);

        return response()->json('success');
    }
}
