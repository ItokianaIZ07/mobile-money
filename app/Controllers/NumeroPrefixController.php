<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NumeroPrefixModel;

class NumeroPrefixController extends BaseController
{
    public function index()
    {
        $model = new NumeroPrefixModel();

        $data['prefixesOwn']   = $model->getOwnPrefixes();
        $data['prefixesOther'] = $model->getOtherPrefixes();

        return view('/operator/prefixes', $data);
    }

    public function create()
    {
        $model = new NumeroPrefixModel();
        $isOwn = $this->request->getPost('is_own') ? 1 : 0;

        $model->insert([
            'prefix'         => $this->request->getPost('prefix'),
            'is_own'         => $isOwn,
            'nom_operateur'  => $isOwn ? null : $this->request->getPost('nom_operateur'),
            'commission_pct' => $isOwn ? null : $this->request->getPost('commission_pct'),
        ]);

        return redirect()->to('/operator/prefixes')->with('success', 'Prefix ajouté avec succès.');
    }

    public function update($id)
    {
        $model = new NumeroPrefixModel();
        $isOwn = $this->request->getPost('is_own') ? 1 : 0;

        $model->update($id, [
            'prefix'         => $this->request->getPost('prefix'),
            'is_own'         => $isOwn,
            'nom_operateur'  => $isOwn ? null : $this->request->getPost('nom_operateur'),
            'commission_pct' => $isOwn ? null : $this->request->getPost('commission_pct'),
        ]);

        return redirect()->to('/operator/prefixes')->with('success', 'Prefix modifié avec succès.');
    }

    public function delete($id)
    {
        (new NumeroPrefixModel())->delete($id);
        return redirect()->to('/operator/prefixes')->with('success', 'Prefix supprimé avec succès.');
    }
}