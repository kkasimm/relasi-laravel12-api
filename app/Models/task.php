<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class task extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['ttile', 'is_completed', 'project_id'];

    public function project(){
        return $this->belongsTo(project::class);
    }
}
