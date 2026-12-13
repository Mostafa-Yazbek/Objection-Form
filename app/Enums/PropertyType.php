<?php
namespace App\Enums;
enum PropertyType: string
{
    case RESIDENTIAL = 'residential';
    case AGRICULTURAL = 'agricultural';
    case COMMERCIAL = 'commercial';
    case IRREGULAR = 'irregular';
}
