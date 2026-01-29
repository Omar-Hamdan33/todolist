<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Taak extends Model
{
    use HasFactory;

    protected $table = 'taken';

    protected $fillable = [
        'UserId',
        'CategorieId',
        'Titel',
        'Omschrijving',
        'Status',
        'Startdatum',
        'Einddatum',
        'Prioriteit',
        'IsActief',
        'Opmerking'
    ];

    protected $casts = [
        'IsActief' => 'boolean',
        'Startdatum' => 'date',
        'Einddatum' => 'date',
        'AangemaaktDatum' => 'datetime',
        'GewijzigdDatum' => 'datetime',
        'Verwijderd_op' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserId');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'CategorieId');
    }

    public function subtaken()
    {
        return $this->hasMany(Subtaak::class, 'TaakId');
    }

    public function scopeActief($query)
    {
        return $query->where('IsActief', true);
    }

    public function scopeNietVerwijderd($query)
    {
        return $query->whereNull('Verwijderd_op');
    }
}