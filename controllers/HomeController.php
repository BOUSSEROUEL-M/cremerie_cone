<?php
namespace App\Controllers;

use App\Providers\View;
use App\Models\Shop;
use App\Models\Province;
use App\Models\City;

class HomeController{

    // GET /  →  page d'accueil avec la liste des crèmeries
    public function index($data = []){
        $filters = $this->readFilters($data);

        $shop = new Shop;
        $shops = $shop->search($filters);

        $province = new Province;
        $provinces = $province->select('name');

        $city = new City;
        $cities = $city->select('name');

        return View::render('home', [
            'shops'     => $shops,
            'provinces' => $provinces,
            'cities'    => $cities,
            'filters'   => $filters
        ]);
    }

    // GET /api/shops?search=...  →  { "shops": [...] }
    public function search($data = []){
        header('Content-Type: application/json');

        $filters = $this->readFilters($data);

        $shop = new Shop;
        $shops = $shop->search($filters);

                echo json_encode(['shops' => $shops], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Garde seulement les critères attendus, avec leur valeur par défaut
    private function readFilters(array $data):array{
        $filters = [
            'search'      => '',
            'province_id' => '',
            'city_id'     => '',
            'sort'        => 'name'
        ];

        foreach($filters as $key => $default){
            if(isset($data[$key]) && is_string($data[$key])){
                $filters[$key] = trim($data[$key]);
            }
        }

        return $filters;
    }
}