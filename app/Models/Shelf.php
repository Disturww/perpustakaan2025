<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Shelf extends Model
{
    use HasFactory;
    protected $table = 'shelfs';
    protected $primaryKey = 'shelf_id';
    protected $fillable = array(
        'shelf_id',
        'shelf_name',
        'shelf_position',
        'created_at',
        'updated_at'
    );
        protected $casts = array(
        'shelf_id' => 'string',
    );

    protected static function boot()
{
    parent::boot();

    static::creating(function ($shelf) {
        $shelf->shelf_id = Str::uuid();
    });
}

}