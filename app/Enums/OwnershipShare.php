<?php
namespace App\Enums;
enum OwnershipShare: string
{
    case FULL = 'full';
    case FROM_75_TO_100 = 'from_75_to_100';
    case FROM_50_TO_75 = 'from_50_to_75';
    case LESS_THAN_50 = 'less_than_50';
}
