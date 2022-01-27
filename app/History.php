<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $table = "histories";
    public $timestamps = false;

    public function Tim()
    {
        return $this->belongsTo('App\Tim', 'tim_id', 'id');
    }

    public function Pos()
    {
        return $this->belongsTo('App\Pos', 'poses_id', 'id');
    }
}
