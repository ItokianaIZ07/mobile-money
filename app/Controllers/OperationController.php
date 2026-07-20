<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TypeMouvementModel;
use App\Models\BaremeModel;

class OperationController extends BaseController
{
    public function index()
    {
        $baremeModel = new BaremeModel();

        $data = [];

        $data['bareme'] = $baremeModel
            ->select('
                bareme.id,
                bareme.montant_min,
                bareme.montant_max,
                bareme.frais,
                typeMouvement.type
            ')
            ->join(
                'typeMouvement',
                'typeMouvement.id = bareme.id_type_mouvement',
                'left'
            )
            ->findAll();

            $typeModel = new TypeMouvementModel();

        $data['types'] = $typeModel->findAll();


        return view('/operator/operation-types', $data);
    }
    public function createTypeMouvement()
    {
        $typeModel = new TypeMouvementModel();

        $typeModel->insert([
            'type' => $this->request->getPost('type')
        ]);

        return redirect()
            ->to('/operator/operations')
            ->with('success', 'Type de mouvement créé avec succès.');
    }
    public function createBareme()
    {
        $baremeModel = new BaremeModel();

        $baremeModel->insert([
            'id_type_mouvement' => $this->request->getPost('id_type_mouvement'),
            'montant_min'       => $this->request->getPost('montant_min'),
            'montant_max'       => $this->request->getPost('montant_max'),
            'frais'             => $this->request->getPost('frais')
        ]);


        return redirect()
            ->to('/operator/operations')
            ->with('success', 'Barème créé avec succès.');
    }

    public function updateBareme($idBareme)
    {
        $baremeModel = new BaremeModel();


        $baremeModel->update($idBareme, [
            'montant_min' => $this->request->getPost('montant_min'),
            'montant_max' => $this->request->getPost('montant_max'),
            'frais'       => $this->request->getPost('frais')
        ]);


        return redirect()
            ->to('/operator/operations')
            ->with('success', 'Barème mis à jour avec succès.');
    }

    public function delete($idBareme)
    {
        $baremeModel = new BaremeModel();

        $baremeModel->delete($idBareme);


        return redirect()
            ->to('/operator/operations')
            ->with('success', 'Barème supprimé avec succès.');
    }
}