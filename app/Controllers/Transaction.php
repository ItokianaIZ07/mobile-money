<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MouvementCompteModel;
use App\Models\TypeMouvementModel;
use App\Models\CompteModel;

class Transaction extends BaseController
{

    public function index()
    {
        $idCompte = session()->get("idUtilisateur");

        if (!$idCompte) {
            return redirect()->to("/");
        }


        $type = trim((string)$this->request->getGet("type"));
        $period = trim((string)$this->request->getGet("period"));


        $transactions = $this->filterTransaction(
            $type,
            $period
        );


        return view(
            "client/historique",
            [
                "historiques" => $transactions,
                "selectedType" => $type,
                "selectedPeriod" => $period
            ]
        );
    }

    public function recentTransaction(
        $limit = 3,
        $type = null,
        $period = null
    )
    {
        $idCompte = session()->get("idUtilisateur");


        if (!$idCompte) {
            return [];
        }


        $model = new MouvementCompteModel();


        $mouvements = $model
            ->select("
                mouvement_compte.*,
                type_mouvement.nom as type_mouvement,
                compte.numero
            ")
            ->join(
                "transaction",
                "transaction.id = mouvement_compte.id_transaction"
            )
            ->join(
                "type_mouvement",
                "type_mouvement.id = transaction.id_type_mouvement"
            )
            ->join(
                "compte",
                "compte.id = mouvement_compte.id_compte"
            )
            ->where(
                "mouvement_compte.id_compte",
                $idCompte
            )
            ->orderBy(
                "date_mouvement",
                "DESC"
            )
            ->findAll(
                $limit >= 0 ? $limit : null
            );



        $data = [];


        foreach ($mouvements as $m) {


            $entry = [

                "montant" =>
                    $m["montant"],

                "typeMouvement" =>
                    $m["type_mouvement"],

                "dateMouvement" =>
                    $m["date_mouvement"],

                "description" =>
                    $this->buildDescription(
                        $m["type_mouvement"]
                    )
            ];
            if (
                $this->matchesFilters(
                    $entry,
                    $type,
                    $period
                )
            ) {
                $data[] = $entry;
            }
        }

        return $data;
    }

    public function resetTransaction(
        $limit = 3,
        $type = null,
        $period = null
    )
    {
        return $this->recentTransaction(
            $limit,
            $type,
            $period
        );
    }
    public function filterTransaction(
        $type = null,
        $period = null
    )
    {
        return $this->recentTransaction(
            -1,
            $type,
            $period
        );
    }







    private function matchesFilters(
        array $entry,
        ?string $type,
        ?string $period
    ): bool
    {

        $typeFilter = strtolower(
            trim((string)$type)
        );


        if (
            $typeFilter !== ""
            &&
            $typeFilter !== "all"
        ) {

            if (
                strtolower($entry["typeMouvement"])
                !==
                $typeFilter
            ) {
                return false;
            }
        }




        $periodFilter = strtolower(
            trim((string)$period)
        );


        if (
            $periodFilter === ""
            ||
            $periodFilter === "all"
        ) {
            return true;
        }


        $days = (int)$periodFilter;


        if ($days <= 0) {
            return true;
        }


        return strtotime($entry["dateMouvement"])
            >= strtotime("-$days days");
    }







    private function buildDescription(
        string $type
    ): string
    {

        switch(strtolower($type)) {


            case "depot":
                return "Dépôt d'argent";


            case "retrait":
                return "Retrait d'argent";


            case "transfert":
                return "Transfert d'argent";


            default:
                return ucfirst($type);
        }
    }
}