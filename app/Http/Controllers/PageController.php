<?php

namespace App\Http\Controllers;

use App\Models\Tmporder;
use Illuminate\Http\Request;

class PageController extends Controller
{
    static function index()
    {                
        $title['titolo'] = 'WhiteLine Login Page';
        $title['index'] = 1;
        return view('login')->with(['title' => $title,'index' => '1']);
    }

    static function recovery()
    {
        $title['titolo'] = 'Recovery Password';
        $title['index'] = 0;
        return view('recovery')->with(['title' => $title]);    
    }

    
}
