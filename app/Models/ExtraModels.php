<?php
// ============================================================
// FILE: app/Models/ActivityLog.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'model_type',
        'model_id', 'description', 'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper: catat aktivitas
    public static function record(
        string $action,
        ?string $description = null,
        ?string $modelType   = null,
        ?int    $modelId     = null
    ): void {
        static::create([
            'user_id'     => auth()->id(),
            'action'      => $action,
            'model_type'  => $modelType,
            'model_id'    => $modelId,
            'description' => $description,
            'ip_address'  => request()->ip(),
        ]);
    }
}


// ============================================================
// FILE: app/Models/InvitationLog.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationLog extends Model
{
    protected $fillable = [
        'session_candidate_id', 'email_to', 'type', 'status', 'sent_at',
    ];

    protected $casts = ['sent_at' => 'datetime'];

    public function sessionCandidate()
    {
        return $this->belongsTo(SessionCandidate::class);
    }
}
