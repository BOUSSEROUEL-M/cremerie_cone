<?php
namespace App\Models;

use App\Models\CRUD;

class Review extends CRUD{

    protected $table = 'reviews';
    protected $primaryKey = 'shop_id';

    // Enregistre l'avis d'un utilisateur sur une crèmerie
    public function add($userId, $shopId, $rating, $comment):bool{
        $sql = "INSERT INTO reviews (user_id, shop_id, rating, comment)
                VALUES (:user_id, :shop_id, :rating, :comment)";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->bindValue(':rating', $rating);
        $stmt->bindValue(':comment', $comment);
        return $stmt->execute();
    }

    // Vérifie si l'utilisateur a déjà donné son avis sur la crèmerie
    public function hasReviewed($userId, $shopId):bool{
        $sql = "SELECT 1 FROM reviews
                WHERE user_id = :user_id AND shop_id = :shop_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    // Avis d'une crèmerie, du plus récent au plus ancien, avec le prénom de l'auteur
    public function selectByShop($shopId):array{
        $sql = "SELECT reviews.rating, reviews.comment, reviews.created_at,
                       users.first_name
                FROM reviews
                INNER JOIN users ON reviews.user_id = users.id
                WHERE reviews.shop_id = :shop_id
                ORDER BY reviews.created_at DESC";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Nombre d'avis et note moyenne d'une crèmerie
    public function summary($shopId):array{
        $sql = "SELECT COUNT(*) AS count, AVG(rating) AS average
                FROM reviews
                WHERE shop_id = :shop_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}