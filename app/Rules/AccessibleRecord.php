<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Pengganti rule "exists" untuk data yang dibatasi per pemilik.
 * Rule "exists" bawaan tidak melewati global scope model, sehingga
 * Staff bisa menempelkan data ke event milik user lain.
 */
class AccessibleRecord implements ValidationRule
{
    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model
     */
    public function __construct(private string $model, private string $label)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_scalar($value) || ! $this->model::query()->whereKey($value)->exists()) {
            $fail("{$this->label} tidak ditemukan atau bukan milik Anda.");
        }
    }
}
