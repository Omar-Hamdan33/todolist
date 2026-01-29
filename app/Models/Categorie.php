<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $table = 'categorieen';

    protected $fillable = [
        'UserId',
        'Naam',
        'kleur_hex',
        'IsActief',
        'Opmerking'
    ];

    protected $casts = [
        'IsActief' => 'boolean',
        'AangemaaktDatum' => 'datetime',
        'GewijzigdDatum' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserId');
    }

    public function taken()
    {
        return $this->hasMany(Taak::class, 'CategorieId');
    }
}