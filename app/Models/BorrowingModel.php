<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\BookModel;
use App\Models\FinesModel;

class BorrowingModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_borrow_records';
    protected $primaryKey = 'borrowing_id';

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'quantity',
        'status'
    ];
    public function scopeById($query, $id)
    {
        return $query->where('borrowing_id', $id);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function book()
    {
        return $this->belongsTo(BookModel::class, 'book_id', 'book_id');
    }

    public function fines()
    {
        return $this->hasMany(FinesModel::class, 'borrowing_id', 'borrowing_id');
    }
}
