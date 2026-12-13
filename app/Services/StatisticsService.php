<?php
namespace App\Services;
use App\Enums\ApplicantCapacity;
use App\Enums\AttachmentType;
use App\Enums\ObjectionClassification;
use App\Enums\OwnershipShare;
use App\Enums\PropertyType;
use App\Models\Attachment;
use App\Models\ComplaintForm;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class StatisticsService
{
    public function summary(?string $from, ?string $to): array
    {
        $start = $from ? Carbon::parse($from)->startOfDay() : now()->startOfMonth();
        $end = $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay();
        $forms = $this->base($start, $end);
        $total = (clone $forms)->count();
        $days = max(1, $start->diffInDays($end) + 1);
        return ['period' => ['from' => $start->toDateString(), 'to' => $end->toDateString()], 'forms' => $total, 'distinct_properties' => (clone $forms)->distinct('property_number')->count('property_number'), 'daily_average' => round($total / $days, 2), 'by_location' => $this->byLocation($start, $end), 'by_property_type' => $this->enumBreakdown($forms, 'property_type', $this->labels(PropertyType::cases(), ['residential' => 'سكني', 'agricultural' => 'أرض زراعية', 'commercial' => 'تجاري', 'irregular' => 'مخالفات'])), 'by_ownership_share' => $this->enumBreakdown($forms, 'ownership_share', $this->labels(OwnershipShare::cases(), ['full' => 'حصة كاملة (100%)', 'from_75_to_100' => 'نسبة 75 - 100%', 'from_50_to_75' => 'نسبة 50 - 75%', 'less_than_50' => 'نسبة أقل من 50%'])), 'by_applicant_capacity' => $this->enumBreakdown($forms, 'applicant_capacity', $this->labels(ApplicantCapacity::cases(), ['original' => 'أصيل', 'agent' => 'وكيل', 'guardian' => 'وصي'])), 'ownership_documents' => $this->attachments($start, $end), 'objection_reasons' => $this->objectionReasons($start, $end), 'by_employee' => $this->byEmployee($start, $end), 'by_tablet' => $this->byTablet($start, $end)];
    }
    private function base(Carbon $start, Carbon $end)
    {
        return ComplaintForm::query()->whereNotNull('archived_at')->whereBetween('archived_at', [$start, $end]);
    }
    private function byLocation(Carbon $start, Carbon $end): array
    {
        return DB::table('complaint_form_location')->join('locations', 'locations.id', '=', 'complaint_form_location.location_id')->join('complaint_forms', 'complaint_forms.id', '=', 'complaint_form_location.complaint_form_id')->whereNotNull('complaint_forms.archived_at')->whereBetween('complaint_forms.archived_at', [$start, $end])->select('locations.id', 'locations.code', 'locations.name', DB::raw('COUNT(DISTINCT complaint_forms.id) as count'))->groupBy('locations.id', 'locations.code', 'locations.name')->orderByDesc('count')->get()->map(fn($row) => ['id' => $row->id, 'code' => $row->code, 'label' => $row->name, 'count' => (int) $row->count])->values()->all();
    }
    private function enumBreakdown($query, string $column, array $labels): array
    {
        return (clone $query)->select($column, DB::raw('COUNT(*) as count'))->groupBy($column)->orderByDesc('count')->get()->map(function ($row) use ($column, $labels) {
            $value = $row->{$column};
            $value = $value instanceof \BackedEnum ? $value->value : $value;
            return ['value' => $value, 'label' => $labels[$value] ?? $value, 'count' => (int) $row->count]; })->values()->all();
    }
    private function attachments(Carbon $start, Carbon $end): array
    {
        $labels = ['identity_document' => 'وثيقة إثبات الشخصية', 'ownership_proof' => 'إخراج قيد عقاري أو إثبات ملكية', 'power_of_attorney' => 'وكالة كاتب عدل', 'family_statement' => 'بيان عائلي'];
        return Attachment::query()->whereHas('complaintForm', fn($q) => $q->whereNotNull('archived_at')->whereBetween('archived_at', [$start, $end]))->select('type', DB::raw('COUNT(*) as count'))->groupBy('type')->orderByDesc('count')->get()->map(function ($row) use ($labels) {
            $value = $row->type instanceof \BackedEnum ? $row->type->value : $row->type;
            return ['value' => $value, 'label' => $labels[$value] ?? $value, 'count' => (int) $row->count]; })->values()->all();
    }
    private function objectionReasons(Carbon $start, Carbon $end): array
    {
        $counts = [];
        $this->base($start, $end)->select(['id', 'internal_classification'])->chunkById(200, function ($forms) use (&$counts) {
            foreach ($forms as $form) {
                $code = $form->internal_classification['reason_code'] ?? null;
                if ($code) {
                    $counts[$code] = ($counts[$code] ?? 0) + 1; } } }, 'id');
        return collect($counts)->map(fn($count, $code) => ['value' => $code, 'label' => ObjectionClassification::tryFrom($code)?->label() ?? $code, 'count' => $count])->sortByDesc('count')->values()->all();
    }
    private function byEmployee(Carbon $start, Carbon $end): array
    {
        return $this->base($start, $end)->with('creator:id,name')->select(['id', 'created_by'])->get()->groupBy('created_by')->map(fn($forms, $userId) => ['user_id' => (int) $userId, 'label' => $forms->first()->creator?->name ?? 'Unknown', 'count' => $forms->count()])->sortByDesc('count')->values()->all();
    }
    private function byTablet(Carbon $start, Carbon $end): array
    {
        return $this->base($start, $end)->select('tablet_id', DB::raw('COUNT(*) as count'))->groupBy('tablet_id')->orderByDesc('count')->get()->map(fn($row) => ['tablet_id' => $row->tablet_id, 'label' => $row->tablet_id ?: 'غير محدد', 'count' => (int) $row->count])->values()->all();
    }
    private function labels(array $cases, array $labels): array
    {
        return collect($cases)->mapWithKeys(fn($case) => [$case->value => $labels[$case->value] ?? $case->value])->all();
    }
}
