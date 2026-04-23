<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ReglementationController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }

    public function textes()
    {
       

        return view('frontend.mreglementation.textes');
    }

    public function lois()
    {
       

        return view('frontend.mreglementation.lois');
    }

    public function actesuniformes()
    {
       

        return view('frontend.mreglementation.actesuniformes');
    }

        public function arretes()
    {
       

        return view('frontend.mreglementation.arretes');
    }

        public function decrets()
    {
       

        return view('frontend.mreglementation.decrets');
    }

        public function formulaire()
    {
       

        return view('frontend.mreglementation.formulaire');
    }

            public function annonces()
    {
       

        return view('frontend.mreglementation.annonces');
    }
}