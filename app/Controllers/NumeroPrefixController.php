<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NumeroPrefixModel;


class NumeroPrefixController extends BaseController
{

    public function index()
    {
        $model = new NumeroPrefixModel();

        $data['prefixes'] = $model->findAll();

        return view('/operator/prefixes', $data);
    }

    public function create()
    {
        $model = new NumeroPrefixModel();


        $model->insert([
            'prefix' => $this->request->getPost('prefix')
        ]);


        return redirect()
            ->to('/operator/prefixes')
            ->with('success','Prefix ajouté avec succès.');
    }

    public function update($id)
    {
        $model = new NumeroPrefixModel();


        $model->update($id, [
            'prefix' => $this->request->getPost('prefix')
        ]);


        return redirect()
            ->to('/operator/prefixes')
            ->with('success','Prefix modifié avec succès.');
    }

    public function delete($id)
    {
        $model = new NumeroPrefixModel();

        $model->delete($id);


        return redirect()
            ->to('/operator/prefixes')
            ->with('success','Prefix supprimé avec succès.');
    }

}