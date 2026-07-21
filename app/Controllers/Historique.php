<?php

namespace App\Controllers;

use App\Models\HistoriqueModel;
use App\Models\CompteModel;
use App\Models\TypeMouvementModel;

class Historique extends BaseController
{
    public function index()
    {
        $id = session()->get("idUtilisateur");
        if (!$id) {
            return redirect()->to("/");
        }

        $type = trim((string) $this->request->getGet("type"));
        $period = trim((string) $this->request->getGet("period"));

        $historiques = $this->filterTransaction($type, $period);

        return view("client/historique", [
            "historiques" => $historiques,
            "selectedType" => $type,
            "selectedPeriod" => $period,
        ]);
    }

    public function recentTransaction($limit = 3, $type = null, $period = null)
    {
        $historiqueModel = new HistoriqueModel();
        $id = session()->get("idUtilisateur");

        if (!$id) {
            return [];
        }

        $histories = $historiqueModel
            ->select()
            ->groupStart()
                ->where("idSource", $id)
                ->orWhere("idDestinataire", $id)
            ->groupEnd()
            ->orderBy("date", "DESC")
            ->findAll($limit >= 0 ? $limit : null);

        $data = [];
        foreach ($histories as $h) {
            $typeMouvement = $this->getTypeMouvement($h["idTypeMouvement"]);
            $destinataire = $this->getNumUtilisateur($h["idDestinataire"]);
            $description = $this->buildDescription($h, $typeMouvement, $id);

            $entry = [
                "destinataire" => $destinataire,
                "montant" => $h["montant"],
                "typeMouvement" => $typeMouvement,
                "type" => $h["type"],
                "dateMouvement" => $h["date"],
                "description" => $description,
            ];

            // if ($this->matchesFilters($entry, $type, $period)) {
                $data[] = $entry;
            // }
        }

        return $data;
    }

    public function resetTransaction($limit = 3, $type = null, $period = null)
    {
        return $this->recentTransaction($limit, $type, $period);
    }

    public function filterTransaction($type = null, $period = null)
    {
        $historiques = $this->resetTransaction(-1);

        $typeFilter = strtolower(trim((string) $type));
        if ($typeFilter !== "" && $typeFilter !== "all") {
            $historiques = array_values(array_filter($historiques, function ($entry) use ($typeFilter) {
                return strtolower((string) ($entry["typeMouvement"] ?? "")) === $typeFilter;
            }));
        }

        $periodFilter = strtolower(trim((string) $period));
        if ($periodFilter !== "" && $periodFilter !== "all") {
            $days = (int) $periodFilter;
            if ($days > 0) {
                $cutoff = date("Y-m-d H:i:s", strtotime("-$days days"));
                $historiques = array_values(array_filter($historiques, function ($entry) use ($cutoff) {
                    return isset($entry["dateMouvement"]) && strtotime($entry["dateMouvement"]) >= strtotime($cutoff);
                }));
            }
        }

        return $historiques;
    }

    private function matchesFilters(array $entry, ?string $type, ?string $period): bool
    {
        $selectedType = strtolower(trim((string) $type));
        if ($selectedType !== "" && $selectedType !== "all") {
            if (strtolower($entry["typeMouvement"]) !== $selectedType) {
                return false;
            }
        }

        $selectedPeriod = trim((string) $period);
        if ($selectedPeriod === "" || strtolower($selectedPeriod) === "all") {
            return true;
        }

        $days = (int) $selectedPeriod;
        if ($days <= 0) {
            return true;
        }

        $dateValue = strtotime($entry["dateMouvement"]);
        if ($dateValue === false) {
            return false;
        }

        $from = strtotime("-$days days");

        return $dateValue >= $from;
    }

    private function buildDescription(array $history, string $typeMouvement, $currentUserId): string
    {
        if (strtolower($typeMouvement) === "transfert") {
            if ((int) $history["idSource"] === (int) $currentUserId) {
                return "Transfert vers " . $this->getNumUtilisateur($history["idDestinataire"]);
            }

            return "Transfert reçu de " . $this->getNumUtilisateur($history["idSource"]);
        }

        if (strtolower($typeMouvement) === "depot") {
            return "Dépôt d'argent";
        }

        if (strtolower($typeMouvement) === "retrait") {
            return "Retrait d'argent";
        }

        return ucfirst($typeMouvement);
    }

    private function getNumUtilisateur($id)
    {
        if ($id === null || $id === "") {
            return "Inconnue";
        }

        $model = new CompteModel();
        $compte = $model->select("numero")->where("id", $id)->first();
        return $compte["numero"] ?? "Inconnue";
    }

    private function getTypeMouvement($id)
    {
        $model = new TypeMouvementModel();
        $mouvement = $model->select("type")->where("id", $id)->first();

        return $mouvement["type"] ?? "Indéfinie";
    }
}