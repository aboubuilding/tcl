<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class TribunalController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }


        public function bienvenue()
    {
       

        return view('frontend.mtribunal.bienvenue');
    }

    public function organigramme()
    {
       

        return view('frontend.mtribunal.organigramme');
    }

    public function chambre()
    {
       

        return view('frontend.mtribunal.chambre');
    }
}