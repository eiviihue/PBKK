<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table = 'product_images';
    protected $primaryKey = 'id_image';
    protected $allowedFields = ['id_product', 'image', 'is_primary'];
    protected $useTimestamps = false;
}
