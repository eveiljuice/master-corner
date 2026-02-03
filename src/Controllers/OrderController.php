<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Cart;
use App\Models\Order;
use App\Models\User;

class OrderController extends Controller
{
    /**
     * Checkout page
     */
    public function checkout(): void
    {
        Auth::requireAuth();
        
        $validation = Cart::validateForCheckout(Auth::id());
        
        if (!empty($validation['errors'])) {
            foreach ($validation['errors'] as $error) {
                Session::flash('error', $error);
            }
        }
        
        if (empty($validation['items'])) {
            Session::flash('error', 'Корзина пуста');
            $this->redirect('/cart');
            return;
        }
        
        $cart = Cart::getTotal(Auth::id());
        $user = User::find(Auth::id());
        
        $this->view('orders/checkout', [
            'title' => 'Оформление заказа',
            'cart'  => $cart,
            'user'  => $user,
        ]);
    }
    
    /**
     * Create order
     */
    public function store(): void
    {
        Auth::requireAuth();
        
        if (!$this->validateCsrf()) {
            return;
        }
        
        $data = $this->post();
        $user = User::find(Auth::id());
        
        $validator = Validator::make($data)
            ->required('delivery_address', 'Введите адрес доставки')
            ->minLength('delivery_address', 10, 'Адрес слишком короткий')
            ->required('contact_phone', 'Введите номер телефона')
            ->required('confirm_password', 'Введите пароль для подтверждения');
        
        // Verify password
        if (!User::verifyPassword($user, $data['confirm_password'] ?? '')) {
            $validator->addError('confirm_password', 'Неверный пароль');
        }
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/checkout');
            return;
        }
        
        // Validate cart
        $validation = Cart::validateForCheckout(Auth::id());
        
        if (empty($validation['items'])) {
            Session::flash('error', 'Корзина пуста');
            $this->redirect('/cart');
            return;
        }
        
        // Create order
        $orderId = Order::createFromCart(Auth::id(), $validation['items'], [
            'delivery_address' => $data['delivery_address'],
            'contact_phone'    => $data['contact_phone'],
            'notes'            => $data['notes'] ?? null,
        ]);
        
        if (!$orderId) {
            Session::flash('error', 'Ошибка при создании заказа. Попробуйте ещё раз.');
            $this->redirect('/checkout');
            return;
        }
        
        Session::flash('success', 'Заказ #' . $orderId . ' успешно создан!');
        $this->redirect('/orders/' . $orderId);
    }
    
    /**
     * Orders list
     */
    public function index(): void
    {
        Auth::requireAuth();
        
        $page = max(1, (int)$this->get('page', 1));
        $orders = Order::getByBuyer(Auth::id(), $page);
        
        $this->view('orders/index', [
            'title'  => 'Мои заказы',
            'orders' => $orders,
        ]);
    }
    
    /**
     * Show order
     */
    public function show(string $id): void
    {
        Auth::requireAuth();
        
        $order = Order::getWithItems((int)$id);
        
        if (!$order || $order['buyer_id'] != Auth::id()) {
            Session::flash('error', 'Заказ не найден');
            $this->redirect('/orders');
            return;
        }
        
        $this->view('orders/show', [
            'title' => 'Заказ #' . $order['id'],
            'order' => $order,
        ]);
    }
    
    /**
     * Cancel order
     */
    public function cancel(string $id): void
    {
        Auth::requireAuth();
        
        if (!$this->validateCsrf()) {
            return;
        }
        
        if (Order::cancel((int)$id, Auth::id())) {
            Session::flash('success', 'Заказ отменён');
        } else {
            Session::flash('error', 'Не удалось отменить заказ. Возможно, он уже в обработке.');
        }
        
        $this->redirect('/orders/' . $id);
    }
}
