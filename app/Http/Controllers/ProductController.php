<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public $prod =[
        "prodname" => "keyborad",
        "prodprice" => "4500",
        "proddesc" => "dell gaming keyborad for gamer childrens"
        ]; //public keyword --> used any where in and outside of class

// private $nums = 2; // private keyword ----> only used in class


public function viewproducts()
{
    $prod =[
        [
        'prodname' => 'keyboard',
        'prodprice' => '4500',
        'proddesc' => 'dell gaming keyboard  for children',
    ],
         [
        'prodname' => 'mouse',
        'prodprice' => '1200',
        'proddesc' => 'dell gaming mouse for children',
    ],
         [
        'prodname' => 'LCD',
        'prodprice' => '12000',
        'proddesc' => 'dell gaming LCD  for children',
    ],
    ];

    return view('viewproducts' , ["prod" =>$prod]);
}


}


