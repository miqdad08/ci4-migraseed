<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\CustomerModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Home extends BaseController
{
    public function index()
    {
        $categoryModel   = new CategoryModel();
        $productModel    = new ProductModel();
        $customerModel   = new CustomerModel();
        $orderModel      = new OrderModel();
        $orderItemModel  = new OrderItemModel();

        $data = [
            'categories'  => $categoryModel->findAll(),
            'products'    => $productModel->findAll(),
            'customers'   => $customerModel->findAll(),
            'orders'      => $orderModel->findAll(),
            'orderItems'  => $orderItemModel->findAll(),
        ];

        return view('home/index', $data);
    }
}