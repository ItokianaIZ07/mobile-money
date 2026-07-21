<?php

namespace App\Controllers;
use App\Models\BaremeModel;
use App\Models\TypeMouvementModel;
use App\Models\HistoriqueModel;
use App\Models\CompteModel;
use App\Models\CommissionModel;
use App\Models\OperateurModel;
use App\Models\NumeroPrefixModel;
use App\Models\PrefixModel;
use App\Models\PromotionModel;
use App\Models\EpargneModel;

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

        $idSource = session()->get("idUtilisateur");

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
        $epargneModel = new EpargneModel();
        $epargnePct = $epargneModel->select("epargne_pct")
            ->where("id_compte", $idSource)
            ->first();
        $epargneId = $epargneModel->select("id")
            ->where("id_compte", $idSource)
            ->first();
        $epargneSolde = $epargneModel->select("epargne_solde")
            ->where("id_compte", $idSource)
            ->first();
        $montantEpargne = $montant * ($epargnePct["epargne_pct"] / 100);
        $montant = $montant - $montantEpargne;

        $montantEpargne = $montantEpargne + $epargneSolde["epargne_solde"];
        $epargneModel->update($epargneId["id"], [
                'epargne_solde' => $montantEpargne,
            ]);
        
        $montantParPersonne = $montant / count($numerosValides);

        $compteModel = new CompteModel();

        $historiqueModel = new HistoriqueModel();

        $typeModel = new TypeMouvementModel();

        $baremeModel = new BaremeModel();

        $operateurModel = new OperateurModel();

        $commissionModel = new CommissionModel();

        $promotionModel = new PromotionModel();

        $prefixModel = new PrefixModel();
        $prefixes = $prefixModel->findAll();
        $prefixValues = array_column($prefixes, 'prefix');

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

        try {
            $db->transStart();

            /*
                Retrait du montant + frais chez l'expéditeur
            */
            
            $total = $montant + $this->formatFrais($frais, $promotionModel);

            $updateResult = $compteModel->update($idSource, [
                "solde" => $compteSource["solde"] - $total
            ]);

            if ($updateResult === false) {
                throw new \RuntimeException("Erreur lors du débit du compte source: " . json_encode($compteModel->errors()));
            }

            foreach ($numerosValides as $numero) {
                $numeroNormalise = preg_replace('/\s+/', '', trim((string) $numero));

                // Determine if the recipient is in the same operator (internal prefix)
                $isInternal = false;
                foreach ($prefixValues as $pref) {
                    if (str_starts_with($numeroNormalise, $pref)) {
                        $isInternal = true;
                        break;
                    }
                }

                if ($isInternal) {
                    $destinataire = $compteModel->where("numero", $numeroNormalise)->first();

                    if ($destinataire == null) {
                        continue;
                    }

                    if ($destinataire["id"] == $idSource) {
                        continue;
                    }

                    
                   
                    $updateResult = $compteModel->update($destinataire["id"], [
                        "solde" => $destinataire["solde"] + $montantParPersonne
                    ]);

                    if ($updateResult === false) {
                        throw new \RuntimeException("Erreur lors du crédit du compte destinataire: " . json_encode($compteModel->errors()));
                    }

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

                    if ($debitId === false) {
                        throw new \RuntimeException("Erreur lors de l'insertion de l'historique de débit: " . json_encode($historiqueModel->errors()));
                    }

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

                    if ($creditId === false) {
                        throw new \RuntimeException("Erreur lors de l'insertion de l'historique de crédit: " . json_encode($historiqueModel->errors()));
                    }

                    $this->creerCommissionsPourNumero(
                        $commissionModel,
                        $operateurModel,
                        $creditId,
                        $numeroNormalise,
                        $montantParPersonne
                    );
                } else {
                    /*
                        Pour un opérateur externe :
                        - L'id destinataire dans l'historique est NULL.
                        - Pas de crédit de compte interne.
                        - Une commission est calculée et insérée.
                    */
                    $debitId = $historiqueModel->insert([ 
                        "montant" => $total,
                        "idTypeMouvement" => $type["id"],
                        "idSource" => $idSource,
                        "idDestinataire" => null,
                        "type" => "DEBIT",
                        "date" => date("Y-m-d H:i:s")
                    ], true);

                    if ($debitId === false) {
                        throw new \RuntimeException("Erreur lors de l'insertion de l'historique de débit externe: " . json_encode($historiqueModel->errors()));
                    }

                    $this->creerCommissionsPourNumero(
                        $commissionModel,
                        $operateurModel,
                        $debitId,
                        $numeroNormalise,
                        $montantParPersonne
                    );
                }
            }

            $db->transComplete();

            if (!$db->transStatus()) {
                throw new \RuntimeException("La transaction SQL a échoué.");
            }

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    "message" => "Une erreur est survenue : " . $e->getMessage()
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
        
        $prefixModel = new PrefixModel();
        $prefixes = $prefixModel->findAll();
        $prefixValues = array_column($prefixes, 'prefix');

        $operateurs = $operateurModel->findAll();

        foreach ($operateurs as $operateur) {
            $prefix = trim((string) ($operateur['prefix'] ?? ''));

            if ($prefix === '' || !str_starts_with($numeroNormalise, $prefix)) {
                continue;
            }

            if (in_array($prefix, $prefixValues, true)) {
                continue;
            }

            $tauxCommission = (float) ($operateur['commision'] ?? 0);
            $montantCommission = $montant * ($tauxCommission / 100);

            $inserted = $commissionModel->insert([
                'id_historique' => $idHistorique,
                'id_operateur' => $operateur['id'],
                'montant' => round($montantCommission, 2),
                'numero_destinataire' => $numeroNormalise,
            ]);

            if ($inserted === false) {
                throw new \RuntimeException("Erreur lors de l'insertion de la commission: " . json_encode($commissionModel->errors()));
            }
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

    private function formatFrais($frais, $model){
        $promotion = $model->select("pourcentage")->where("id", 1)->first();
        if(count($promotion) > 0){
            $frais = $frais - ($frais * ($promotion["pourcentage"] / 100));
        }
        return $frais;
    }
}