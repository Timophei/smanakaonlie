<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Строка блока «Шаманка сегодня» на праздничной главной: «Лыжня — открыта».
 * Пустое значение показывается как «Уточняется».
 */
class VillageStatus extends Model
{
    protected $guarded = ['id'];
}
