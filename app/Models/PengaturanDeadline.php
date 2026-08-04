<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PengaturanDeadline extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_deadlines';

    protected $fillable = [
        'tahun',
        'bulan',
        'tipe',
        'tanggal_deadline',
        'is_unlocked',
    ];

    protected $casts = [
        'tanggal_deadline' => 'datetime',
        'is_unlocked' => 'boolean',
    ];

    // ===== DOMAIN LOGIC / QUERY HELPER METHODS (LOGIKA MODEL DATABASES) =====

    /**
     * Logika Model: Memeriksa status deadline untuk periode tahun, bulan, dan tipe tertentu
     * 
     * @param int $tahun
     * @param int|null $bulan
     * @param string $tipe
     * @return array
     */
    public static function checkDeadlineStatus($tahun, $bulan = null, $tipe = 'kasus')
    {
        $query = self::where('tahun', $tahun)
            ->where('tipe', $tipe);

        if ($bulan !== null) {
            $query->where('bulan', $bulan);
        } else {
            $query->whereNull('bulan');
        }

        $deadlineRecord = $query->first();

        if (!$deadlineRecord || !$deadlineRecord->tanggal_deadline) {
            return [
                'has_deadline' => false,
                'is_expired' => false,
                'is_unlocked' => false,
                'is_locked' => false,
                'deadline_date' => null,
                'formatted_deadline' => null,
                'days_left' => null,
                'record_id' => null,
            ];
        }

        $now = Carbon::now();
        $deadlineDate = Carbon::parse($deadlineRecord->tanggal_deadline);
        $isExpired = $now->greaterThan($deadlineDate);
        $isUnlocked = (bool) $deadlineRecord->is_unlocked;

        // Terkunci jika sudah lewat tanggal deadline DAN tidak di-unlock oleh Dinkes
        $isLocked = $isExpired && !$isUnlocked;

        return [
            'has_deadline' => true,
            'is_expired' => $isExpired,
            'is_unlocked' => $isUnlocked,
            'is_locked' => $isLocked,
            'deadline_date' => $deadlineDate,
            'formatted_deadline' => $deadlineDate->isoFormat('D MMMM YYYY, HH:mm') . ' WIB',
            'days_left' => $now->diffInDays($deadlineDate, false),
            'record_id' => $deadlineRecord->id,
        ];
    }
}
