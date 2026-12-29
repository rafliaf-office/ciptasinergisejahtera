<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $table = 'job_applications';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'position',
        'department',
        'employment_type',
        'experience_level',
        'education',
        'major',
        'city',
        'expected_salary',
        'availability',
        'resume_path',
        'portfolio_url',
        'linkedin_url',
        'cover_letter',
        'status',
        'admin_notes',
    ];

    /**
     * Scope for pending applications
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Get badge color class for status
     */
    public function getStatusBadgeAttribute(): array
    {
        return match($this->status) {
            'pending' => ['bg' => 'bg-amber-100 text-amber-800 border-amber-200', 'label' => 'Menunggu Review'],
            'reviewed' => ['bg' => 'bg-blue-100 text-blue-800 border-blue-200', 'label' => 'Dalam Review'],
            'interview' => ['bg' => 'bg-purple-100 text-purple-800 border-purple-200', 'label' => 'Jadwal Interview'],
            'accepted' => ['bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 'label' => 'Diterima'],
            'rejected' => ['bg' => 'bg-rose-100 text-rose-800 border-rose-200', 'label' => 'Belum Sesuai'],
            default => ['bg' => 'bg-slate-100 text-slate-800 border-slate-200', 'label' => ucfirst($this->status)],
        };
    }
}
