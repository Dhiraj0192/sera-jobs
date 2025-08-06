<?php

namespace App\Helpers;

use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Models\Slider;
use App\Models\User;
use App\Models\Wishlist;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class CommonHelper
{
    public static function slug($string)
    {
        $new_string = preg_replace("/[^a-zA-Z0-9-\@\$ \s]/", "", strtolower(strip_tags($string)));
        $rep_string = str_replace(" ", "-", trim($new_string));
        $rep_string = str_replace('_', '-', $rep_string);
        $rep_string = preg_replace('/-+/', '-', $rep_string);
        $ret_string = preg_replace('/\'/', '', $rep_string);
        return $ret_string;
    }

    public static function generateSlug($table, $title)
    {
        $unique = false;
        $slug = self::slug($title);
        $count = 0;
        while (!$unique) {
            $newSlug = $count > 0 ?  $slug . '_' . $count : $slug;
            if (!DB::table($table)->where('slug', $newSlug)->first()) {
                $unique = true;
                return $newSlug;
            }
            $count++;
        }
    }

    public static function getHomeSliders(){
        $sliders = Slider::where('status', 1)->get();
        return $sliders;
    }

    /**
     * Checks if image file exists, returns the original image path if exists else returns placeholder image path
     */
    public static function displayUploadedImage($image, $type='product'){
        $imageExists = Storage::disk('uploads')->exists($image);
        
        $image_path = '';

        if($imageExists){
            $image_path = asset('uploads/' . $image);
        }else{
            switch($type){
                case 'product':
                    $image_path = asset('frontend/images/image_not_found.png');
                break;
                default:
                    $image_path = asset('frontend/images/image_not_found.png');
            }
        }

        return $image_path;
    }

    public static function getProductColor($product_id){
        $product = Product::find($product_id);
        $colorArray = null;
        if($product){
            $colors = ProductDetail::where(['product_id' => $product_id, 'type' => 'product_color'])->first();
            if($colors && !empty($colors->value) && is_array($colors->value)){
                $colorArray = $colors->value;
            }
        }
        return $colorArray;
    }

    public static function getWishlistCount(){
        $wishlistCount = 0;
        if(Auth::check()){
            $user_id = Auth::user()->id;
            $wishlistCount = Wishlist::where('user_id', $user_id)->count();
        }

        return $wishlistCount;
    }
    
    public static function getMessagingDetails(){
        $response = [
            'mobile' => '',
            'fb_id' => '',
            'viber_number' => '',
            'whatsApp_number' => '',
            'email' => ''
        ];

        $setting = Setting::first();
        if($setting){
            $response = [
                'mobile' => $setting->mobile,
                'fb_id' => $setting->fb_id,
                'viber_number' => $setting->viber_number,
                'whatsApp_number' => $setting->whatsApp_number,
                'email' => $setting->default_email_address ?: $setting->email,
            ];
        }

        return $response;
    }

    public static function isMobile() {
        return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
    }

    public static function getMessagingUrl($data, $type){
        switch($type){
            case "mobile":
                $response = "tel:" . $data;
            break;
            case "sms":
                $response = "sms:" . $data;
            break;
            case "email":
                $response = "mailto:" . $data;
            break;
            case "fb_mobile":
                $response = "https://m.facebook.com/messages/compose?ids=" . $data;
            break;
            case "fb_desktop":
                $response = "https://m.me/" . $data;
            break;
            case "viber":
                $response = "viber://chat?number=" . $data;
            break;
            case "whatsApp":
                $response = "https://api.whatsapp.com/send?phone=" . $data;
            break;
        }

        return $response;
    }

    /**
     * New Codes ----------------------------------------------------------------
     */
    
    public static function getDashboardUrl(){
        $redirectUrl = '';

        if(Auth::check()){
            $slug = Auth::user()->role->slug;

            if(Auth::user()->isImpersonating()){
                $impersonated_id = Session::get('impersonate');

                $slug = User::find($impersonated_id)->role->slug;
            }

            switch($slug){
                case 'admin':
                    $redirectUrl = route('admin.dashboard');
                break;
                case 'employer':
                    $redirectUrl = route('employer.dashboard');
                break;
                case 'candidate':
                    $redirectUrl = route('candidate.dashboard');
                break;
                default:
                    $redirectUrl = route('homepage');
            }
        }

        return $redirectUrl;
    }

    public static function time_elapsed_string($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);
    
        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;
    
        $string = array(
            'y' => 'year',
            'm' => 'month',
            'w' => 'week',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }
    
        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }

    public static function jobApplicationStatusArray($status){
        switch($status){
            case '0':
                $response = [
                    'class' => 'text-danger',
                    'text' => 'Declined'
                ];
            break;
            case '1':
                $response = [
                    'class' => 'text-success',
                    'text' => 'Accepted'
                ];
            break;
            case '2':
                $response = [
                    'class' => 'text-info',
                    'text' => 'Processing'
                ];
            break;
            case '3':
                $response = [
                    'class' => 'text-warning',
                    'text' => 'Interviewed'
                ];
            break;
        }

        return $response;
    }

    public static function getJobApplicationStatusOptions(){
        return [
            [
                'value' => '2',
                'text' => 'Processing'
            ],
            [
                'value' => '3',
                'text' => 'Interviewed'
            ],
            [
                'value' => '0',
                'text' => 'Declined'
            ],
            [
                'value' => '1',
                'text' => 'Accepted'
            ],
        ];
    }

    public static function getJobStatus($status){
        switch($status){
            case '0':
                return 'inactive';
            break;
            case '1':
                return 'active';
            break;
            case '2':
                return 'closed';
            break;
        }
    }
}
