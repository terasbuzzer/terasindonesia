<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['slug', 'tag', 'name', 'platform', 'description', 'sort_order'];

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
