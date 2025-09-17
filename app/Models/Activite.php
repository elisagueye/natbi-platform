<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activite extends Model {
    use HasFactory;
  protected $fillable = ['titre', 'type', 'date',  'lieu' ,'description', 'publie'];

    public function participants() {
        return $this->belongsToMany(User::class, 'participations', 'activite_id', 'membre_id');
    }
}

