<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pelanggan extends Authenticatable
{
	public $timestamps = false;
	protected $table = 'pelanggan';
	protected $primaryKey = 'id_pelanggan';
}