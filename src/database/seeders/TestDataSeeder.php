<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarManufacturer;
use App\Models\CarModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $manufacturersExist = CarManufacturer::query()->exists();

        if (! $manufacturersExist) {
            $manufacturers = [
                ['name' => 'Ford'],
                ['name' => 'Toyota'],
                ['name' => 'Chevrolet'],
                ['name' => 'Nissan'],
                ['name' => 'Buick'],
                ['name' => 'Kia'],
                ['name' => 'Honda'],
                ['name' => 'Subaru'],
                ['name' => 'BMW'],
                ['name' => 'Mercedes'],
                ['name' => 'Volkswagen'],
                ['name' => 'Audi'],
            ];

            CarManufacturer::query()->insert($manufacturers);

            $manufacturersExist = true;
        }

        $modelsExist = CarModel::query()->exists();

        if (! $modelsExist && $manufacturersExist) {
            $manufacturersIds = CarManufacturer::query()->get()->pluck('id', 'name');

            $models = [
                [
                    'name'            => 'Focus',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Ford'),
                ],
                [
                    'name'            => 'Thunderbird',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Ford'),
                ],
                [
                    'name'            => 'F-150',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Ford'),
                ],

                [
                    'name'            => 'Hilux',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Toyota'),
                ],
                [
                    'name'            => 'Corolla',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Toyota'),
                ],
                [
                    'name'            => 'Highlander',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Toyota'),
                ],
                [
                    'name'            => '4Runner',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Toyota'),
                ],

                [
                    'name'            => 'Navara',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Nissan'),
                ],
                [
                    'name'            => 'Datsun',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Nissan'),
                ],
                [
                    'name'            => 'Sunny',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Nissan'),
                ],
                [
                    'name'            => 'Terrano',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Nissan'),
                ],
                [
                    'name'            => 'Pathfinder',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Nissan'),
                ],

                [
                    'name'            => 'Tahoe',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Chevrolet'),
                ],
                [
                    'name'            => 'Impala',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Chevrolet'),
                ],

                [
                    'name'            => 'Riviera',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Buick'),
                ],

                [
                    'name'            => 'Rio',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Kia'),
                ],
                [
                    'name'            => 'K5',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Kia'),
                ],

                [
                    'name'            => 'Civic',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Honda'),
                ],
                [
                    'name'            => 'Accord',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Honda'),
                ],

                [
                    'name'            => 'Levorg',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Subaru'),
                ],
                [
                    'name'            => 'Forester',
                    'manufacturer_id' => Arr::get($manufacturersIds, 'Subaru'),
                ],
            ];

            CarModel::query()->insert($models);

            $modelsExist = true;
        }

        if (! Car::query()->exists() && $manufacturersExist && $modelsExist) {
            $modelsIds = CarModel::query()->select(['name', 'id'])->get()->pluck('id', 'name');
            $cars = [
                [
                    'model_id'            => Arr::get($modelsIds, 'Focus'),
                    'year_of_manufacture' => 2006,
                    'mileage'             => 183000,
                    'color'               => 'silver',
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Tahoe'),
                    'year_of_manufacture' => 2020,
                    'mileage'             => 40000,
                    'color'               => 'black',
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Impala'),
                    'year_of_manufacture' => 1964,
                    'mileage'             => 40200,
                    'color'               => 'green',
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Accord'),
                    'year_of_manufacture' => 2008,
                    'mileage'             => 400000,
                    'color'               => 'white',
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Civic'),
                    'year_of_manufacture' => 1996,
                    'mileage'             => null,
                    'color'               => null,
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Riviera'),
                    'year_of_manufacture' => 1961,
                    'mileage'             => null,
                    'color'               => null,
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Hilux'),
                    'year_of_manufacture' => 1996,
                    'mileage'             => null,
                    'color'               => null,
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Datsun'),
                    'year_of_manufacture' => 1989,
                    'mileage'             => null,
                    'color'               => null,
                ],
                [
                    'model_id'            => Arr::get($modelsIds, '4Runner'),
                    'year_of_manufacture' => 1996,
                    'mileage'             => null,
                    'color'               => null,
                ],
                [
                    'model_id'            => Arr::get($modelsIds, 'Terrano'),
                    'year_of_manufacture' => 1993,
                    'mileage'             => null,
                    'color'               => null,
                ],
            ];

            Car::query()->insert($cars);
        }
    }
}
