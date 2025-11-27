<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class homeController extends Controller
{
    public function check(){
        $data="Kanzul eman";
        return view('about',['name'=>$data]);
    }

       public function check2(){
        $data="fizza";
        return view('about',['name'=>$data]);
    }

    // public function third(){
    //     $loop="For Loop";
    //     return view('about',['name'=>$loop]);
    // }
}
