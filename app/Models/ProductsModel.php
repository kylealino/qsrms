<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductsModel extends Model
{
    protected $db;

    public function __construct(){
        parent::__construct();
        $this->session = session();
        $this->request = \Config\Services::request();
        $this->db = \Config\Database::connect();
        $this->cuser = $this->session->get('__xsys_myuserzicas__');
    }

    public function updateProduct() { 
        $product_id = $this->request->getPost('product_id');
        $product_name = $this->request->getPost('product_name');
        $category = $this->request->getPost('category');
        $purchase_price = $this->request->getPost('purchase_price');
        $selling_price = $this->request->getPost('selling_price');

        if(empty($product_id) || empty($product_name) || empty($category) || empty($purchase_price) || empty($selling_price)){
            return ['status' => 'error', 'message' => 'All fields are required!'];
        }

        // Check if product exists
        $check = $this->db->query("
            SELECT product_id FROM tbl_products 
            WHERE product_id = ? AND status = 'ACTIVE'
        ", [$product_id]);

        if($check->getNumRows() == 0) {
            return ['status' => 'error', 'message' => 'Product not found!'];
        }

        // Update product
        $query = $this->db->query("
            UPDATE `tbl_products`
            SET 
                `product_name` = ?,
                `category` = ?,
                `purchase_price` = ?,
                `selling_price` = ?
            WHERE `product_id` = ?
        ", [
            $product_name,
            $category,
            $purchase_price,
            $selling_price,
            $product_id
        ]);

        if ($query) {
            return ['status' => 'success', 'message' => $product_name . ' Updated Successfully!'];
        } else {
            return ['status' => 'error', 'message' => 'An error occurred while updating.'];
        }
    }
}