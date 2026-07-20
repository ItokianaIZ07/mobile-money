<?php

namespace App\Models;


use CodeIgniter\Model;

class ProduitModel extends Model{
    protected $table = "produit";
    protected $allowedFields = ["designation", "prix", "quantiteStock"];

    protected $validationRules = [
        "designation"=>"required",
        "prix"=>"required|numeric|greater_than[0]",
        "quantiteSotck"=>"numeric"
    ];

    protected $validationMessages = [
        "designation"=> [
            "required"=>"Le designation du produit est obligatoire",
        ],
        "prix"=>[
            "required"=>"Le prix du produit est obligatoire",
            "greater_than[] 0"=>"Le prix doit être supérieur à 0"
        ]
    ];
}