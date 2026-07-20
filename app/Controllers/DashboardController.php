<?php

namespace App\Controllers\Operateur;

use App\Controllers\BaseController;
use CodeIgniter\Database\ConnectionInterface;

class DashboardController extends BaseController
{
    protected ConnectionInterface $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function gains()
    {
        $data['gains'] = $this->db->table('vue_gains_operateur')->get()->getResultArray();
        return view('operateur/dashboard/gains', $data);
    }

    public function comptesClients()
    {
        $data['comptes'] = $this->db->table('vue_comptes_clients')->get()->getResultArray();
        return view('operateur/dashboard/comptes', $data);
    }
}
