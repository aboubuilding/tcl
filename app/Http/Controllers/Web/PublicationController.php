<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class PublicationController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }

    public function roleaudience()
    {
       

        return view('frontend.mpublication.roleaudience');
    }

    public function compterendu()
    {
       

        return view('frontend.mpublication.compterendu');
    }

    public function decision()
    {
       

        return view('frontend.mpublication.decision');
    }

        public function ordonnance()
    {
       

        return view('frontend.mpublication.ordonnance');
    }
}