<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompteModel;
use App\Models\TypeMouvementModel;
use App\Models\BaremeModel;
use App\Models\TransactionModel;
use App\Models\MouvementCompteModel;

class Retrait extends BaseController
{

    public function index()
    {
        $idCompte = session()->get("idUtilisateur");

        if (!$idCompte) {
            return redirect()->to("/");
        }


        $compteModel = new CompteModel();

        $compte = $compteModel
            ->find($idCompte);


        return view(
            "client/retrait",
            [
                "solde" => $compte["solde"]
            ]
        );
    }



    /**
     * Calcul des frais de retrait
     */
    public function frais()
    {
        $data = $this->request->getJSON();


        if (!$data || !isset($data->montant)) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "error" => "Montant invalide"
                ]);
        }


        $montant = (float)$data->montant;



        $typeModel = new TypeMouvementModel();


        $type = $typeModel
            ->where(
                "LOWER(nom)",
                "retrait"
            )
            ->first();



        if (!$type) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "error" => "Type retrait introuvable"
                ]);
        }




        $baremeModel = new BaremeModel();


        $bareme = $baremeModel
            ->where(
                "id_type_mouvement",
                $type["id"]
            )
            ->where(
                "montant_min <=",
                $montant
            )
            ->where(
                "montant_max >=",
                $montant
            )
            ->first();



        if (!$bareme) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "error" => "Aucun barème trouvé"
                ]);
        }



        return $this->response->setJSON([
            "frais" => (float)$bareme["frais"]
        ]);
    }





    /**
     * Effectuer un retrait
     */
    public function retrait()
    {
        $data = $this->request->getJSON();


        if (!$data || !isset($data->montant)) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Montant invalide"
                ]);
        }



        $montant = (float)$data->montant;



        if ($montant <= 0) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Montant incorrect"
                ]);
        }



        $idCompte = session()->get("idUtilisateur");



        $compteModel = new CompteModel();


        $compte = $compteModel
            ->find($idCompte);



        if (!$compte) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Compte introuvable"
                ]);
        }



        if ($compte["solde"] < $montant) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Solde insuffisant"
                ]);
        }





        /*
         * Récupération type RETRAIT
         */
        $typeModel = new TypeMouvementModel();


        $type = $typeModel
            ->where(
                "LOWER(nom)",
                "retrait"
            )
            ->first();



        if (!$type) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Type de mouvement introuvable"
                ]);
        }




        $baremeModel = new BaremeModel();

        $bareme = $baremeModel
            ->where(
                "id_type_mouvement",
                $type["id"]
            )
            ->where(
                "montant_min <=",
                $montant
            )
            ->where(
                "montant_max >=",
                $montant
            )
            ->first();

        if (!$bareme) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Aucun barème trouvé"
                ]);
        }

        $frais = (float)$bareme["frais"];



        $db = \Config\Database::connect();

        $db->transStart();



        /*
         * Mise à jour du solde
         */
        $compteModel->update(
            $idCompte,
            [
                "solde" => $compte["solde"] - $montant
            ]
        );





        /*
         * Création transaction
         * NB : on fournit désormais TOUS les champs explicitement (même
         * ceux à 0/false) plutôt que de compter sur des valeurs par
         * défaut côté validation du Model — c'était l'absence de
         * "commission_operateur"/"est_externe" qui faisait échouer
         * silencieusement insert() (validation KO -> insert() retourne
         * false, jamais vérifié), sans qu'aucune ligne "transaction" ne
         * soit réellement créée alors que le solde était bien débité.
         */
        $transactionModel = new TransactionModel();

        $transactionCreee = $transactionModel->insert([
            "id_type_mouvement"     => $type["id"],
            "montant"               => $montant,
            "frais"                 => $frais,
            "commission_operateur"  => 0,
            "est_externe"           => 0,
            "date_transaction"      => date("Y-m-d H:i:s")
        ]);

        if (!$transactionCreee) {

            $db->transRollback();

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    "message" => "Erreur lors de l'enregistrement de la transaction",
                    "errors"  => $transactionModel->errors()
                ]);
        }

        $idTransaction = $transactionModel->getInsertID();





        /*
         * Création mouvement compte
         */
        $mouvementModel = new MouvementCompteModel();


        $mouvementModel->insert([
            "id_transaction" => $idTransaction,
            "id_compte" => $idCompte,
            "montant" => $montant,
            "date_mouvement" => date("Y-m-d H:i:s")
        ]);



        $db->transComplete();



        if (!$db->transStatus()) {

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    "message" => "Erreur lors du retrait"
                ]);
        }



        return $this->response->setJSON([
            "success" => true,
            "message" => "Retrait effectué avec succès"
        ]);
    }
}