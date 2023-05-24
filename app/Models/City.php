<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country;
use App\Models\State;
class City extends Model
{
    use HasFactory;
    protected $table ='cities';
    protected $fillable = [
        'country_id',
        'state_id',
        'name',
        'country_code'
    ];
    public $timestamps = false;

    public function country(){
        return $this->belongsTo(Country::class,'country_id');
    }
    public function state(){
        return $this->belongsTo(State::class,'state_id');
//        return $this->hasManyThrough();
    }
}
