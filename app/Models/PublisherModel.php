<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublisherModel extends Model
{
    protected $table = 'tbl_publishers';
    protected $primaryKey = 'publisher_id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'publisher_name'
    ];
}
