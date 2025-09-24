<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $fillable =[
        'name',
        'level',
        'defense',
        'hp',
        'mp',
        'attack',
        'special_attack',
        'special_defense',
        'spead',
        'exp'
    ];

    public function move(){}
    public function attack(){}
    public function specialAttack(){}
    public function heal(){}
        
    
}
