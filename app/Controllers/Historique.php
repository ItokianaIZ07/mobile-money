<?php

namespace App\Controllers;

use App\Models\HistoriqueModel;
use App\Models\CompteModel;
use App\Models\TypeMouvementModel;

class Historique extends BaseController
{
    public function recentTransaction($limit = 3)
    {
        $historiqueModel = new HistoriqueModel();
        $id = session()->get("idUtilisateur");

        $histories = $historiqueModel
            ->select()
            ->where("idSource", $id)
            ->orderBy("date", "DESC")
            ->findAll($limit >= 0 ? $limit : null);
            
        $data = [];
        foreach ($histories as $h) {
            $data[] = [
                "destinataire" => $this->getNumUtilisateur($h["idDestinataire"]),
                "montant" => $h["montant"],
                "typeMouvement" => $this->getTypeMouvement($h["idTypeMouvement"]),
                "type" => $h["type"],
                "dateMouvement" => $h["date"]
            ];
        }

        return $data;
    }

    private function getNumUtilisateur($id)
    {
        $model = new CompteModel();
        $compte = $model->select("numero")->where("id", $id)->first();
        return $compte["id"] ?? "Inconnue";
    }

    private function getTypeMouvement($id)
    {
        $model = new TypeMouvementModel();
        $mouvement = $model->select("type")->where("id", $id)->first();

        return $mouvement["type"] ?? "Indéfinie";
    }
}