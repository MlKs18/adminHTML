<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PageTranslation;

class Page extends Model
{
    protected $fillable = ['title', 'is_requaere'];

    public function translations()
    {
        return $this->hasMany(PageTranslation::class);
    }

    public function translation()
    {
        return $this->hasOne(PageTranslation::class)->where('locale', app()->getLocale());
    }
}
