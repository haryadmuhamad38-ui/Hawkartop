<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public $table='_post';
    protected $fillable=['title', 'content'];


}
