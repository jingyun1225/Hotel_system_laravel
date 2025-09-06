<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['roomID','roomName','roomType','roomDes','price','capacity','status','roomImg'];
    protected static function booted()
    {
        static::creating(function($room){
            if(!$room->roomID){
                $lastroom = Room::orderBy('created_at', 'desc')->first();
                if ($lastroom) {
                    $lastNumber = (int) substr($lastroom->roomID, 1);
                    $nextNumber = $lastNumber + 1;
                } else {
                    $nextNumber = 1; //firstroom
                }
                $room->roomID = 'R' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
