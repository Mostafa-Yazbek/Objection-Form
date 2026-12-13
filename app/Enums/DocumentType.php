<?php
namespace App\Enums;
enum DocumentType: string
{
    case PERSONAL_ID = 'personal_id';
    case PASSPORT = 'passport';
    case CIVIL_RECORD = 'civil_record';
}
