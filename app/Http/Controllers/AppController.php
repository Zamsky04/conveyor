<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppController extends Controller
{
    public function detail(){
        return view("conveyor.conveyor-detail");
    }
}
