<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ActualiteController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }


        public function actualite()
    {
       

        return view('frontend.mactualite.actualite');
    }


}