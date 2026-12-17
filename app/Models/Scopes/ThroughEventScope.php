<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * Membatasi tabel turunan event mengikuti kepemilikan event induknya.
 * $relation adalah relasi menuju induk, dan induk itu sudah dibatasi scope-nya sendiri.
 */
class ThroughEventScope implements Scope
{
    public function __construct(private string $relation = 'event')
    {
    }

    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        if ($user && ! $user->isAdmin()) {
            $builder->whereHas($this->relation);
        }
    }
}
