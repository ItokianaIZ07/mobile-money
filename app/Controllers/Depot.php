<?php

namespace App\Controllers;

use App\Controllers\Compte;
use App\Models\CompteModel;
use App\Models\HistoriqueModel;
use App\Models\TypeMouvementModel;

class Depot extends BaseController
{
    public function index()
    {
        $id = session()->get("idUtilisateur");
        if($id == null){
            return redirect()->to("/");
        }
        $compteController = new Compte();
        $solde = $compteController->getSolde($id);

        $data = [
            "solde" => $solde
        ];

        return view("client/depot", $data);
    }

    public function depose()
    {
        $data = $this->request->getJSON();

        if ($data == null || !isset($data->montant)) {
            return $this->response->setJSON([
                "error" => "Montant invalide"
            ])->setStatusCode(400);
        }

        $montant = $data->montant;

        $idCompte = session()->get("idUtilisateur");

        if ($idCompte == null) {
            return $this->response->setJSON([
                "error" => "Utilisateur non connecté"
            ])->setStatusCode(401);
        }


        $typeMouvementModel = new TypeMouvementModel();

        $typeMouvement = $typeMouvementModel
            ->where("type", "depot")
            ->first();

        if ($typeMouvement == null) {
            return $this->response->setJSON([
                "error" => "Type de mouvement dépôt introuvable",
                "message"=>"Error lors de la déposition"
            ])->setStatusCode(404);
        }


        $compteModel = new CompteModel();

        $compte = $compteModel
            ->where("id", $idCompte)
            ->first();

        if ($compte == null) {
            return $this->response->setJSON([
                "error" => "Compte introuvable"
            ])->setStatusCode(404);
        }


        $nouveauSolde = $compte["solde"] + $montant;


        $compteModel->update($idCompte, [
            "solde" => $nouveauSolde
        ]);


        $historiqueModel = new HistoriqueModel();

        $historiqueModel->insert([
            "montant" => $montant,
            "idTypeMouvement" => $typeMouvement["id"],
            "idSource" => $idCompte,
            "idDestinataire" => null,
            "type" => "CREDIT",
            "date" => date("Y-m-d H:i:s")
        ]);


        return $this->response->setJSON([
            "success" => true,
            "message" => "Dépôt effectué avec succès",
            "nouveauSolde" => $nouveauSolde
        ]);
    }
}