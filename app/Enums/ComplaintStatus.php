<?php
namespace App\Enums;
enum ComplaintStatus: string
{
    case DRAFT = 'draft';
    case SUBMITTED = 'submitted';
    case PRINTED = 'printed';
}
