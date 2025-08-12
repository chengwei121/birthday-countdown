<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Birthday extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'birthday_date', 'name', 'birthday_time'];

    public function customMessage()
    {
        return $this->hasMany(CustomMessage::class);
    }
    public function wishes()
    {
        return $this->hasMany(BirthdayWish::class);
    }
}
