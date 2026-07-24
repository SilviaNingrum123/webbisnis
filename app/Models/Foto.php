<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
	public $timestamps = false;
	protected $table = 'foto';
	protected $primaryKey = 'id_foto';
}