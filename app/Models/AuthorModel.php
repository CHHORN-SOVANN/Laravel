<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthorModel extends Model
{
    protected $table = 'tbl_authors';
    protected $primaryKey = 'author_id';
    protected $keyType = 'int';
    public $incrementing = true;
    protected $fillable = [
        'author_name'
    ];
}
