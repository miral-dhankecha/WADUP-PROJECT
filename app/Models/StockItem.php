<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    protected $guarded = [];
    protected $casts = ['qty' => 'float', 'min_qty' => 'float'];

    public function getLowAttribute(): bool
    {
        return $this->qty <= $this->min_qty;
    }
}
