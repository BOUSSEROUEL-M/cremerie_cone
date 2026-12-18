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

  /**
   * Affiche les détails d'une commande appartenant
   * à l'utilisateur connecté.
   */
  public function show($data = []){

    Auth::session();

    if(!isset($data['id']) || !is_numeric($data['id'])){
        return View::redirect('account/orders');
    }

    $order = new Order;
    $orderInfo = $order->selectId($data['id']);

    if(!$orderInfo || $orderInfo['user_id'] != $_SESSION['user_id']){
        return View::redirect('account/orders');
    }

    $items = $order->selectItems($data['id']);

    if(!$items){
        return View::redirect('account/orders');
    }

    $total = 0;

    foreach($items as $item){
        $total += $item['subtotal'];
    }

    return View::render('order/show', [
        'order' => $orderInfo,
        'items' => $items,
        'shop_name' => $items[0]['shop_name'],
        'total' => $total
    ]);
  }

}