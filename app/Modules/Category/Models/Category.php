<?php

namespace App\Modules\Category\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'is_active',
    ];

    protected function factory()
    {
        return CategoryFactory::new();
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
