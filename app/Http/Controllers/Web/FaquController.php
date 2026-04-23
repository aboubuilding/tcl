<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class FaquController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }

    public function faqindex()
    {
       

        return view('frontend.mfaqu.faqindex');
    }
}