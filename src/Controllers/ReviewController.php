<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * Store a review
     */
    public function store(): void
    {
        Auth::requireAuth();
        
        if (!$this->validateCsrf()) {
            return;
        }
        
        $data = $this->post();
        
        $validator = Validator::make($data)
            ->required('order_item_id', 'Ошибка: не указан товар')
            ->required('product_id', 'Ошибка: не указан товар')
            ->required('rating', 'Выберите оценку')
            ->in('rating', ['1', '2', '3', '4', '5'], 'Неверная оценка');
        
        // Check if can review
        if (!Review::canReview((int)$data['order_item_id'], Auth::id())) {
            Session::flash('error', 'Вы не можете оставить отзыв на этот товар');
            $this->back();
            return;
        }
        
        if ($validator->fails()) {
            Session::flash('error', $validator->firstError());
            $this->back();
            return;
        }
        
        // Create review
        Review::createReview([
            'product_id'    => (int)$data['product_id'],
            'buyer_id'      => Auth::id(),
            'order_item_id' => (int)$data['order_item_id'],
            'rating'        => (int)$data['rating'],
            'comment'       => $data['comment'] ?? null,
        ]);
        
        Session::flash('success', 'Спасибо за отзыв!');
        $this->back();
    }
}
