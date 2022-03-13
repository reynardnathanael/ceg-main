<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pos extends Model
{
    public $timestamps = false;
    protected $table = "poses";

    public function user()
    {
        return $this->belongsTo('App\User', 'idposes', 'id');
    }

    public function history()
    {
        return $this->hasMany('App\History', 'poses_id', 'id');
    }
}
