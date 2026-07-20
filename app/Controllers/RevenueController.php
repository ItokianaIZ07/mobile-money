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
            'kpi'         => $revenueModel->getKpi(),
            'monthlyRevenue'     => $revenueModel->getMonthlyRevenue(),
            'byOperator'  => $revenueModel->getRevenue()
        ];
        $data['revenue'] = $revenueModel->getRevenue();

        return view('operator/revenue', $data);
    }
}