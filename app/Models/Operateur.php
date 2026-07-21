<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\OperateurModel;

class Operateur extends BaseController
{
    public function index()
    {
        $model = new OperateurModel();

        $data['operateurs'] = $model->findAll();

        return view(
            '/operator/operateurs',
            $data
        );
    }

    public function create()
    {
        $model = new OperateurModel();

        $model->insert([
            'nom'        => $this->request->getPost('nom'),
            'is_own'     => 0,
            'commission' => $this->request->getPost('commission')
        ]);

        return redirect()
            ->to('/operator/operateurs')
            ->with(
                'success',
                'Opérateur ajouté avec succès.'
            );
    }

    public function update($id)
    {
        $model = new OperateurModel();

        $operateur = $model->find($id);

        if (!$operateur) {
            return redirect()
                ->to('/operator/operateurs')
                ->with('success', 'Opérateur introuvable.');
        }

        if ((bool)$operateur['is_own']) {
            return redirect()
                ->to('/operator/operateurs')
                ->with('success', "L'opérateur MoneyLink ne peut pas être modifié ici.");
        }

        $model->update($id, [
            'nom'        => $this->request->getPost('nom'),
            'commission' => $this->request->getPost('commission')
        ]);

        return redirect()
            ->to('/operator/operateurs')
            ->with(
                'success',
                'Opérateur modifié avec succès.'
            );
    }

    public function delete($id)
    {
        $model = new OperateurModel();

        $operateur = $model->find($id);

        if ($operateur && (bool)$operateur['is_own']) {
            return redirect()
                ->to('/operator/operateurs')
                ->with('success', "L'opérateur MoneyLink ne peut pas être supprimé.");
        }

        $model->delete($id);

        return redirect()
            ->to('/operator/operateurs')
            ->with(
                'success',
                'Opérateur supprimé avec succès.'
            );
    }
}