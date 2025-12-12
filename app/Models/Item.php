<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'starting_price',
        'current_price',
        'start_time',
        'end_time',
        'status',
        'winner_id',
        'created_by',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function winner(){
        return $this->belongsTo(User::class, 'winner_id');
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function bids(){
        return $this->hasMany(Bid::class);
    }

    public function isActive(): bool{
        $now = now();

        return $this->status === 'open' 
        && $now->greaterThanOrEqualTo($this->start_time) 
        && $now->lessThanOrEqualTo($this->end_time);
    }
}
