<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClearedBirthday extends Model
{
    use HasFactory;
    protected $table = 'cleared_birthdays';
    protected $fillable = ['cleared_at'];
    public $timestamps = false;
}
