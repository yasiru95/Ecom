<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Item;
use App\Models\CategoryMetaField;

class ItemMetaFields extends Model
{
    use HasFactory;
    protected $fillable = [
        'item_id',
        'category_meta_field_id',
        'value',
    ];

    // public function item()
    // {
    //     return $this->belongsTo(Item::class, 'item_id');
    // }

    // public function categoryMetaField()
    // {
    //     return $this->belongsTo(CategoryMetaField::class, 'category_meta_field_id');
    // }
}
