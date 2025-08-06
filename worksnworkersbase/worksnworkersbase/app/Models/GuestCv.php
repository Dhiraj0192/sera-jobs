<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GuestCv extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'guest_cv';

    protected $fillable = [
        'cv',
        'status',
    ];

    public function getCvPathAttribute()
    {
        if(!empty($this->cv) && Storage::disk('uploads')->exists($this->cv))
            return asset('uploads/' . $this->cv);

        return false;
    }
}
