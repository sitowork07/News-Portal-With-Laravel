<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Noticia extends Model
{
    // Model for the news articles table

    protected $table = 'noticia';

    protected $fillable = ['titulo', 'texto'];

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class, 'noticia_id');
    }

    // Rule: cannot be edited once 20 minutes have passed
    public function sePuedeEditar(): bool
    {
        return $this->created_at->diffInMinutes(now()) < 20;
    }

    // Rule: can only be deleted when it has no comments
    public function sePuedeBorrar(): bool
    {
        return $this->comentarios()->doesntExist();
    }

    public function minutosRestantesEdicion(): int
    {
        return max(0, 20 - $this->created_at->diffInMinutes(now()));
    }
}
    
