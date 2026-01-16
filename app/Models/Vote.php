<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Vote extends Model
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $fillable = [
        'id_choice',
        'id_user',
        'id_poll',
        'id_division',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];
}
