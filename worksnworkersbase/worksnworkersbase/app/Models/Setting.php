<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{

    const FOLDER_PATH = 'setting';

    protected $guarded = [];

    protected $fillable = [
    		'site_logo',
            'site_favicon',
            'site_name',
            'site_title',
            'default_email_address',
            'currency_code',
            'currency_symbol',
            'footer_copyright_text',
            'location',
            'phone',
            'email',
            'mobile',
            'fb_id',
            'viber_number',
            'whatsApp_number',
            'fax',
            'google_map',
            'google_tag_manager_head',
            'google_tag_manager_body',
            'social_facebook',
            'social_twitter',
            'social_instagram',
            'social_linkedin',
            'seo_meta_keyword',
            'seo_meta_description',
            'vat',
    ];

	public static function folderPath() 
    {
        return self::FOLDER_PATH;
    }

    public function getSiteLogoPathAttribute()
    {
        if(Storage::disk('uploads')->exists($this->site_logo))
            return asset('uploads/' . $this->site_logo);

        return '#';
    }

    public function getSiteFaviconPathAttribute()
    {
        if(Storage::disk('uploads')->exists($this->site_favicon))
            return asset('uploads/' . $this->site_favicon);

        return '#';
    }
}
