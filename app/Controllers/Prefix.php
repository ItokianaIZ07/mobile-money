<?php

namespace App\Controllers;

use App\Models\PrefixModel;

class Prefix extends BaseController
{
    public function list()
    {
        $model = new PrefixModel();
        $prefixes = $model->select('prefix')->findAll();

        $values = [];
        foreach ($prefixes as $prefix) {
            $values[] = $prefix['prefix'];
        }

        return $this->response->setJSON([
            'prefixes' => $values
        ]);
    }
}
