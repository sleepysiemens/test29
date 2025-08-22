<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Car extends Model
{
    protected $fillable = [
        'model_id',
        'year_of_manufacture',
        'mileage',
        'color',
    ];

    public function model(): BelongsTo
    {
        return $this->BelongsTo(CarModel::class, 'model_id', 'id');
    }

    public function owners(): BelongsToMany
    {
        return $this->BelongsToMany(User::class, 'users_cars', 'car_id', 'user_id');
    }
}
