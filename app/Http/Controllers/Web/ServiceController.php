<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }

    public function saisine()
    {
       

        return view('frontend.mservice.saisine');
    }

    public function recouvrement()
    {
       

        return view('frontend.mservice.recouvrement');
    }

    public function mediatheque()
    {
       

        return view('frontend.mservice.mediatheque');
    }
}