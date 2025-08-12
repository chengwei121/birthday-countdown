<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomMessage extends Model
{
    use HasFactory;
    protected $fillable = ['birthday_id', 'message'];

    public function birthday()
    {
        return $this->belongsTo(Birthday::class);
    }
}
