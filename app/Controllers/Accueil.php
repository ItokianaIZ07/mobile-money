<?php

namespace App\Controllers;

use App\Models\CaisseModel;
class Accueil extends BaseController
{
    public function index(): string
    {
        $caisseModel = new CaisseModel();

        $caisses = $caisseModel->findAll();

        return view('accueil', ["caisse"=>$caisses]);
    }
}
