<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\products;

class product_categories extends Model
{
    protected $guarded = ['id'];


    public function products()
    {
        return $this->hasMany(products::class, 'categ_id', 'id');
    }
}
