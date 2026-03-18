<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ["member_id", "pass_id", "purchase_date", "expiry_date"];

    public function member() {
        return $this->belongsTo(Member::class);
    }

    public function pass() {
        return $this->belongsTo(Pass::class);
    }
}
