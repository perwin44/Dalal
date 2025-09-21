<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardSection extends Model
{
    protected $fillable = [
        'background_image_one',
        'card_title_one',
        'button_text_one',
        'button_url_one',
        'background_image_two',
        'card_title_two',
        'button_text_two',
        'button_url_two',
        'id'
    ];
}
