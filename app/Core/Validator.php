<?php
/**
 * Lightweight input validator.
 *
 * Usage:
 *   $v = new Validator($_POST);
 *   $v->required('name')->email('email')->max('name', 120);
 *   if (!$v->passes()) { $errors = $v->errors(); }
 *   $clean = $v->only(['name','email']);
 */
final class Validator
{
    private array $input;
    /** Public so controllers can append custom errors (e.g. duplicate checks). */
    public array $errors = [];

    public function __construct(array $input)
    {
        $this->input = $input;
    }

    public function required(string $field, ?string $label = null): self
    {
        $val = trim((string)($this->input[$field] ?? ''));
        if ($val === '') {
            $this->errors[$field][] = ($label ?? $field) . ' is required.';
        }
        return $this;
    }

    public function email(string $field): self
    {
        $val = trim((string)($this->input[$field] ?? ''));
        if ($val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'Invalid email address.';
        }
        return $this;
    }

    public function max(string $field, int $length): self
    {
        if (mb_strlen((string)($this->input[$field] ?? '')) > $length) {
            $this->errors[$field][] = "$field must not exceed $length characters.";
        }
        return $this;
    }

    public function min(string $field, int $length): self
    {
        if (mb_strlen((string)($this->input[$field] ?? '')) < $length) {
            $this->errors[$field][] = "$field must be at least $length characters.";
        }
        return $this;
    }

    public function int(string $field, ?int $min = null, ?int $max = null): self
    {
        $val = $this->input[$field] ?? null;
        if ($val === null || $val === '' || filter_var($val, FILTER_VALIDATE_INT) === false) {
            $this->errors[$field][] = "$field must be an integer.";
            return $this;
        }
        $n = (int)$val;
        if (($min !== null && $n < $min) || ($max !== null && $n > $max)) {
            $this->errors[$field][] = "$field is out of range.";
        }
        return $this;
    }

    public function numeric(string $field): self
    {
        if (!is_numeric($this->input[$field] ?? '')) {
            $this->errors[$field][] = "$field must be numeric.";
        }
        return $this;
    }

    public function date(string $field): self
    {
        $val = (string)($this->input[$field] ?? '');
        if ($val !== '' && strtotime($val) === false) {
            $this->errors[$field][] = "$field must be a valid date.";
        }
        return $this;
    }

    public function in(string $field, array $allowed): self
    {
        if (!in_array($this->input[$field] ?? null, $allowed, true)) {
            $this->errors[$field][] = "$field has an invalid value.";
        }
        return $this;
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $msgs) {
            return $msgs[0];
        }
        return null;
    }

    /** Return only the whitelisted keys, trimmed. */
    public function only(array $keys): array
    {
        $out = [];
        foreach ($keys as $k) {
            $out[$k] = is_string($this->input[$k] ?? null) ? trim($this->input[$k]) : ($this->input[$k] ?? null);
        }
        return $out;
    }
}
