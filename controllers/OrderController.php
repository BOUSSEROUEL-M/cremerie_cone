<?php
namespace App\Controllers;

use App\Models\Order;
use App\Providers\View;
use App\Providers\Auth;

class OrderController{

  /**
   * Affiche l'historique des commandes de l'utilisateur connecté.
   */
  public function index(){

    Auth::session();

    if($_SESSION['user_privilege'] != 'client' &&
        $_SESSION['user_privilege'] != 'proprietaire'){

        return View::redirect('');
    }

    $order = new Order;
    $orders = $order->selectByUser($_SESSION['user_id']);

    return View::render('order/index', [
        'orders' => $orders
    ]);
  }
}