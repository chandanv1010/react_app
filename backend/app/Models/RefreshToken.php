<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['user_id', 'refresh_token', 'expires_at', 'was_used', 'is_revoked'])]
#[Hidden(['was_used', 'is_revoked'])]
class RefreshToken extends Model
{

}
