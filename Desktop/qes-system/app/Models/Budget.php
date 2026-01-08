<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['name', 'source', 'amount_allocated'];

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
