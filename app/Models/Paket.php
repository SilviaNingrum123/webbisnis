<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
	public $timestamps = false;
	protected $table = 'paket';
	protected $primaryKey = 'id_paket';
}