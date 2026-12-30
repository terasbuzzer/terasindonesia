<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['service_id', 'name', 'platform', 'price', 'description', 'sort_order'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
