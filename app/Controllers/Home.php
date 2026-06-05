<?php

namespace App\Controllers;

use App\Models\ProductModel; 
class Home extends BaseController
{
    protected $productModel;

    function __construct(){
        helper(['number', 'form']);
      $this->productModel = new ProductModel();
    }

    public function index()
    {
        $products = $this->productModel->findAll(3);
        $data['products'] = $products;

        return view('v_home', $data);
    }

    //Method Profil
    public function profil()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return view('v_profil');
    }
}