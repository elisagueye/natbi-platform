<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Participation extends Model {
    use HasFactory;
    protected $fillable = ['activite_id', 'membre_id'];

    public function membre()
{
    return $this->belongsTo(User::class, 'membre_id');
}

public function activite()
{
    return $this->belongsTo(Activite::class);
}

// app/Models/Participation.php

public function user()
{
    return $this->belongsTo(User::class);
}

}

