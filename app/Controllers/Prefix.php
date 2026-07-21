<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PrefixModel;
use App\Models\OperateurModel;

class Prefix extends BaseController
{
    public function index()
    {
        $model = new PrefixModel();
        $operateurModel = new OperateurModel();

        $data['prefixes'] = $model
            ->select('
                prefix.id,
                prefix.prefix,
                prefix.id_operateur,
                operateur.nom as nom_operateur,
                operateur.is_own,
                operateur.commission
            ')
            ->join(
                'operateur',
                'operateur.id = prefix.id_operateur',
                'left'
            )
            ->findAll();
        $data['operateurs'] = $operateurModel->findAll();


        return view(
            '/operator/prefixes',
            $data
        );
    }

    public function create()
    {
        $model = new PrefixModel();

        $model->insert([
            'prefix'       => $this->request->getPost('prefix'),
            'id_operateur' => $this->request->getPost('id_operateur')
        ]);


        return redirect()
            ->to('/operator/prefixes')
            ->with(
                'success',
                'Préfix ajouté avec succès.'
            );
    }

    public function update($id)
    {
        $model = new PrefixModel();

        $model->update($id, [
            'prefix'       => $this->request->getPost('prefix'),
            'id_operateur' => $this->request->getPost('id_operateur')
        ]);


        return redirect()
            ->to('/operator/prefixes')
            ->with(
                'success',
                'Préfix modifié avec succès.'
            );
    }

    public function delete($id)
    {
        $model = new PrefixModel();

        $model->delete($id);


        return redirect()
            ->to('/operator/prefixes')
            ->with(
                'success',
                'Préfix supprimé avec succès.'
            );
    }
    public function list()
    {
        $model = new PrefixModel();

        $prefixes = $model
            ->select('prefix')
            ->findAll();

        $values = [];

        foreach ($prefixes as $prefix) {
            $values[] = $prefix['prefix'];
        }

        return $this->response->setJSON([
            'prefixes' => $values
        ]);
    }
    public function listOwn()
    {
        $model = new PrefixModel();

        $prefixes = $model
            ->select('prefix.prefix')
            ->join(
                'operateur',
                'operateur.id = prefix.id_operateur'
            )
            ->where('operateur.is_own', 1)
            ->findAll();

        $values = [];

        foreach ($prefixes as $prefix) {
            $values[] = $prefix['prefix'];
        }

        return $this->response->setJSON([
            'prefixes' => $values
        ]);
    }
}