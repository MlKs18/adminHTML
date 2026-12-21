<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Page;

class PageTranslation extends Model
{
     protected $fillable = ['locale', 'title', 'description', 'appeal'];
    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
