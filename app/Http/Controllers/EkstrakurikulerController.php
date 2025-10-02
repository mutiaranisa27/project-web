<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ekstrakurikuler;

class EkstrakurikulerController extends Controller
{
    public function index (){
        $data = Ekstrakurikuler::all();
        return view("ekstrakurikuler", compact('data'));
    }
}
