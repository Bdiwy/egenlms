<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country;
class Currency extends Model
{
    use HasFactory;
    protected $table ='currencies';
    protected $fillable = [
        'country_id',
        'name',
        'code',
        'precision',
        'symbol',
        'symbol_native',
        'symbol_first',
        'decimal_mark',
        'thousands_separator'
    ];


    public $timestamps = false;


    public function Country(){
        return $this->belongsTo(related:Country::class,foreignKey:'country_id');
    }
}
