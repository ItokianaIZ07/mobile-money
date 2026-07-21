<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EpargneModel;

class EpargneController extends BaseController
{
    public function index()
    {
        return view('/client/epargne');
    }

    public function create()
    {
        $model = new EpargneModel();

        $id = session()->get("idUtilisateur");
        $epargnePct = $this->request->getPost('epargne_pct');
        $epargne = $model->select("id")
            ->where("id_compte", $id)
            ->first();
        if(!$epargne){
            $model->insert([
                'id_compte'         => $id,
                'epargne_pct'         => $epargnePct,
                'epargne_solde'       => 0.0
            ]);
        } else {
            $model->update($epargne["id"], [
                'epargne_pct'         => $epargnePct,
            ]);
        }

        return redirect()->to('/client/epargne')->with('success', 'Epargne ajouté avec succès.');
    }
}