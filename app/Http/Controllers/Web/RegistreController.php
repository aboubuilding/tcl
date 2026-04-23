<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class RegistreController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }

    public function fonctionnement()
    {
       

        return view('frontend.mrccm.fonctionnement');
    }

    public function formalite()
    {
       

        return view('frontend.mrccm.formalite');
    }

    public function registrecom()
    {
       

        return view('frontend.mrccm.registrecom');
    }

    public function surete()
    {
       

        return view('frontend.mrccm.surete');
    }
}