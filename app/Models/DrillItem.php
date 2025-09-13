<?php

 namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrillItem extends Model
{
    protected $fillable = ['drill_id','order','item_type','content'];
    protected $casts = ['content'=>'array'];

    public function drill(){ return $this->belongsTo(Drill::class); }
}
