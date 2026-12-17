<?php
namespace App\Controllers;

use App\Models\AccesBaseModel;
use Flight;

class Controller
{
    public function index(): void
    {
        $model = new AccesBaseModel(Flight::db());

        Flight::render('home', [ 'categories' => $model->getAllCategorie(), 'allProduit' => $model->getAllProduit(),]);
    }


}
