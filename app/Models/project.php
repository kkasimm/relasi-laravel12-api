<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class project extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable= ['name', 'description'];

    public function user(){
        return $this->belongsTo(user::class);
    }

    public function task(){
        return $this->hasMany(task::class);
    }
}
