<?php
namespace App\Enums;
enum UserRole: string
{
    case VIEWER = 'viewer';
    case DATA_ENTRY = 'data_entry';
    case SUPER_ADMIN = 'super_admin';
}
