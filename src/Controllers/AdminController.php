<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Core\Database;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\Review;

class AdminController extends Controller
{
    public function __construct()
    {
        Auth::requireAdmin();
    }
    
    /**
     * Dashboard
     */
    public function index(): void
    {
        // Get stats
        $stats = [
            'users'      => User::count(),
            'products'   => Product::count(),
            'orders'     => Order::count(),
            'revenue'    => $this->getTotalRevenue(),
        ];
        
        $recentOrders = Order::getForAdmin(1, 5);
        
        $this->view('admin/index', [
            'title'        => 'Дашборд',
            'pageTitle'    => 'Дашборд',
            'stats'        => $stats,
            'recentOrders' => $recentOrders['items'],
            'layout'       => 'layouts/admin',
        ]);
    }
    
    private function getTotalRevenue(): float
    {
        $result = Database::fetch(
            "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status = 'delivered'"
        );
        return (float)($result['total'] ?? 0);
    }
    
    // ==================== USERS ====================
    
    /**
     * Users list
     */
    public function users(): void
    {
        $page = max(1, (int)$this->get('page', 1));
        $search = $this->get('search', '');
        $role = $this->get('role', '');
        
        $users = User::getForAdmin($page, 20, $search, $role);
        
        $this->view('admin/users/index', [
            'title'         => 'Пользователи',
            'pageTitle'     => 'Пользователи',
            'users'         => $users,
            'search'        => $search,
            'currentRole'   => $role,
            'layout'        => 'layouts/admin',
        ]);
    }
    
    /**
     * Update user role
     */
    public function updateRole(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $role = $this->post('role');
        
        if (User::updateRole((int)$id, $role)) {
            Session::flash('success', 'Роль пользователя изменена');
        } else {
            Session::flash('error', 'Ошибка при изменении роли');
        }
        
        $this->redirect('/admin/users');
    }
    
    /**
     * Toggle user block status
     */
    public function toggleBlock(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        // Don't allow blocking yourself
        if ((int)$id === Auth::id()) {
            Session::flash('error', 'Нельзя заблокировать себя');
            $this->redirect('/admin/users');
            return;
        }
        
        if (User::toggleBlock((int)$id)) {
            Session::flash('success', 'Статус пользователя изменён');
        } else {
            Session::flash('error', 'Ошибка');
        }
        
        $this->redirect('/admin/users');
    }
    
    // ==================== CATEGORIES ====================
    
    /**
     * Categories list
     */
    public function categories(): void
    {
        $categories = Category::getAllWithCounts();
        
        $this->view('admin/categories/index', [
            'title'      => 'Категории',
            'pageTitle'  => 'Категории',
            'categories' => $categories,
            'layout'     => 'layouts/admin',
        ]);
    }
    
    /**
     * Create category form
     */
    public function createCategory(): void
    {
        $this->view('admin/categories/form', [
            'title'     => 'Добавить категорию',
            'pageTitle' => 'Добавить категорию',
            'category'  => null,
            'layout'    => 'layouts/admin',
        ]);
    }
    
    /**
     * Store category
     */
    public function storeCategory(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $data = $this->post();
        
        $validator = Validator::make($data)
            ->required('name', 'Введите название категории')
            ->maxLength('name', 100, 'Название слишком длинное');
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/admin/categories/add');
            return;
        }
        
        Category::createCategory([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order'  => (int)($data['sort_order'] ?? 0),
        ]);
        
