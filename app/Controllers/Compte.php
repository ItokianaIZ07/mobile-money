<?php

namespace App\Controllers;

use App\Models\CompteModel;
use App\Controllers\Historique;

class Compte extends BaseController
{

    public function index(){
        $id = session()->get("idUtilisateur");
        if(!$id){
            return redirect()->to("/");
        }
        $model = new CompteModel();
        $historiqueController = new Historique();

        $compte = $model->select()->where("id", $id)->first();

        $data = [
            "solde"=>$compte["solde"],
            "numero"=>$compte["numero"],
            "historiques"=> $historiqueController->recentTransaction()
        ];
        return view("client/dashboard", $data);    
    }

    public function logout(){
        session()->destroy();
        return redirect()->to("/");
    }

    public function login()
    {
        $data = $this->request->getJSON();
        $numero = $data->numero;

        $model = new CompteModel();

        $compte = $model->select("id")
            ->where("numero", $numero)
            ->first();

        if ($compte == null) {
            return $this->response->setJSON([
                "error" => "Aucun compte n'est associé à ce numéro"
            ])->setStatusCode(404);
        }

        session()->set("idUtilisateur", $compte["id"]);

        return $this->response->setJSON([
            "success" => true,
            "redirect" => "/client/"
        ]);
    }

    public function getSolde($id){
        $model = new CompteModel();
        $compte = $model->select()->where("id", $id)->first();

        return $compte["solde"];
    }
}