<?php

namespace App\Controllers;
use App\Models\BaremeModel;
use App\Models\TypeMouvementModel;
use App\Models\HistoriqueModel;
use App\Models\CompteModel;
use App\Models\CommissionModel;
use App\Models\OperateurModel;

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


        if ($data == null || !isset($data->numeros) || !isset($data->montant)) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Données invalides."
                ]);
        }


        $numeros = (array) $data->numeros;
        $montant = (float) $data->montant;



        if ($montant <= 0) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Le montant doit être supérieur à zéro."
                ]);
        }

        /*
            Garder uniquement les numéros commençant par 031
        */
        $numerosValides = $this->filtrerNumeroValide($numeros);

        if (count($numerosValides) == 0) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Aucun numéro valide trouvé."
                ]);
        }
        /*
            Montant par destinataire
        */
        $montantParPersonne = $montant / count($numerosValides);

        $compteModel = new CompteModel();

        $historiqueModel = new HistoriqueModel();

        $typeModel = new TypeMouvementModel();

        $baremeModel = new BaremeModel();

        $operateurModel = new OperateurModel();

        $commissionModel = new CommissionModel();

        $idSource = session()->get("idUtilisateur");

        $compteSource = $compteModel->find($idSource);

        if ($compteSource == null) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Compte source introuvable."
                ]);
        }


        $type = $typeModel
            ->where("type", "transfert")
            ->first();

        if ($type == null) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Type transfert introuvable."
                ]);
        }

        /*
            Calcul des frais
            Le barème est appliqué sur le montant total envoyé
        */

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

        $db = \Config\Database::connect();

        $db->transStart();

        /*
            Retrait du montant + frais chez l'expéditeur
        */
        $compteModel->update($idSource, [

            "solde" => $compteSource["solde"] - $total

        ]);

        foreach ($numerosValides as $numero) {

            $destinataire = $compteModel->where("numero", $numero)->first();

            if ($destinataire == null) {
                continue;
            }

            if ($destinataire["id"] == $idSource) {
                continue;
            }
           
            $compteModel->update($destinataire["id"], [
                "solde" =>$destinataire["solde"] + $montantParPersonne
            ]);

            /*
                Historique débit expéditeur
            */
$debitId = $historiqueModel->insert([ 

                "montant" => $total,

                "idTypeMouvement" => $type["id"],

                "idSource" => $idSource,

                "idDestinataire" => $destinataire["id"],

                "type" => "DEBIT",

                "date" => date("Y-m-d H:i:s")

            ], true);
            /*
                Historique crédit destinataire
            */
            $creditId = $historiqueModel->insert([ 

                "montant" => $montantParPersonne,

                "idTypeMouvement" => $type["id"],

                "idSource" => $idSource,

                "idDestinataire" => $destinataire["id"],

                "type" => "CREDIT",

                "date" => date("Y-m-d H:i:s")

            ], true);

            $this->creerCommissionsPourNumero(
                $commissionModel,
                $operateurModel,
                $creditId,
                $numero,
                $montantParPersonne
            );

        }

        $db->transComplete();

        if (!$db->transStatus()) {

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    "message" => "Une erreur est survenue."
                ]);
        }

        return $this->response->setJSON([

            "message" =>
                "Transfert effectué avec succès vers "
                . count($numerosValides)
                . " destinataire(s)."
        ]);
    }

    private function creerCommissionsPourNumero(
        CommissionModel $commissionModel,
        OperateurModel $operateurModel,
        $idHistorique,
        string $numeroDestinataire,
        float $montant
    ) {
        $numeroNormalise = preg_replace('/\s+/', '', trim($numeroDestinataire));
        $operateurs = $operateurModel->findAll();

        foreach ($operateurs as $operateur) {
            $prefix = trim((string) ($operateur['prefix'] ?? ''));

            if ($prefix === '' || !str_starts_with($numeroNormalise, $prefix)) {
                continue;
            }

            $tauxCommission = (float) ($operateur['commision'] ?? 0);
            $montantCommission = $montant * ($tauxCommission / 100);

            $commissionModel->insert([
                'id_historique' => $idHistorique,
                'id_operateur' => $operateur['id'],
                'montant' => round($montantCommission, 2),
                'numero_destinataire' => $numeroNormalise,
            ]);
        }
    }

    private function filtrerNumeroValide(array $numeros)
    {
        $valides = [];

        foreach ($numeros as $numero) {
            $numero = preg_replace('/\s+/', '', trim((string) $numero));

            if (preg_match('/^0\d{2}\d{2}\d{3}\d{2}$/', $numero)) {
                $valides[] = $numero;
            }
        }

        return $valides;
    }
}