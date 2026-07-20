<?php

namespace App\Controllers;

class Caisse extends BaseController{
    public function createSession(){
        $numeroCaisse = $_POST["caisseNum"] ?? null;
        session()->set("caisse", $numeroCaisse);
        return redirect()->to("/achat");
    }
}
