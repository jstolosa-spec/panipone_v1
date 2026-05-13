<?php
declare(strict_types=1);

namespace App;

/**
 * Tiny rule-based input validator.
 *
 * Supported rules:
 *   required, email, min:N, max:N, in:a,b,c, date, integer, regex:/.../
 */
final class Validator
{
    /** @var array<string,string[]> */
    private array $errors = [];

    /** @var array<string,mixed> */
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * @param array<string,string|string[]> $rules
     */
    public function validate(array $rules): bool
    {
        foreach ($rules as $field => $ruleSet) {
            $parts = is_array($ruleSet) ? $ruleSet : explode('|', $ruleSet);
            $value = $this->data[$field] ?? null;

            foreach ($parts as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
                $this->applyRule($field, $value, $name, $param);
            }
        }
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $messages) {
            if (!empty($messages)) {
                return $messages[0];
            }
        }
        return null;
    }

    private function applyRule(string $field, $value, string $rule, ?string $param): void
    {
        $label = ucwords(str_replace('_', ' ', $field));

        switch ($rule) {
            case 'required':
                if ($value === null || $value === '' || (is_array($value) && empty($value))) {
                    $this->errors[$field][] = "{$label} is required.";
                }
                return;

            case 'email':
                if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "{$label} must be a valid email address.";
                }
                return;

            case 'min':
                if ($value !== null && $value !== '' && mb_strlen((string) $value) < (int) $param) {
                    $this->errors[$field][] = "{$label} must be at least {$param} characters.";
                }
                return;

            case 'max':
                if ($value !== null && mb_strlen((string) $value) > (int) $param) {
                    $this->errors[$field][] = "{$label} must be at most {$param} characters.";
                }
                return;

            case 'in':
                $allowed = $param !== null ? explode(',', $param) : [];
                if ($value !== null && $value !== '' && !in_array((string) $value, $allowed, true)) {
                    $this->errors[$field][] = "{$label} is invalid.";
                }
                return;

            case 'date':
                if ($value !== null && $value !== '') {
                    $ts = strtotime((string) $value);
                    if ($ts === false) {
                        $this->errors[$field][] = "{$label} must be a valid date.";
                    }
                }
                return;

            case 'integer':
                if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_INT) && $value !== 0 && $value !== '0') {
                    $this->errors[$field][] = "{$label} must be an integer.";
                }
                return;

            case 'regex':
                if ($param !== null && $value !== null && $value !== '' && !preg_match($param, (string) $value)) {
                    $this->errors[$field][] = "{$label} format is invalid.";
                }
                return;
        }
    }
}
