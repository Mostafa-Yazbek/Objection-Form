<?php

namespace App\Enums;

enum ObjectionClassification: string
{
    case LOW_RESIDENT_SHARE = 'low_resident_share';

    case UNREASONABLE_DEVELOPER_COST = 'unreasonable_developer_cost';

    case RESIDENTS_WANT_TO_BUILD = 'residents_want_to_build';

    case FEAR_OF_DEMOGRAPHIC_CHANGE = 'fear_of_demographic_change';

    case FEAR_OF_NOT_RETURNING = 'fear_of_not_returning';

    case FEAR_OF_LOSS_OF_SPATIAL_MEMORY = 'fear_of_loss_of_spatial_memory';

    case DEVELOPER_LAND_SHARE_TOO_HIGH = 'developer_land_share_too_high';

    public function label(): string
    {
        return match ($this) {
            self::LOW_RESIDENT_SHARE => 'نسبة الأهالي قليلة',
            self::UNREASONABLE_DEVELOPER_COST => 'تكاليف المطور غير منطقية',
            self::RESIDENTS_WANT_TO_BUILD => 'الرغبة بالبناء من قبل الأهالي',
            self::FEAR_OF_DEMOGRAPHIC_CHANGE => 'الخوف من التغيير الديموغرافي',
            self::FEAR_OF_NOT_RETURNING => 'عدم العودة إلى ذات المكان',
            self::FEAR_OF_LOSS_OF_SPATIAL_MEMORY => 'الخوف من ضياع الذاكرة المكانية',
            self::DEVELOPER_LAND_SHARE_TOO_HIGH => 'حصة المطور من الأرض مرتفعة جداً',
        };
    }
}