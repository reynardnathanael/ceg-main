<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ShopHistory extends Model
{
    protected $table = "shop_histories";
    public $timestamps = false;

    public function Tim()
    {
        return $this->belongsTo('App\Tim', 'tim_id', 'id');
    }

    public function Barang()
    {
        return $this->belongsTo('App\Barang', 'barang_id', 'id');
    }

    public function Session()
    {
        return $this->belongsTo('App\ActiveSession', 'active_session', 'id');
    }
}
