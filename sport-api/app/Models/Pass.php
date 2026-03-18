<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pass extends Model
{
    protected $fillable = ["name", "duration_days", "price", "entries"];

    public function purchases() {
        return $this->hasMany(Purchase::class);
    }
}
