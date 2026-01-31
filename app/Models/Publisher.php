<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Publisher extends Model
{
    protected $table = 'publishers';
    protected $primaryKey = 'publisher_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'publisher_id',
        'publisher_name',
        'publisher_description',
    ];

    protected static function boot()
{
    parent::boot();

    static::creating(function ($publisher) {
        $publisher->publisher_id = Str::uuid();
    });
}
}