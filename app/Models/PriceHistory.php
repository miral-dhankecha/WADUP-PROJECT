<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PriceHistory extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['changed_at' => 'datetime', 'old_price' => 'float', 'new_price' => 'float'];

    public function item()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
}
