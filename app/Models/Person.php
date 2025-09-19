<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\ModelStd;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Person extends ModelStd implements HasMedia
{
    use InteractsWithMedia;

    protected $appends = [
        'signature_image_url',
    ];

    public function employee()
    {
        return $this->hasOne(Employee::class, 'person_id', 'id');
    }

    public function getSignatureImageUrlAttribute()
    {
        if ($this->signature_image == null) {
            return null;
        }
        // from s3
        return (Storage::disk('s3')->temporaryUrl($this->signature_image, now()->addMinutes(1)));
    }
}
