<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BirthdayWish extends Model
{
    use HasFactory;
    protected $fillable = ['birthday_id', 'birthday_date', 'wish'];

    public function birthday()
    {
        return $this->belongsTo(Birthday::class);
    }
}
