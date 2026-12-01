<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Model; // <-- LIGNE À AJOUTER
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


#[Fillable(['nom', 'prenom', 'email', 'password'])]
#[Hidden(['password'])]

class Client extends Model
{
	use HasFactory, Notifiable;

	public $timestamps = false;

	protected $fillable = [
		'nom',
		'prenom',
		'email',
		'password'
	];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
