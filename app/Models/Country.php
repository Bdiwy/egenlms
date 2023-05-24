<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\State;
use App\Models\City;
use App\Models\Timezone;
use App\Models\Currency;
class Country extends Model
{
    use HasFactory;
    protected $table = 'countries';
    protected $fillable = [
        'iso2',
        'name',
        'status',
        'phone_code',
        'iso3',
        'region',
        'subregion'
    ];
    public $timestamps = false;

    public function states()
    {
        return $this->hasMany(State::class,'country_id','id');
    }
    public function city(){
        return $this->hasMany(City::class,'country_id','id');
    }
    public function Timezone(){
        return $this->hasMany(Timezone::class,'country_id','id');
    }
    public function Currency(){
        return $this->hasMany(Currency::class,'country_id','id');
    }
}
