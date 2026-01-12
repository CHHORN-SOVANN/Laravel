<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    protected $table = 'tbl_categories';
    protected $primaryKey = 'category_id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'category_name'
    ];
    public function books()
    {
        return $this->hasMany(BookModel::class, 'category_id');
    }
}
