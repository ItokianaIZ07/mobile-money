<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BaremeModel;
use App\Models\TypeMouvementModel;
use App\Models\CompteModel;
use App\Models\TransactionModel;
use App\Models\MouvementCompteModel;
use App\Traits\ResolvesOperateur;

class Transfert extends BaseController
{
    use ResolvesOperateur;

    public function index()
    {
        return view("client/transfert");
    }



    /**
     * Aperçu des frais AVANT validation.
     * Accepte maintenant "numeros" (tableau, optionnel) et
     * "inclureFraisRetrait" (optionnel) pour donner un total qui
     * correspond exactement à ce que transfert() va réellement calculer
     * et débiter — avant, ce endpoint calculait les frais sur le
     * montant TOTAL en un seul appel de barème, alors que transfert()
     * les calcule par destinataire sur (montant / nbDestinataires) :
     * dès qu'il y avait plus d'un destinataire, l'aperçu affiché au
     * client ne correspondait plus à ce qui allait être débité.
     */
    public function frais()
    {
        $data = $this->request->getJSON();


        if (!$data || !isset($data->montant)) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Montant invalide."
                ]);
        }


        $montantTotal = (float)$data->montant;

        if ($montantTotal <= 0) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Montant invalide."
                ]);
        }

        $numeros = [];

        if (isset($data->numeros) && is_array($data->numeros)) {
            $numeros = array_values(array_filter(array_map(
                fn($n) => trim((string)$n),
                $data->numeros
            )));
        }

        $inclureFraisRetrait = !empty($data->inclureFraisRetrait);

        $nbDestinataires = max(1, count($numeros));
        $montantParDestinataire = round($montantTotal / $nbDestinataires, 2);


        try {
            $lignes = $this->calculerLignes(
                $numeros,
                $montantParDestinataire,
                $nbDestinataires,
                $inclureFraisRetrait
            );
        } catch (\RuntimeException $e) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => $e->getMessage()
                ]);
        }


        $fraisTotal = 0;

        foreach ($lignes as $ligne) {
            // "frais" ici = tout ce qui s'ajoute au montant total envoyé
            // (frais de transfert + frais de retrait inclus le cas
            // échéant). La commission opérateur, elle, ne coûte rien de
            // plus à l'expéditeur (cf transfert()).
            $fraisTotal += $ligne["frais"] + $ligne["fraisRetraitInclus"];
        }


        return $this->response->setJSON([
            "frais" => round($fraisTotal, 2)
        ]);
    }



    private function fraisTransfert(float $montant): ?float
    {
        $typeModel = new TypeMouvementModel();

        $type = $typeModel
            ->where("LOWER(nom)", "transfert")
            ->first();

        if (!$type) {
            return null;
        }

        $baremeModel = new BaremeModel();

        $bareme = $baremeModel
            ->where("id_type_mouvement", $type["id"])
            ->where("montant_min <=", $montant)
            ->where("montant_max >=", $montant)
            ->first();

        return $bareme ? (float)$bareme["frais"] : null;
    }



    private function fraisRetrait(float $montant): float
    {
        $typeModel = new TypeMouvementModel();

        $type = $typeModel
            ->where("LOWER(nom)", "retrait")
            ->first();

        if (!$type) {
            return 0;
        }

        $baremeModel = new BaremeModel();

        $bareme = $baremeModel
            ->where("id_type_mouvement", $type["id"])
            ->where("montant_min <=", $montant)
            ->where("montant_max >=", $montant)
            ->first();

        return $bareme ? (float)$bareme["frais"] : 0;
    }



    private function operateurPourNumero(string $numero): ?array
    {
        $operateur = $this->resolveOperateur($numero);

        if (!$operateur || $operateur["is_own"]) {
            return null;
        }

        return [
            "id"         => $operateur["id"],
            "nom"        => $operateur["nom"],
            "commission" => $operateur["commission"]
        ];
    }



    /**
     * Calcule une "ligne" par destinataire (montant, frais, éventuel
     * frais de retrait inclus, commission opérateur, débit, crédit).
     * Utilisé À L'IDENTIQUE par frais() (aperçu) et transfert()
     * (exécution réelle) : une seule source de vérité pour le calcul.
     *
     * $numeros peut être vide (aperçu avant saisie des numéros) : dans
     * ce cas on calcule $nbDestinataires lignes "génériques" (pas de
     * distinction interne/externe connue -> pas de frais de retrait
     * appliqué par prudence, puisqu'on ne sait pas encore si ce sera
     * interne).
     *
     * @throws \RuntimeException si aucun barème ne correspond
     */
    private function calculerLignes(
        array $numeros,
        float $montantParDestinataire,
        int $nbDestinataires,
        bool $inclureFraisRetrait,
        ?CompteModel $compteModel = null
    ): array {

        $frais = $this->fraisTransfert($montantParDestinataire);

        if ($frais === null) {
            throw new \RuntimeException("Barème introuvable.");
        }

        $lignes = [];

        for ($i = 0; $i < $nbDestinataires; $i++) {

            $numero = $numeros[$i] ?? null;

            $compteDestinataire = ($numero && $compteModel)
                ? $compteModel->where("numero", $numero)->first()
                : null;

            // Si on ne connaît pas encore le numéro (aperçu sans
            // destinataire saisi), on ne peut pas savoir s'il est
            // externe : on considère alors "interne" par défaut pour ne
            // pas afficher un aperçu optimiste qui omettrait des frais.
            $externe = $numero ? !$compteDestinataire : false;

            $infosOperateurExterne = $externe
                ? $this->operateurPourNumero($numero)
                : null;

            $fraisRetraitInclus = 0;

            if ($inclureFraisRetrait && !$externe) {
                $fraisRetraitInclus = $this->fraisRetrait($montantParDestinataire);
            }

            $commission = 0;

            if ($externe && $infosOperateurExterne) {
                $commission = round(
                    $montantParDestinataire * ($infosOperateurExterne["commission"] / 100),
                    2
                );
            }

            $montantCredite = $montantParDestinataire + $fraisRetraitInclus;
            $debitLigne = $montantParDestinataire + $frais + $fraisRetraitInclus;

            $lignes[] = [
                "numero"             => $numero,
                "compte"             => $compteDestinataire,
                "externe"            => $externe,
                "operateur"          => $infosOperateurExterne,
                "montant"            => $montantParDestinataire,
                "montantCredite"     => $montantCredite,
                "frais"              => $frais,
                "fraisRetraitInclus" => $fraisRetraitInclus,
                "commission"         => $commission,
                "debit"              => $debitLigne
            ];
        }

        return $lignes;
    }



    public function transfert()
    {
        $data = $this->request->getJSON();


        $numeros = [];

        if ($data && isset($data->numeros) && is_array($data->numeros)) {
            $numeros = $data->numeros;
        } elseif ($data && isset($data->numero)) {
            $numeros = [$data->numero];
        }

        $numeros = array_values(array_unique(array_map(
            fn($n) => trim((string)$n),
            $numeros
        )));


        if (
            !$data ||
            empty($numeros) ||
            !isset($data->montant)
        ) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Données invalides."
                ]);
        }


        $montantTotal = (float)$data->montant;
        $inclureFraisRetrait = !empty($data->inclureFraisRetrait);


        if ($montantTotal <= 0) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Montant invalide."
                ]);
        }


        $nbDestinataires = count($numeros);
        $montantParDestinataire = round($montantTotal / $nbDestinataires, 2);


        $idExpediteur = session()->get("idUtilisateur");


        $compteModel = new CompteModel();


        $expediteur = $compteModel->find($idExpediteur);


        if (!$expediteur) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Compte expéditeur introuvable."
                ]);
        }



        $typeModel = new TypeMouvementModel();

        $type = $typeModel
            ->where("LOWER(nom)", "transfert")
            ->first();

        if (!$type) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => "Type transfert introuvable."
                ]);
        }



        /*
         * Résolution de chaque destinataire + vérification
         * "même opérateur uniquement" pour l'envoi multiple (V2).
         */
        $clesOperateur = [];

        try {
            $lignes = $this->calculerLignes(
                $numeros,
                $montantParDestinataire,
                $nbDestinataires,
                $inclureFraisRetrait,
                $compteModel
            );
        } catch (\RuntimeException $e) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    "message" => $e->getMessage()
                ]);
        }

        foreach ($lignes as $ligne) {

            $cleOperateur = $ligne["externe"]
                ? ("externe-" . ($ligne["operateur"]["id"] ?? "inconnu"))
                : "interne";

            $clesOperateur[$cleOperateur] = true;
        }

        if ($nbDestinataires > 1 && count($clesOperateur) > 1) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "L'envoi multiple n'est autorisé que vers des numéros du même opérateur."
                ]);
        }


        $totalDebit = array_sum(array_column($lignes, "debit"));


        if ($expediteur["solde"] < $totalDebit) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    "message" => "Solde insuffisant."
                ]);
        }



        $db = \Config\Database::connect();
        $db->transStart();


        $compteModel->update(
            $idExpediteur,
            [
                "solde" => $expediteur["solde"] - $totalDebit
            ]
        );


        $transactionModel = new TransactionModel();
        $mouvementModel = new MouvementCompteModel();


        foreach ($lignes as $ligne) {

            /*
             * Création transaction (une par destinataire).
             * insert() peut échouer (validation) sans lever d'exception
             * et sans faire échouer transStatus() (aucune requête SQL
             * n'est même partie) : sans cette vérification, getInsertID()
             * renverrait l'ID de la transaction PRÉCÉDENTE de la boucle,
             * et le mouvement de CE destinataire se retrouverait
             * rattaché à la transaction d'un AUTRE destinataire.
             */
            $transactionCreee = $transactionModel->insert([

                "id_type_mouvement" => $type["id"],
                "id_expediteur"     => $idExpediteur,
                "id_destinataire"   => $ligne["externe"] ? null : $ligne["compte"]["id"],
                "numero_externe"        => $ligne["externe"] ? $ligne["numero"] : null,
                "montant"               => $ligne["montant"],
                "frais"                 => $ligne["frais"],
                "commission_operateur"  => $ligne["commission"],
                "est_externe"           => $ligne["externe"],
                "date_transaction"      => date("Y-m-d H:i:s")
            ]);

            if (!$transactionCreee) {

                $db->transRollback();

                return $this->response
                    ->setStatusCode(500)
                    ->setJSON([
                        "message" => "Erreur lors de l'enregistrement du transfert vers {$ligne['numero']}.",
                        "errors"  => $transactionModel->errors()
                    ]);
            }

            $idTransaction = $transactionModel->getInsertID();


            /*
             * Historique compte expéditeur
             */
            $mouvementModel->insert([
                "id_transaction" => $idTransaction,
                "id_compte"      => $idExpediteur,
                "montant"        => -$ligne["debit"],
                "date_mouvement" => date("Y-m-d H:i:s")
            ]);


            /*
             * Crédit + historique destinataire interne
             */
            if (!$ligne["externe"]) {

                $compteModel->update(
                    $ligne["compte"]["id"],
                    [
                        "solde" => $ligne["compte"]["solde"] + $ligne["montantCredite"]
                    ]
                );

                $mouvementModel->insert([
                    "id_transaction" => $idTransaction,
                    "id_compte"      => $ligne["compte"]["id"],
                    "montant"        => $ligne["montantCredite"],
                    "date_mouvement" => date("Y-m-d H:i:s")
                ]);
            }
        }


        $db->transComplete();


        if (!$db->transStatus()) {

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    "message" => "Erreur pendant le transfert."
                ]);
        }


        return $this->response->setJSON([
            "success" => true,
            "message" => $nbDestinataires > 1
                ? "Transfert effectué avec succès vers {$nbDestinataires} destinataires."
                : "Transfert effectué avec succès."
        ]);
    }
}