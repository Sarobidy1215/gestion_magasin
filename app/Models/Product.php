<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'image',
        'user_id',
    ];

    /**
     * Relation : produit → magasinier qui l’a créé
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : produit → lignes de commande
     */
    public function lignes()
    {
        return $this->hasMany(LigneCommande::class);
    }
}
