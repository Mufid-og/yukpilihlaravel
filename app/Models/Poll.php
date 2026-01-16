<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Poll extends Model
{
    use Notifiable, HasFactory, HasApiTokens;

    protected $fillable = [
        'title',
        'description',
        'deadline',
        'created_by',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function created_by() {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function choices() {
        return $this->hasMany(Choice::class, 'id_poll', 'id');
    }
}
