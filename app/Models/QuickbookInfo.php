<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuickbookInfo extends Model
{
    use HasFactory;
    protected $table = 'quickbook_info';
    protected $fillable = ['realm_id', 'code', 'access_token', 'expires_at', 'refresh_token'];
}
