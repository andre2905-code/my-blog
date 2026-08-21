<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Override;

class Admin extends Authenticatable
{
	use HasFactory, Notifiable;

	protected $fillable = [
		'name',
		'email',
		'password',
	];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected function casts()
	{
		return [
			'password' => 'hashed',
			// 'email_verified_at' => 'datetime',
		];
	}

	public function posts()
	{
		return $this->hasMany(Post::class);
	}
}
