<?php

namespace App\Core;

/**
 * Form Validator
 */
class Validator
{
    private array $data;
    private array $errors = [];
    
    public function __construct(array $data)
    {
        $this->data = $data;
    }
    
    /**
     * Static factory method
     */
    public static function make(array $data): self
    {
        return new self($data);
    }
    
    /**
     * Validate required field
     */
    public function required(string $field, string $message = null): self
    {
        if (empty($this->data[$field]) && $this->data[$field] !== '0') {
            $this->errors[$field] = $message ?? "Поле {$field} обязательно для заполнения";
        }
        return $this;
    }
    
    /**
     * Validate email
     */
    public function email(string $field, string $message = null): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?? 'Введите корректный email';
        }
        return $this;
    }
    
    /**
     * Validate minimum length
     */
    public function minLength(string $field, int $min, string $message = null): self
    {
        if (!empty($this->data[$field]) && mb_strlen($this->data[$field]) < $min) {
            $this->errors[$field] = $message ?? "Минимальная длина: {$min} символов";
        }
        return $this;
    }
    
    /**
     * Validate maximum length
     */
    public function maxLength(string $field, int $max, string $message = null): self
    {
        if (!empty($this->data[$field]) && mb_strlen($this->data[$field]) > $max) {
            $this->errors[$field] = $message ?? "Максимальная длина: {$max} символов";
        }
        return $this;
    }
    
    /**
     * Validate field matches pattern
     */
    public function pattern(string $field, string $pattern, string $message = null): self
    {
        if (!empty($this->data[$field]) && !preg_match($pattern, $this->data[$field])) {
            $this->errors[$field] = $message ?? 'Неверный формат';
        }
        return $this;
    }
    
    /**
     * Validate username (latin + digits only)
     */
    public function username(string $field, string $message = null): self
    {
        return $this->pattern(
            $field,
            '/^[a-zA-Z0-9]{3,50}$/',
            $message ?? 'Логин: 3-50 символов, только латиница и цифры'
        );
    }
    
    /**
     * Validate field matches another field
     */
    public function matches(string $field, string $otherField, string $message = null): self
    {
        if (($this->data[$field] ?? '') !== ($this->data[$otherField] ?? '')) {
            $this->errors[$field] = $message ?? 'Поля не совпадают';
        }
        return $this;
    }
    
    /**
     * Validate numeric value
     */
    public function numeric(string $field, string $message = null): self
    {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = $message ?? 'Введите число';
        }
        return $this;
    }
    
    /**
     * Validate minimum numeric value
     */
    public function min(string $field, float $min, string $message = null): self
    {
        if (!empty($this->data[$field]) && (float)$this->data[$field] < $min) {
            $this->errors[$field] = $message ?? "Минимальное значение: {$min}";
        }
        return $this;
    }
    
    /**
     * Validate maximum numeric value
     */
    public function max(string $field, float $max, string $message = null): self
    {
        if (!empty($this->data[$field]) && (float)$this->data[$field] > $max) {
            $this->errors[$field] = $message ?? "Максимальное значение: {$max}";
        }
        return $this;
    }
    
    /**
     * Validate value is in allowed list
     */
    public function in(string $field, array $allowed, string $message = null): self
    {
        if (!empty($this->data[$field]) && !in_array($this->data[$field], $allowed, true)) {
            $this->errors[$field] = $message ?? 'Недопустимое значение';
        }
        return $this;
    }
    
    /**
     * Custom validation callback
     */
    public function custom(string $field, callable $callback, string $message): self
    {
        if (!empty($this->data[$field]) && !$callback($this->data[$field], $this->data)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }
    
    /**
     * Add error manually
     */
    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }
    
    /**
     * Check if validation passed
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }
    
    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !$this->passes();
    }
    
    /**
     * Get all errors
     */
    public function errors(): array
    {
        return $this->errors;
    }
    
    /**
     * Get first error
     */
    public function firstError(): ?string
    {
        return $this->errors ? reset($this->errors) : null;
    }
    
    /**
     * Get error for specific field
     */
    public function error(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }
    
    /**
     * Get validated data
     */
    public function validated(): array
    {
        return $this->data;
    }
    
    /**
     * Get specific field value
     */
    public function get(string $field, mixed $default = null): mixed
    {
        return $this->data[$field] ?? $default;
    }
}
