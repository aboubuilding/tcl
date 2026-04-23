<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class StatisController extends Controller
{
 

    public function __construct(
      
    ) {
    
    }

    public function tribunalcommerce()
    {
       

        return view('frontend.mstatis.tribunalcommerce');
    }

    public function affairefonciece()
    {
       

        return view('frontend.mstatis.affairefonciece');
    }

    public function listemagistrats()
    {
       

        return view('frontend.mstatis.listemagistrats');
    }


        public function listeexperts()
    {
       

        return view('frontend.mstatis.insolvabilite.listeexperts');
    }

    
        public function statspc()
    {
       

        return view('frontend.mstatis.insolvabilite.statspc');
    }
}