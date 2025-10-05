<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'productos';     // Nombre de la tabla en MySQL
    protected $primaryKey = 'id';            // Clave primaria

    protected $allowedFields = [
        'nombre',
        'descripcion',
        'precio',
        'stock'
    ];

    // Para devolver resultados como arrays
    protected $returnType = 'array';
}
