<?php

namespace App\Controllers;

use App\Models\BaremeModel;
use App\Models\TypeMouvementModel;
use App\Models\CompteModel;
use App\Models\HistoriqueModel;

class Retrait extends BaseController
{
    public function index()
    {
        $id = session()->get("idUtilisateur");
        if (!$id) {
            return redirect()->to("/");
        }
        $model = new CompteModel();

        $compte = $model->select()->where("id", $id)->first();

        $data = [
            "solde" => $compte["solde"],
        ];
        return view("client/retrait", $data);
    }

    public function frais()
    {
        $data = $this->request->getJSON();

        if ($data == null || !isset($data->montant)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "error" => "Montant invalide."
                ]);
        }

        $montant = (float) $data->montant;

        $typeMouvementModel = new TypeMouvementModel();

        $typeMouvement = $typeMouvementModel
            ->where("LOWER(type)", "retrait")
            ->first();

        if ($typeMouvement == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "error" => "Le type de mouvement 'retrait' est introuvable."
                ]);
        }

        $baremeModel = new BaremeModel();

        $bareme = $baremeModel
            ->where("id_type_mouvement", $typeMouvement["id"])
            ->where("montant_min <=", $montant)
            ->where("montant_max >=", $montant)
            ->first();

        if ($bareme == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "error" => "Aucun barème trouvé pour ce montant."
                ]);
        }

        return $this->response->setJSON([
            "frais" => (float) $bareme["frais"]
        ]);
    }

    public function retrait()
    {
        $data = $this->request->getJSON();

        if ($data == null || !isset($data->montant)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Montant invalide."
                ]);
        }

        $montant = (float) $data->montant;

        if ($montant <= 0) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Le montant doit être supérieur à zéro."
                ]);
        }

        $idCompte = session()->get("idUtilisateur");

        $compteModel = new CompteModel();

        $compte = $compteModel->find($idCompte);

        if ($compte == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Compte introuvable."
                ]);
        }

        if ($compte["solde"] < $montant) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Solde insuffisant."
                ]);
        }

        $typeMouvementModel = new TypeMouvementModel();

        $typeMouvement = $typeMouvementModel
            ->where("type", "retrait")
            ->first();

        if ($typeMouvement == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Type de mouvement introuvable."
                ]);
        }

        $historiqueModel = new HistoriqueModel();

        $db = \Config\Database::connect();

        $db->transStart();

        $compteModel->update($idCompte, [
            "solde" => $compte["solde"] - $montant
        ]);

        $historiqueModel->insert([
            "montant" => $montant,
            "idTypeMouvement" => $typeMouvement["id"],
            "idSource" => $idCompte,
            "idDestinataire" => null,
            "type" => "DEBIT",
            "date" => date("Y-m-d H:i:s")
        ]);

        $db->transComplete();

        if (!$db->transStatus()) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    "message" => "Une erreur est survenue lors du retrait."
                ]);
        }

        return $this->response->setJSON([
            "message" => "Retrait effectué avec succès."
        ]);
    }
}