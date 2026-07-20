<?php

namespace App\Controllers;
use App\Models\BaremeModel;
use App\Models\TypeMouvementModel;
use App\Models\HistoriqueModel;
use App\Models\CompteModel;

class Transfert extends BaseController
{
    public function index()
    {
        return view("client/transfert");
    }

    public function frais()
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

        $typeMouvementModel = new TypeMouvementModel();

        $typeMouvement = $typeMouvementModel
            ->where("type", "transfert")
            ->first();

        if ($typeMouvement == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Type de mouvement introuvable."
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
                    "message" => "Aucun barème trouvé."
                ]);
        }

        return $this->response->setJSON([
            "frais" => $bareme["frais"]
        ]);
    }

    public function transfert()
    {
        $data = $this->request->getJSON();

        if ($data == null || !isset($data->numero) || !isset($data->montant)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Données invalides."
                ]);
        }

        $numero = $data->numero;
        $montant = (float) $data->montant;

        if ($montant <= 0) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Le montant doit être supérieur à zéro."
                ]);
        }

        $compteModel = new CompteModel();

        $idSource = session()->get("idUtilisateur");

        $compteSource = $compteModel->find($idSource);

        if ($compteSource == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Compte source introuvable."
                ]);
        }

        $compteDestinataire = $compteModel
            ->where("numero", $numero)
            ->first();

        if ($compteDestinataire == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Le destinataire est introuvable.",
                    "erreur"=>$numero
                ]);
        }

        if ($compteDestinataire["id"] == $idSource) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Vous ne pouvez pas vous transférer de l'argent."
                ]);
        }

        $typeModel = new TypeMouvementModel();

        $type = $typeModel
            ->where("type", "transfert")
            ->first();

        if ($type == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Type de mouvement introuvable."
                ]);
        }

        $baremeModel = new BaremeModel();

        $bareme = $baremeModel
            ->where("id_type_mouvement", $type["id"])
            ->where("montant_min <=", $montant)
            ->where("montant_max >=", $montant)
            ->first();

        if ($bareme == null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Aucun barème trouvé."
                ]);
        }

        $frais = (float) $bareme["frais"];

        $total = $montant + $frais;

        if ($compteSource["solde"] < $total) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Solde insuffisant."
                ]);
        }

        $historiqueModel = new HistoriqueModel();

        $db = \Config\Database::connect();

        $db->transStart();

        $compteModel->update($idSource, [
            "solde" => $compteSource["solde"] - $total
        ]);

        $compteModel->update($compteDestinataire["id"], [
            "solde" => $compteDestinataire["solde"] + $montant
        ]);

        $historiqueModel->insert([
            "montant" => $total,
            "idTypeMouvement" => $type["id"],
            "idSource" => $idSource,
            "idDestinataire" => $compteDestinataire["id"],
            "type" => "DEBIT",
            "date" => date("Y-m-d H:i:s")
        ]);

        $historiqueModel->insert([
            "montant" => $montant,
            "idTypeMouvement" => $type["id"],
            "idSource" => $compteDestinataire["id"],
            "idDestinataire" => $idSource,
            "type" => "CREDIT",
            "date" => date("Y-m-d H:i:s")
        ]);

        $db->transComplete();

        if (!$db->transStatus()) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    "message" => "Une erreur est survenue lors du transfert."
                ]);
        }

        return $this->response->setJSON([
            "message" => "Transfert effectué avec succès."
        ]);
    }
}