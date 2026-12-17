<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Rule untuk mengganti pemilik event. Kosong bagi Staff, sehingga
     * user_id yang dikirim Staff tidak pernah lolos ke data tervalidasi.
     */
    protected function ownerRules(): array
    {
        return auth()->user()->isAdmin()
            ? ['user_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id']]
            : [];
    }
}
