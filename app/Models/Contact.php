<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{

protected $fillable = [
    'isim',
    'email',
    'konu',
    'mesaj',
    'ip',
    'durum',
    'user_id'
];

public function user()
{
    return $this->belongsTo(User::class);
}

}
