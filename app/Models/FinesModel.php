<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinesModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_fines';
    protected $primaryKey = 'fine_id';
    protected $keyType = 'int';
    public $incrementing = true;
    protected $fillable = [
        'borrowing_id',
        'amount',
        'status'
    ];

    // Relationship: Fines → Borrowing
    public function borrowing()
    {
        return $this->belongsTo(BorrowingModel::class, 'borrowing_id', 'borrowing_id');
    }
}
