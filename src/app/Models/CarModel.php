<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarModel extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'manufacturer_id'];

    public function manufacturer(): BelongsTo
    {
        return $this->BelongsTo(CarManufacturer::class, 'manufacturer_id', 'id');
    }
}
