<?php

namespace App\Http\Requests\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

abstract class OwnedUserRequest extends FormRequest
{
    private ?User $owner = null;

    public function authorize(): bool
    {
        return $this->user()?->is($this->owner()) ?? false;
    }

    public function owner(): User
    {
        if ($this->owner === null) {
            $id = (string) $this->route('userId');
            $this->owner = ctype_digit($id) ? User::find($id) : null;
            abort_unless($this->owner, 404, 'User not found');
        }

        return $this->owner;
    }
}
