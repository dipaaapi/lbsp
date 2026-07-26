<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'primary_color',
        'secondary_color',
        'accent_color',
        'btn_hover_color',
        'secondary_hover_color', // <--- Idinagdag para sa Secondary Button Hover State
        'input_focus_color',
        'body_bg_color',
        'card_bg_color',
        'border_radius',
        'border_width',
        'is_system_default',
    ];
}
