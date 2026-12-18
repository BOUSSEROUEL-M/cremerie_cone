<?php
namespace App\Controllers;

use App\Models\Review;
use App\Models\Shop;
use App\Providers\View;
use App\Providers\Auth;

class ReviewController{

    const MIN_RATING = 1;
    const MAX_RATING = 5;
    const MAX_COMMENT_LENGTH = 1000;

    // GET /reviews/create?shop_id=3  →  formulaire d'avis
    public function create($data = []){

        Auth::session();

        $shop = $this->reviewableShop($data);

        if(!$shop){
            return View::redirect('');
        }

        return View::render('review/create', [
            'shop'   => $shop,
            'review' => ['rating' => '', 'comment' => ''],
            'errors' => []
        ]);
    }

    // POST /reviews  →  enregistre l'avis, puis retour à la crèmerie
    public function store(array $data){

        Auth::session();

        $shop = $this->reviewableShop($data);

        if(!$shop){
            return View::redirect('');
        }

        $rating = is_string($data['rating'] ?? null) ? trim($data['rating']) : '';
        $comment = is_string($data['comment'] ?? null) ? trim($data['comment']) : '';
        $errors = [];

        if(!ctype_digit($rating)
            || (int)$rating < self::MIN_RATING
            || (int)$rating > self::MAX_RATING){
            $errors['rating'] = 'Choisissez une note de 1 à 5.';
        }

        if($comment === ''){
            $errors['comment'] = 'Le commentaire est obligatoire.';
        }elseif(mb_strlen($comment) > self::MAX_COMMENT_LENGTH){
            $errors['comment'] = 'Le commentaire ne doit pas dépasser 1000 caractères.';
        }

        if($errors){
            http_response_code(422);

            return View::render('review/create', [
                'shop'   => $shop,
                'review' => ['rating' => $rating, 'comment' => $comment],
                'errors' => $errors
            ]);
        }

        $review = new Review;
        $review->add($_SESSION['user_id'], $shop['id'], (int)$rating, $comment);

        return View::redirect('shops/show?id='.$shop['id'].'#reviews');
    }

    // La crèmerie existe, est active, n'appartient pas à l'utilisateur,
    // et l'utilisateur n'a pas encore donné son avis
    private function reviewableShop(array $data){

        if(!isset($data['shop_id']) || !ctype_digit((string)$data['shop_id'])){
            return false;
        }

        $shop = new Shop;
        $currentShop = $shop->selectId($data['shop_id']);

        if(!$currentShop || $currentShop['is_active'] == 0){
            return false;
        }

        if($currentShop['owner_id'] == $_SESSION['user_id']){
            return false;
        }

        $review = new Review;

        if($review->hasReviewed($_SESSION['user_id'], $currentShop['id'])){
            return false;
        }

        return $currentShop;
    }
}