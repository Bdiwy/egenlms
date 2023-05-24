<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country;
use App\Models\City;
class State extends Model
{
    use HasFactory;

    protected $table ='states';
    protected $fillable = [
        'country_id',
        'name',
        'country_code'
    ];
    public $timestamps = false;

    public function country()
    {
        return $this->belongsTo(Country::class,'country_id');
    }
    public function city(){
        return $this->hasMany(City::class,'state_id','id');
    }
}
