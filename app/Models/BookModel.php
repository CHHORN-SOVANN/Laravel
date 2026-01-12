<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookModel extends Model
{
    protected $table = 'tbl_books';
    protected $primaryKey = 'book_id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'title', 
        'isbn',
        'year_published', 
        'price', 
        'author_id', 
        'publisher_id', 
        'category_id', 
        'cover_image',
        'stock_quantity',
        'available_quantity',
        'description'
    ];
    public function author()
    {
        return $this->belongsTo(AuthorModel::class, 'author_id');
    }
     public function borrowings()
    {
        return $this->hasMany(BorrowingModel::class, 'book_id', 'book_id');
    }
    
}
