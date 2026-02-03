<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\Cart;

class CartController extends Controller
{
    /**
     * Show cart
     */
    public function index(): void
    {
        Auth::requireAuth();
        
        $cart = Cart::getTotal(Auth::id());
        
        $this->view('cart/index', [
            'title'    => 'Корзина',
            'cart'     => $cart,
        ]);
    }
    
    /**
     * Add to cart
     */
    public function add(): void
    {
        Auth::requireAuth();
        
        if (!$this->validateCsrf()) {
            return;
        }
        
        $productId = (int)$this->post('product_id');
        $quantity = max(1, (int)$this->post('quantity', 1));
        
        if (Cart::addItem(Auth::id(), $productId, $quantity)) {
            Session::flash('success', 'Товар добавлен в корзину');
        } else {
            Session::flash('error', 'Не удалось добавить товар в корзину');
        }
        
        $this->back();
    }
    
    /**
     * Update quantity
     */
    public function update(): void
    {
        Auth::requireAuth();
        
        if (!$this->validateCsrf()) {
            return;
        }
        
        $productId = (int)$this->post('product_id');
        $quantity = (int)$this->post('quantity');
        
        if ($quantity <= 0) {
            Cart::removeItem(Auth::id(), $productId);
            Session::flash('success', 'Товар удалён из корзины');
        } else {
            Cart::updateQuantity(Auth::id(), $productId, $quantity);
            Session::flash('success', 'Количество обновлено');
        }
        
        $this->redirect('/cart');
    }
    
    /**
     * Remove from cart
     */
    public function remove(): void
    {
        Auth::requireAuth();
        
        if (!$this->validateCsrf()) {
            return;
        }
        
        $productId = (int)$this->post('product_id');
        
        Cart::removeItem(Auth::id(), $productId);
        Session::flash('success', 'Товар удалён из корзины');
        
        $this->redirect('/cart');
    }
}
