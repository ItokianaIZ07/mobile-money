<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompteModel;
use App\Models\MouvementCompteModel;
use App\Traits\ResolvesOperateur;

class Compte extends BaseController
{
    use ResolvesOperateur;

    public function index()
    {
        $idCompte = session()->get("idUtilisateur");

        if (!$idCompte) {
            return redirect()->to("/");
        }

        $compteModel = new CompteModel();
        $mouvementModel = new MouvementCompteModel();

        $compte = $compteModel
            ->where("id", $idCompte)
            ->first();

        if (!$compte) {
            return redirect()->to("/");
        }


        $mouvements = $mouvementModel
            ->where("id_compte", $idCompte)
            ->orderBy("date_mouvement", "DESC")
            ->findAll(10);


        $data = [
            "solde"       => $compte["solde"],
            "numero"      => $compte["numero"],
            "historiques" => $mouvements
        ];


        return view("client/dashboard", $data);
    }
    public function login()
    {
        $data = $this->request->getJSON();

        if (!$data || empty($data->numero)) {
            return $this->response
                ->setJSON([
                    "error" => "Numéro invalide"
                ])
                ->setStatusCode(400);
        }

        $numero = trim((string)$data->numero);

        $operateur = $this->resolveOperateur($numero);

        if (!$operateur || !$operateur["is_own"]) {
            return $this->response
                ->setJSON([
                    "error" => "Ce numéro n'est pas éligible à un compte MoneyLink"
                ])
                ->setStatusCode(404);
        }

        $compteModel = new CompteModel();


        $compte = $compteModel
            ->select("id")
            ->where("numero", $numero)
            ->first();


        if (!$compte) {

            $compteModel->insert([
                "numero"       => $numero,
                "solde"        => 0,
                "id_operateur" => $operateur["id"]
            ]);

            $idCompte = $compteModel->getInsertID();

        } else {

            $idCompte = $compte["id"];
        }


        session()->set([
            "idUtilisateur" => $idCompte
        ]);


        return $this->response->setJSON([
            "success" => true,
            "redirect" => "/client/"
        ]);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to("/");
    }
    public function getSolde($id)
    {
        $compteModel = new CompteModel();


        $compte = $compteModel
            ->select("solde")
            ->where("id", $id)
            ->first();


        if (!$compte) {
            return null;
        }


        return $compte["solde"];
    }
    
    public function accounts()
    {
        $compteModel = new CompteModel();


        $data['comptes'] = $compteModel
            ->select("
                compte.id,
                compte.numero,
                compte.solde,
                mouvement_compte.date_mouvement
            ")
            ->join(
                "mouvement_compte",
                "mouvement_compte.id_compte = compte.id",
                "left"
            )
            ->orderBy(
                "mouvement_compte.date_mouvement",
                "DESC"
            )
            ->findAll();


        return view(
            "operator/accounts",
            $data
        );
    }
}