<?php

namespace App\Modules\AiHub\Models;

use App\Core\Encryption\EncryptsAttributes;
use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class TenantAiCredential extends Model
{
    use BelongsToTenant, EncryptsAttributes;

    protected $guarded = [];

    protected $hidden = ['encrypted_key'];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
        ];
    }

    public function setEncryptedKeyAttribute(?string $value): void
    {
        $this->attributes['encrypted_key'] = $this->encryptAttribute($value);
    }

    public function getEncryptedKeyAttribute(?string $value): ?string
    {
        return $this->decryptAttribute($value);
    }
}
