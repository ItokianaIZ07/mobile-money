<?php
namespace App\Models;

use CodeIgniter\Model;

class CaisseModel extends Model{
    protected $table = "caisse";
    protected $allowedFields = ["numero"];

    protected $validationRules = [
        "numero"=>"required|min_length[5]",
    ];

    protected $validationMessages = [
        "designation"=> [
            "required"=>"Le numero de la caisse est obligatoire",
            "min_length[5]"=>"La longueur du numéro doit être supérieur à 5"
        ],
    ];
}