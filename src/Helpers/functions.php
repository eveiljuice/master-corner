<?php

use App\Core\Session;
use App\Core\Auth;

/**
 * Escape HTML output
 */
function e(?string $string): string
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Get asset URL
 */
function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/');
}

/**
 * Get upload URL
 */
function upload(string $path): string
{
    return '/assets/uploads/' . ltrim($path, '/');
}

/**
 * Format price in rubles
 */
function price(float $amount): string
{
    return number_format($amount, 2, ',', ' ') . ' ₽';
}

/**
 * Format date
 */
function formatDate(string $date, string $format = 'd.m.Y'): string
{
    return date($format, strtotime($date));
}

/**
 * Format datetime
 */
function formatDateTime(string $date, string $format = 'd.m.Y H:i'): string
{
    return date($format, strtotime($date));
}

/**
 * Generate CSRF input field
 */
function csrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(Session::generateCsrfToken()) . '">';
}

/**
 * Get old input value
 */
function old(string $key, mixed $default = null): mixed
{
    $old = Session::get('form_old', []);
    return $old[$key] ?? $default;
}

/**
 * Get validation error for field
 */
function error(string $field): ?string
{
    $errors = Session::get('form_errors', []);
    return $errors[$field] ?? null;
}

/**
 * Check if field has error
 */
function hasError(string $field): bool
{
    return error($field) !== null;
}

/**
 * Get all validation errors
 */
function errors(): array
{
    $errors = Session::get('form_errors', []);
    Session::remove('form_errors');
    return $errors;
}

/**
 * Clear old form data
 */
function clearOld(): void
{
    Session::remove('form_old');
}

/**
 * Get flash message
 */
function flash(string $type): ?string
{
    return Session::getFlash($type);
}

/**
 * Check if user is authenticated
 */
function auth(): bool
{
    return Auth::check();
}

/**
 * Get current user
 */
function user(): ?array
{
    return Auth::user();
}

/**
 * Generate URL with query string
 */
function url(string $path, array $params = []): string
{
    if (empty($params)) {
        return $path;
    }
    return $path . '?' . http_build_query($params);
}

/**
 * Check if current URL matches path
 */
function isActive(string $path): bool
{
    $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return $current === $path || str_starts_with($current, $path . '/');
}

/**
 * Get order status label in Russian
 */
function orderStatus(string $status): string
{
    return match($status) {
        'new'        => 'Новый',
        'processing' => 'В работе',
        'shipped'    => 'Отправлен',
        'delivered'  => 'Доставлен',
        'cancelled'  => 'Отменён',
        default      => $status,
    };
}

/**
 * Get order status CSS class
 */
function orderStatusClass(string $status): string
{
    return match($status) {
        'new'        => 'status-new',
        'processing' => 'status-processing',
        'shipped'    => 'status-shipped',
        'delivered'  => 'status-delivered',
        'cancelled'  => 'status-cancelled',
        default      => '',
    };
}

/**
 * Generate slug from string
 */
function slugify(string $text): string
{
    // Transliteration map for Russian
    $translitMap = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
        'е' => 'e', 'ё' => 'yo', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
        'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
        'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'ts', 'ч' => 'ch',
        'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
        'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
        'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D',
        'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I',
        'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N',
        'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T',
        'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'Ts', 'Ч' => 'Ch',
        'Ш' => 'Sh', 'Щ' => 'Sch', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '',
        'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
    ];
    
    $text = strtr($text, $translitMap);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    
    return $text;
}

/**
 * Truncate text
 */
function truncate(string $text, int $length = 100, string $suffix = '...'): string
{
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    
    return mb_substr($text, 0, $length) . $suffix;
}

/**
 * Get plural form for Russian
 */
function plural(int $number, string $one, string $few, string $many): string
{
    $n = abs($number) % 100;
    $n1 = $n % 10;
    
    if ($n > 10 && $n < 20) {
        return $many;
    }
    if ($n1 > 1 && $n1 < 5) {
        return $few;
    }
    if ($n1 == 1) {
        return $one;
    }
    
    return $many;
}

/**
 * Render star rating HTML
 */
function starRating(float $rating, bool $showNumber = true): string
{
    $fullStars = (int)floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
    
    $html = '<span class="star-rating">';
    
    for ($i = 0; $i < $fullStars; $i++) {
        $html .= '<span class="star star-full">★</span>';
    }
    
    if ($halfStar) {
        $html .= '<span class="star star-half">★</span>';
    }
    
    for ($i = 0; $i < $emptyStars; $i++) {
        $html .= '<span class="star star-empty">☆</span>';
    }
    
    if ($showNumber) {
        $html .= ' <span class="rating-number">' . number_format($rating, 1) . '</span>';
    }
    
    $html .= '</span>';
    
    return $html;
}

/**
 * Generate pagination HTML
 */
function pagination(int $currentPage, int $totalPages, string $baseUrl, array $queryParams = []): string
{
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<nav class="pagination">';
    
    // Previous
    if ($currentPage > 1) {
        $queryParams['page'] = $currentPage - 1;
        $html .= '<a href="' . url($baseUrl, $queryParams) . '" class="pagination-link pagination-prev">← Назад</a>';
    }
    
    // Pages
    $html .= '<span class="pagination-pages">';
    
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);
    
    if ($start > 1) {
        $queryParams['page'] = 1;
        $html .= '<a href="' . url($baseUrl, $queryParams) . '" class="pagination-link">1</a>';
        if ($start > 2) {
            $html .= '<span class="pagination-ellipsis">...</span>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $queryParams['page'] = $i;
        $activeClass = $i === $currentPage ? ' pagination-active' : '';
        $html .= '<a href="' . url($baseUrl, $queryParams) . '" class="pagination-link' . $activeClass . '">' . $i . '</a>';
    }
    
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            $html .= '<span class="pagination-ellipsis">...</span>';
        }
        $queryParams['page'] = $totalPages;
        $html .= '<a href="' . url($baseUrl, $queryParams) . '" class="pagination-link">' . $totalPages . '</a>';
    }
    
    $html .= '</span>';
    
    // Next
    if ($currentPage < $totalPages) {
        $queryParams['page'] = $currentPage + 1;
        $html .= '<a href="' . url($baseUrl, $queryParams) . '" class="pagination-link pagination-next">Вперёд →</a>';
    }
    
    $html .= '</nav>';
    
    return $html;
}
