<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RevenueModel;

class RevenueController extends BaseController
{
    public function index()
    {
        $revenueModel = new RevenueModel();

        $data = [
            'kpi'            => $revenueModel->getKpi(),
            'monthlyRevenue' => $revenueModel->getMonthlyRevenue(),
            'byNetwork'      => $revenueModel->getRevenueByNetwork(),
            'toSettle'       => $revenueModel->getAmountsToSettle(),
        ];

        return view('/operator/revenue', $data);
    }
}