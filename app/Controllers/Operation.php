<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TypeMouvementModel;
use App\Models\BaremeModel;

class Operation extends BaseController
{

    public function index()
    {
        $baremeModel = new BaremeModel();
        $typeModel = new TypeMouvementModel();


        $data = [];


        $data['bareme'] = $baremeModel
            ->select('
                bareme.id,
                bareme.montant_min,
                bareme.montant_max,
                bareme.frais,
                type_mouvement.nom
            ')
            ->join(
                'type_mouvement',
                'type_mouvement.id = bareme.id_type_mouvement',
                'left'
            )
            ->findAll();



        $data['types'] = $typeModel
            ->findAll();



        return view(
            '/operator/operation-types',
            $data
        );
    }





    /**
     * Création d'un type de mouvement
     */
    public function createTypeMouvement()
    {
        $typeModel = new TypeMouvementModel();


        $typeModel->insert([
            'nom' => $this->request->getPost('nom')
        ]);



        return redirect()
            ->to('/operator/operations')
            ->with(
                'success',
                'Type de mouvement créé avec succès.'
            );
    }





    /**
     * Création d'un barème
     */
    public function createBareme()
    {
        $baremeModel = new BaremeModel();



        $baremeModel->insert([

            'id_type_mouvement' =>
                $this->request->getPost('id_type_mouvement'),

            'montant_min' =>
                $this->request->getPost('montant_min'),

            'montant_max' =>
                $this->request->getPost('montant_max'),

            'frais' =>
                $this->request->getPost('frais')
        ]);



        return redirect()
            ->to('/operator/operations')
            ->with(
                'success',
                'Barème créé avec succès.'
            );
    }





    /**
     * Modification d'un barème
     */
    public function updateBareme($idBareme)
    {
        $baremeModel = new BaremeModel();



        $baremeModel->update(
            $idBareme,
            [

                'montant_min' =>
                    $this->request->getPost('montant_min'),

                'montant_max' =>
                    $this->request->getPost('montant_max'),

                'frais' =>
                    $this->request->getPost('frais')
            ]
        );



        return redirect()
            ->to('/operator/operations')
            ->with(
                'success',
                'Barème mis à jour avec succès.'
            );
    }





    /**
     * Suppression d'un barème
     */
    public function delete($idBareme)
    {
        $baremeModel = new BaremeModel();


        $baremeModel->delete($idBareme);



        return redirect()
            ->to('/operator/operations')
            ->with(
                'success',
                'Barème supprimé avec succès.'
            );
    }
}