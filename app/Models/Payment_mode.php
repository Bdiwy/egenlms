<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment_mode extends Model
{
    use HasFactory;
    protected $fillable = [
        'key1',
        'key2',
        'name',
        'payment_method'
    ];
    public function payment_mode()
    {
        return $this->hasMany(Student::class, 'payment_method');
    }
}
