<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class CategoryTranslation extends Model
{
    protected $fillable = ['locale', 'title', 'description'];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
