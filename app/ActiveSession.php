<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ActiveSession extends Model
{
    protected $table = "active_session";
    public $timestamps = false;

    public function shop_history()
    {
        return $this->hasMany('App\ShopHistory', 'tim_id', 'id');
    }
}
