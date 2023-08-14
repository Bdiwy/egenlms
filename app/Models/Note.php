<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;
    public $table = 'notes';
    public $guarded = ['id'];
    public $fillable = [
        'description',
        'created_by','to_whom','status'
    ];


    protected $appends = [
        'to_whom_value'
    ];

    public function getToWhomValueAttribute(){
        if($this->to_whom==0){
            return 'Not Defined';
        }elseif($this->to_whom==1){
            return 'Teacher only';
        }elseif($this->to_whom==2){
            return 'Management only';
        }elseif($this->to_whom==3){
            return 'Teacher & Management';
        }

    }


    // to_admin
    public function by_admin()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }
}
