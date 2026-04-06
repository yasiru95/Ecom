<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ItemMetaFields;

class CategoryMetaField extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'name',
        'type',
    ];

    public function itemMetaFields()
    {
        return $this->hasMany(ItemMetaFields::class, 'category_meta_field_id');
    }
}
