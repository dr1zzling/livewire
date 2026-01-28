<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $fillable = ['uuid', 'name', 'slug'];


public static function booted() {
    static::creating(function ($model) {
        $model->uuid = (string) Str::uuid();
    });
}
}