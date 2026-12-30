<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'company_name',
        'pic_name',
        'email',
        'phone',
        'address',
        'notes',
        'access_code',
        'access_code_generated_at',
    ];

    protected function casts(): array
    {
        return [
            'access_code_generated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Client $client) {
            if (empty($client->access_code)) {
                $client->access_code = self::generateUniqueAccessCode();
                $client->access_code_generated_at = now();
            }
        });
    }

    public static function generateUniqueAccessCode(?int $sequence = null): string
    {
        $year = now()->format('Y');
        $prefix = "DOC-{$year}-";

        if ($sequence === null) {
            $latest = self::where('access_code', 'like', $prefix . '%')
                ->orderByDesc('access_code')
                ->value('access_code');

            $sequence = 1;
            if ($latest && preg_match('/^DOC-\d{4}-(\d+)-TRX\d+$/', $latest, $matches)) {
                $sequence = ((int) $matches[1]) + 1;
            }
        }

        $seqStr = str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);

        do {
            $unique = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $code = "DOC-{$year}-{$seqStr}-TRX{$unique}";
        } while (self::where('access_code', $code)->exists());

        return $code;
    }

    public function regenerateAccessCode(): string
    {
        $oldCode = $this->access_code;
        $sequence = $this->id;

        if ($oldCode && preg_match('/^DOC-\d{4}-(\d+)-TRX\d+$/', $oldCode, $matches)) {
            $sequence = (int) $matches[1];
        }

        do {
            $newCode = self::generateUniqueAccessCode($sequence);
        } while ($newCode === $oldCode);

        $this->access_code = $newCode;
        $this->access_code_generated_at = now();
        $this->save();

        return $this->access_code;
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function basts(): HasMany
    {
        return $this->hasMany(Bast::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
