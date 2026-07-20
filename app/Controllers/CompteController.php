<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompteModel;


class CompteController extends BaseController
{

    public function index()
    {

        $compteModel = new CompteModel();


        $data['comptes'] = $compteModel->select('compte.id,
                                                compte.numero,
                                                compte.solde,
                                                historique.date
                                            ')
                                            ->join(
                                                'historique',
                                                'historique.idSource = compte.id',
                                                'left'
                                            )
                                            ->orderBy(
                                                'historique.date',
                                                'DESC'
                                            )
                                            ->findAll();


        return view(
            '/operator/accounts',
            $data
        );
    }

}