<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Location extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'name'
    ];
    public function complaintForms(): BelongsToMany
    {
        return $this->belongsToMany(ComplaintForm::class);
    }
}
