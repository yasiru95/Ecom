<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMetaFields extends Model
{
    use HasFactory;
    protected $fillable = [
        'item_id',
        'category_meta_field_id',
        'value',
    ];
    
}
