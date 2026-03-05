<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $table = 'bubbletea_stocks';

    
    protected $primaryKey = 'id'; 
    public $incrementing = true;
    
    
    public $timestamps = false; 

    protected $fillable = [
        'product_id',   
        'product_name', 
        'quantity',     
        'unit',         
        'unit_cost',    
        'receive_date', 
        'min_threshold',
    ];

   
    public function getNameAttribute() { return $this->product_name; }
    public function getPriceAttribute() { return $this->unit_cost; }
}