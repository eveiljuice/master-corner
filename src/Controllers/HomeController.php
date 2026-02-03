<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class HomeController extends Controller
{
    /**
     * Home page
     */
    public function index(): void
    {
        // Get latest products
        $newProducts = Product::getLatest(8);
        
        // Get popular products (by rating)
        $popularProducts = Product::getPopular(8);
        
        // Get featured artisans
        $artisans = User::getArtisans(4);
        
        // Get categories
        $categories = Category::all('sort_order ASC');
        
        $this->view('pages/home', [
            'title'           => 'Главная',
            'newProducts'     => $newProducts,
            'popularProducts' => $popularProducts,
            'artisans'        => $artisans,
            'categories'      => $categories,
        ]);
    }
    
    /**
     * About page
     */
    public function about(): void
    {
        $this->view('pages/about', [
            'title' => 'О проекте',
            'breadcrumbs' => [
                ['title' => 'О проекте'],
            ],
        ]);
    }
    
    /**
     * Contacts page
     */
    public function contacts(): void
    {
        $this->view('pages/contacts', [
            'title' => 'Контакты',
            'breadcrumbs' => [
                ['title' => 'Контакты'],
            ],
        ]);
    }
    
    /**
     * Handle contact form
     */
    public function sendContact(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        // In a real application, you would send an email here
        // For now, just show a success message
        \App\Core\Session::flash('success', 'Ваше сообщение отправлено! Мы ответим в ближайшее время.');
        $this->redirect('/contacts');
    }
    
    /**
     * Delivery page
     */
    public function delivery(): void
    {
        $this->view('pages/delivery', [
            'title' => 'Доставка и оплата',
            'breadcrumbs' => [
                ['title' => 'Доставка и оплата'],
            ],
        ]);
    }
    
    /**
     * FAQ page
     */
    public function faq(): void
    {
        $this->view('pages/faq', [
            'title' => 'Вопросы и ответы',
            'breadcrumbs' => [
                ['title' => 'FAQ'],
            ],
        ]);
    }
}
