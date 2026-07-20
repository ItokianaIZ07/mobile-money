<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeModel extends Model
{
    protected $table = "bareme";
    protected $primaryKey = "id";
    protected $returnType = "array";

    protected $allowedFields = [
        "montant_min",
        "montant_max",
        "frais",
        "id_type_mouvement"
    ];

    protected $validationRules = [
        "montant_min" => "required|integer",
        "montant_max" => "required|integer",
        "frais" => "required|decimal",
        "id_type_mouvement" => "required|integer"
    ];

    protected $validationMessages = [
        "montant_min" => [
            "required" => "Le montant minimum est obligatoire.",
            "integer" => "Le montant minimum doit être un entier."
        ],
        "montant_max" => [
            "required" => "Le montant maximum est obligatoire.",
            "integer" => "Le montant maximum doit être un entier."
        ],
        "frais" => [
            "required" => "Le frais est obligatoire.",
            "decimal" => "Le frais doit être un nombre."
        ],
        "id_type_mouvement" => [
            "required" => "Le type de mouvement est obligatoire.",
            "integer" => "Le type de mouvement est invalide."
        ]
    ];
}