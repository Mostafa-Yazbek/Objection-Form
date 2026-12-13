<?php
namespace App\Enums;
enum ApplicantCapacity: string
{
    case ORIGINAL = 'original';
    case AGENT = 'agent';
    case GUARDIAN = 'guardian';
}
