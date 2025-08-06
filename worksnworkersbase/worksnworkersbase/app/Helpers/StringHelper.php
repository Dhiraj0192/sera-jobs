<?php

namespace App\Helpers;

use DOMDocument;
use DOMXPath;

class StringHelper
{
    public static function truncate($string = '', $start = 0, $desired_length = 500)
    {
        if(empty($string))
            return '';

        $start = is_numeric($start) ? (int)$start : 0;
        $desired_length = is_numeric($desired_length) ? (int)$desired_length : 500;

        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.substr($string, $start, $desired_length));      
        $xpath = new DOMXPath($dom);
        $body = $xpath->query('/html/body');
        return $dom->saveXml($body->item(0));
    }
}
