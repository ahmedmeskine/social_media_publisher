<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacebookPage extends Model
{
    protected $table = 'facebook_pages';
    protected $fillable = [
        'user_id',
        'page_name',
        'page_id',
        'access_token',
        'expires_in'
    ];

   // ✅ Automatically decrypt access_token when retrieved
    public function getAccessTokenAttribute($value)
    {
        if (!$value) {
            return null;
        }

        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails (e.g. old or invalid data), return the raw value
            return $value;
        }
    }

    // ✅ Automatically encrypt access_token when stored
    public function setAccessTokenAttribute($value)
    {
        if (!$value) {
            $this->attributes['access_token'] = null;
            return;
        }

        try {
            // If it's already encrypted, don't re-encrypt
            decrypt($value);
            $this->attributes['access_token'] = $value;
        } catch (\Exception $e) {
            $this->attributes['access_token'] = encrypt($value);
        }
    }
}
