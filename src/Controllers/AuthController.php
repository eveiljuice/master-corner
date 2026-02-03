<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Auth;
use App\Core\Validator;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }
        
        $this->view('auth/login', [
            'title' => 'Вход'
        ]);
    }
    
    /**
     * Process login
     */
    public function login(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $validator = Validator::make($this->post())
            ->required('identifier', 'Введите email или логин')
            ->required('password', 'Введите пароль');
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $this->post());
            $this->redirect('/login');
            return;
        }
        
        $identifier = $this->post('identifier');
        $password = $this->post('password');
        
        // Find user by email or username
        $user = User::findByEmailOrUsername($identifier);
        
        if (!$user) {
            Session::flash('error', 'Неверный логин или пароль');
            $this->withErrors([], ['identifier' => $identifier]);
            $this->redirect('/login');
            return;
        }
        
        // Check if blocked
        if (User::isBlocked($user)) {
            Session::flash('error', 'Ваш аккаунт заблокирован');
            $this->redirect('/login');
            return;
        }
        
        // Verify password
        if (!User::verifyPassword($user, $password)) {
            Session::flash('error', 'Неверный логин или пароль');
            $this->withErrors([], ['identifier' => $identifier]);
            $this->redirect('/login');
            return;
        }
        
        // Login successful
        Auth::login($user);
        Session::flash('success', 'Добро пожаловать, ' . $user['full_name'] . '!');
        
        // Redirect based on role
        if ($user['role'] === 'admin') {
            $this->redirect('/admin');
        } elseif ($user['role'] === 'artisan') {
            $this->redirect('/workshop');
        } else {
            $this->redirect('/');
        }
    }
    
    /**
     * Show registration form
     */
    public function registerForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }
        
        $this->view('auth/register', [
            'title' => 'Регистрация'
        ]);
    }
    
    /**
     * Process registration
     */
    public function register(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $data = $this->post();
        
        $validator = Validator::make($data)
            ->required('full_name', 'Введите ФИО')
            ->minLength('full_name', 2, 'ФИО должно быть минимум 2 символа')
            ->maxLength('full_name', 255, 'ФИО слишком длинное')
            ->required('username', 'Введите логин')
            ->username('username')
            ->required('email', 'Введите email')
            ->email('email')
            ->required('password', 'Введите пароль')
            ->minLength('password', 6, 'Пароль должен быть минимум 6 символов')
            ->required('password_confirm', 'Подтвердите пароль')
            ->matches('password_confirm', 'password', 'Пароли не совпадают')
            ->required('role', 'Выберите тип аккаунта')
            ->in('role', ['buyer', 'artisan'], 'Неверный тип аккаунта');
        
        // Check agreement
        if (empty($data['agree'])) {
            $validator->addError('agree', 'Необходимо согласиться с условиями');
        }
        
        // Check unique email
        if (!empty($data['email']) && User::exists('email', $data['email'])) {
            $validator->addError('email', 'Этот email уже зарегистрирован');
        }
        
        // Check unique username
        if (!empty($data['username']) && User::exists('username', $data['username'])) {
            $validator->addError('username', 'Этот логин уже занят');
        }
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/register');
            return;
        }
        
        // Create user
        $userId = User::createUser($data);
        
        if (!$userId) {
            Session::flash('error', 'Ошибка при регистрации. Попробуйте позже.');
            $this->redirect('/register');
            return;
        }
        
        // Get user and login
        $user = User::find($userId);
        Auth::login($user);
        
        Session::flash('success', 'Регистрация успешна! Добро пожаловать!');
        
        if ($user['role'] === 'artisan') {
            $this->redirect('/workshop/profile');
        } else {
            $this->redirect('/');
        }
    }
    
    /**
     * Logout
     */
    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'Вы вышли из системы');
        $this->redirect('/');
    }
}
