<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Controllers\Compte;
use App\Models\CompteModel;
use App\Models\TypeMouvementModel;
use App\Models\TransactionModel;
use App\Models\MouvementCompteModel;

class Depot extends BaseController
{

    public function index()
    {
        $idCompte = session()->get("idUtilisateur");

        if (!$idCompte) {
            return redirect()->to("/");
        }


        $compteController = new Compte();

        $data = [
            "solde" => $compteController->getSolde($idCompte)
        ];


        return view(
            "client/depot",
            $data
        );
    }



    public function depose()
    {
        $data = $this->request->getJSON();


        if (!$data || !isset($data->montant)) {

            return $this->response
                ->setJSON([
                    "error" => "Montant invalide"
                ])
                ->setStatusCode(400);
        }


        $montant = (float)$data->montant;

        if ($montant <= 0) {

            return $this->response
                ->setJSON([
                    "error" => "Montant incorrect"
                ])
                ->setStatusCode(400);
        }


        $idCompte = session()->get("idUtilisateur");


        if (!$idCompte) {

            return $this->response
                ->setJSON([
                    "error" => "Utilisateur non connecté"
                ])
                ->setStatusCode(401);
        }



        /*
         * 1 - Récupération du type DEPOT
         */
        $typeModel = new TypeMouvementModel();


        $type = $typeModel
            ->where("LOWER(nom)", "depot")
            ->first();



        if (!$type) {

            return $this->response
                ->setJSON([
                    "error" => "Type dépôt introuvable"
                ])
                ->setStatusCode(404);
        }




        /*
         * 2 - Vérification du compte
         */
        $compteModel = new CompteModel();


        $compte = $compteModel
            ->where("id", $idCompte)
            ->first();



        if (!$compte) {

            return $this->response
                ->setJSON([
                    "error" => "Compte introuvable"
                ])
                ->setStatusCode(404);
        }



        $nouveauSolde = $compte['solde'] + $montant;


        $db = \Config\Database::connect();

        $db->transStart();


        /*
         * 3 - Mise à jour du solde
         */
        $compteModel->update(
            $idCompte,
            [
                "solde" => $nouveauSolde
            ]
        );



        /*
         * 4 - Création de la transaction
         * NB : le code d'origine n'envoyait ni "montant" ni "frais" ici.
         * "montant" est un champ "required" du TransactionModel : insert()
         * échouait donc systématiquement (silencieusement, la valeur de
         * retour n'était jamais vérifiée), sans qu'aucune ligne
         * "transaction" ne soit créée pour un dépôt, alors même que le
         * solde était bien crédité et que le message de succès s'affichait.
         */
        $transactionModel = new TransactionModel();

        $transactionCreee = $transactionModel->insert([
            "id_type_mouvement"     => $type["id"],
            "montant"               => $montant,
            "frais"                 => 0,
            "commission_operateur"  => 0,
            "est_externe"           => 0,
            "date_transaction"      => date("Y-m-d H:i:s")
        ]);

        if (!$transactionCreee) {

            $db->transRollback();

            return $this->response
                ->setJSON([
                    "error"  => "Erreur lors de l'enregistrement de la transaction",
                    "errors" => $transactionModel->errors()
                ])
                ->setStatusCode(500);
        }

        $idTransaction = $transactionModel->getInsertID();



        /*
         * 5 - Création du mouvement du compte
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
                ->setJSON([
                    "error" => "Erreur lors du dépôt"
                ])
                ->setStatusCode(500);
        }


        return $this->response
            ->setJSON([
                "success" => true,
                "message" => "Dépôt effectué avec succès",
                "nouveauSolde" => $nouveauSolde
            ]);
    }
}