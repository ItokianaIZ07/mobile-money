<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AchatModel;
use App\Models\CaisseModel;
use App\Models\ProduitModel;

class Achat extends BaseController {
    public function index()
    {
        $achatModel = new AchatModel();
        $produitModel = new ProduitModel();
        $caisse = session()->get("caisse");
        $data['produits'] = $produitModel->findAll();
        $data["caisse"] = $caisse;

        return view('achat', $data);
    }

    public function create(){
        $caisseModel = new CaisseModel();
        $AchatModel = new AchatModel();
        $produitModel = new ProduitModel();

        $achat = $this->request->getJSON(true);
        $caisseNumber = session()->get("caisse");
        $caisse = $caisseModel->where('numero', $caisseNumber)->first();
        if(empty($achat) || !is_array($achat)){
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Aucune donnee recue']);
        }

        $achatModel = new AchatModel();

        foreach($achat as $item){
            if(!isset($item['id_produit']) || !isset($caisse['id']) || !isset($item['quantite'])){
                return $this->response->setStatusCode(400)->setJSON(['error' => 'Donnee incomplete']);
            }
            $produitModel->where("id", $item["id_produit"])->decrement("quantiteStock", $item["quantite"]);

            $data = [
                'produit_id' => $item['id_produit'],
                'caisse_id'  => $caisse['id'],
                'quantite'   => $item['quantite'],
            ];
            $achatModel->insert($data);
        }

        return $this->response->setStatusCode(201)->setJSON(['message' => 'Achats crees avec succes']);

    }
}
