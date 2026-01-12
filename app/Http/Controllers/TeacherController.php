<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class TeacherController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function post(){
        return view('Teachers.teacher');
    }
    public function show(){
        return view('product');
    }

}
