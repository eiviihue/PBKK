<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'order_number', 'recipient_name', 'phone', 'address', 'subtotal', 'shipping_cost', 'total', 'order_status'];
    protected $useTimestamps = true;
}
