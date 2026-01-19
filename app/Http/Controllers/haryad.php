<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
class haryad extends Controller
{
    public function age(){
        $return=Post::all();
        return view('test',compact('return'));
    }
}
