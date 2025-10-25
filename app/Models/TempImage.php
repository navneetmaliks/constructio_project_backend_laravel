<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempImage extends Model
{
    protected $table = 'tempimages';
    protected $fillable = ['name'];
    public $timestamps = true;
}
