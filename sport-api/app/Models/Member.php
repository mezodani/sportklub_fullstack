<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = ["name", "email", "birth_year", "city", "active"];

    public function purchases() {
        return $this->hasMany(Purchase::class);
    }
}
