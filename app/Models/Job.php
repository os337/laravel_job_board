<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job 
{
    public static function all(){
            return [
                ['title'=>'softwer ingner','selery'=>'$1000'],
                ['title'=>'students','selery'=>'$500']
            ];
    } 
}
