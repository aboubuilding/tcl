<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class JurisprudenceController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }
//tribunal de commerce de lomé
    public function jugemnts()
    {
       

        return view('frontend.mjurisprudence/tclome.jugemnts');
    }

        public function ordonnances()
    {
       

        return view('frontend.mjurisprudence/tclome.ordonnances');
    }

    //cour d'appel de lomé
    public function arretsca()
    {
       

        return view('frontend.mjurisprudence/caplome.arretsca');
    }

        public function ordonnancesca()
    {
       

        return view('frontend.mjurisprudence/caplome.ordonnancesca');
    }

    //cour suprême
    public function arretscs()
    {
       

        return view('frontend.mjurisprudence/coursupreme.arretscs');
    }

        public function ordonnancescs()
    {
       

        return view('frontend.mjurisprudence/coursupreme.ordonnancescs');
    }

    //autres juridictions
        public function arretccja()
    {
       

        return view('frontend.mjurisprudence/autrejuridiction.arretccja');
    }

            public function jugementsplmc()
    {
       

        return view('frontend.mjurisprudence/autrejuridiction.jugementsplmc');
    }
}