<?php

namespace App\Controllers;

use App\Models\CompteModel;

class Compte extends BaseController
{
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
}