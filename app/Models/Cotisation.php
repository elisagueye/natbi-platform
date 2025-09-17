<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model {
    use HasFactory;
    protected $attributes = [
    'type' => 'Mensuelle',
];

    protected $fillable = ['montant', 'date', 'type', 'membre_id'];

    public function membre() {
        return $this->belongsTo(User::class, 'membre_id');
    }
}