        Session::flash('success', 'Категория создана');
        $this->redirect('/admin/categories');
    }
    
    /**
     * Edit category form
     */
    public function editCategory(string $id): void
    {
        $category = Category::find((int)$id);
        
        if (!$category) {
            Session::flash('error', 'Категория не найдена');
            $this->redirect('/admin/categories');
            return;
        }
        
        $this->view('admin/categories/form', [
            'title'     => 'Редактировать категорию',
            'pageTitle' => 'Редактировать категорию',
            'category'  => $category,
            'layout'    => 'layouts/admin',
        ]);
    }
    
    /**
     * Update category
     */
    public function updateCategory(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $category = Category::find((int)$id);
        
        if (!$category) {
            Session::flash('error', 'Категория не найдена');
            $this->redirect('/admin/categories');
            return;
        }
        
        $data = $this->post();
        
        $validator = Validator::make($data)
            ->required('name', 'Введите название категории')
            ->maxLength('name', 100, 'Название слишком длинное');
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/admin/categories/' . $id . '/edit');
            return;
        }
        
        Category::update((int)$id, [
            'name'        => $data['name'],
            'slug'        => slugify($data['name']),
            'description' => $data['description'] ?? null,
            'sort_order'  => (int)($data['sort_order'] ?? 0),
        ]);
        
        Session::flash('success', 'Категория обновлена');
        $this->redirect('/admin/categories');
    }
    
    /**
     * Delete category
     */
    public function deleteCategory(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        if (!Category::canDelete((int)$id)) {
            Session::flash('error', 'Нельзя удалить категорию с товарами');
            $this->redirect('/admin/categories');
            return;
        }
        
        Category::delete((int)$id);
        Session::flash('success', 'Категория удалена');
        $this->redirect('/admin/categories');
    }
    
    // ==================== PRODUCTS ====================
    
    /**
     * Products list
     */
    public function products(): void
    {
        $page = max(1, (int)$this->get('page', 1));
        $products = Product::getCatalog([], $page, 20);
        
        $this->view('admin/products/index', [
            'title'     => 'Товары',
            'pageTitle' => 'Товары',
            'products'  => $products,
            'layout'    => 'layouts/admin',
        ]);
    }
    
    /**
     * Hide/show product
     */
    public function hideProduct(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $product = Product::find((int)$id);
        if ($product) {
            Product::update((int)$id, [
                'is_visible' => $product['is_visible'] ? 0 : 1
            ]);
            Session::flash('success', $product['is_visible'] ? 'Товар скрыт' : 'Товар показан');
        }
        
        $this->redirect('/admin/products');
    }
    
    /**
     * Delete product
     */
    public function deleteProduct(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        // Delete images
        $images = Product::getImages((int)$id);
        $uploader = new \App\Core\FileUploader();
        foreach ($images as $image) {
            $uploader->delete($image['file_path']);
        }
        
        Product::delete((int)$id);
        Session::flash('success', 'Товар удалён');
        $this->redirect('/admin/products');
    }
    
    // ==================== REVIEWS ====================
    
    /**
     * Reviews list
     */
    public function reviews(): void
    {
        $page = max(1, (int)$this->get('page', 1));
        $reviews = Review::getForAdmin($page);
        
        $this->view('admin/reviews/index', [
            'title'     => 'Отзывы',
            'pageTitle' => 'Отзывы',
            'reviews'   => $reviews,
            'layout'    => 'layouts/admin',
        ]);
    }
    
    /**
     * Hide/show review
     */
    public function hideReview(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        Review::toggleVisibility((int)$id);
        Session::flash('success', 'Статус отзыва изменён');
        $this->redirect('/admin/reviews');
    }
    
    /**
     * Delete review
     */
    public function deleteReview(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        Review::delete((int)$id);
        Session::flash('success', 'Отзыв удалён');
        $this->redirect('/admin/reviews');
    }
    
    // ==================== ORDERS ====================
    
    /**
     * Orders list
     */
    public function orders(): void
    {
        $page = max(1, (int)$this->get('page', 1));
        $status = $this->get('status', '');
        
        $orders = Order::getForAdmin($page, 20, $status);
        
        $this->view('admin/orders/index', [
            'title'         => 'Заказы',
            'pageTitle'     => 'Заказы',
            'orders'        => $orders,
            'currentStatus' => $status,
            'layout'        => 'layouts/admin',
        ]);
    }
}
