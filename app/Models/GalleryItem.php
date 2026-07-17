<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'budget_year_id',
        'title',
        'image_path',
        'caption',
        'sort_order',
    ];

    public function budgetYear()
    {
        return $this->belongsTo(BudgetYear::class);
    }
}
