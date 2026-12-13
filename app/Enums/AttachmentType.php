<?php
namespace App\Enums;
enum AttachmentType: string
{
    case IDENTITY_DOCUMENT = 'identity_document';
    case OWNERSHIP_PROOF = 'ownership_proof';
    case POWER_OF_ATTORNEY = 'power_of_attorney';
    case FAMILY_STATEMENT = 'family_statement';
}
