<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ProductsController extends BaseController
{
    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->productsModel = model('App\Models\ProductsModel');
        $this->db = \Config\Database::connect();
        $this->session = session();
        $this->cuser = $this->session->get('__xsys_myuserzicas__');
    }

    public function index() {
        
        $meaction = $this->request->getPostGet('meaction');

        switch ($meaction) {
            case 'MAIN': 
                return view('products/products-main');
                break;

            case 'UPDATE-PRODUCT': 
                $result = $this->productsModel->updateProduct();
                return $this->response->setJSON($result);
                break;
        }
    }
}