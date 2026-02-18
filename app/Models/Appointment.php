<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $guarded = ['id'];

    public function serviceItem()
    {
        return $this->belongsTo(ServiceItem::class, 'serviceItem_id');
    }
}
