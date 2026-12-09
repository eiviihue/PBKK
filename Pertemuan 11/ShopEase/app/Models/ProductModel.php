<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_product';
    protected $allowedFields = ['id_category', 'name', 'slug', 'description', 'price', 'stock', 'image', 'status'];
    protected $useTimestamps = true;
}
