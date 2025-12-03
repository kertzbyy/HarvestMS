<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Harvest extends Model
{
    protected $fillable = [
        'record_date',
        'day_of_week',
        'days',
        'abw',

        'gross_profit_kg',
        'gross_profit_amount',
        'gross_profit_total',

        'haul_cost',
        'haul_qty',
        'haul_total',

        'karet_cost',
        'karet_qty',
        'karet_total',

        'palwa_cost',
        'palwa_qty',
        'palwa_total',

        'karga_cost',
        'diskarga_cost',
        'snacks_cost',

        'loss_fruit_kg',
        'loss_fruit_cost',
        'loss_fruit_total',

        'drive_cost',
        'drive_person',

        'tubil_cost',

        'total_expenses',
        'net_profit',
    ];
}
