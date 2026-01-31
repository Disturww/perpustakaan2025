<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'category_name',
        'category_description',
    ];

    protected static function boot()
    {
        parent::boot();

        // otomatis generate UUID
        static::creating(function ($category) {
            if (empty($category->category_id)) {
                $category->category_id = Str::uuid();
            }
        });
    }
}