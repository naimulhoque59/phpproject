<?php

/**
 * Convert a date/datetime string into a short "time ago" label.
 * Falls back gracefully to the raw date if it can't be parsed.
 */
if(!function_exists("ns_nav_time_ago")){
function ns_nav_time_ago($datetime){
    if(empty($datetime)){
        return "";
    }
    $timestamp = strtotime($datetime);
    if(!$timestamp){
        return $datetime;
    }
    $diff = time() - $timestamp;
    if($diff < 60){
        return "Just now";
    }
    $units = [
        31536000 => "year",
        2592000  => "month",
        604800   => "week",
        86400    => "day",
        3600     => "hour",
        60       => "minute",
    ];
    foreach($units as $seconds => $label){
        $count = floor($diff / $seconds);
        if($count >= 1){
            return $count . " " . $label . ($count > 1 ? "s" : "") . " ago";
        }
    }
    return "Just now";
}
}

/**
 * Build initials (max 2 letters) from a display name, used as an avatar
 * fallback whenever no profile photo is set.
 */
if(!function_exists("ns_initials")){
function ns_initials($name){
    $name = trim((string) $name);
    if($name === ""){
        return "U";
    }
    $parts = preg_split('/\s+/', $name);
    $initials = strtoupper(substr($parts[0], 0, 1));
    if(count($parts) > 1){
        $initials .= strtoupper(substr(end($parts), 0, 1));
    }
    return $initials;
}
}

?>