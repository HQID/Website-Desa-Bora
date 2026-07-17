<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetYear extends Model
{
    protected $fillable = [
        'fiscal_year',
        'total_budget',
        'absorbed_budget',
        'description',
    ];

    public function galleryItems()
    {
        return $this->hasMany(GalleryItem::class);
    }
}
