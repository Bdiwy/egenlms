<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country;

class Timezone extends Model
{
    use HasFactory;

    protected $table = 'timezones';
    protected $fillable = [
        'country_id',
        'name'
    ];

    public $timestamps = false;

    public function Country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function Timezones($country_id)
    {
        return $this->hasMany('country_id', $country_id);
    }
}
