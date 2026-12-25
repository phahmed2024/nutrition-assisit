<?php

use Illuminate\Support\Facades\Storage;

if (!function_exists('settings')) {
    function settings($key = null)
    {
        static $settings;

        if (!$settings) {
            if (Storage::exists('settings.json')) {
                $json = Storage::get('settings.json');
                $settings = json_decode($json, true);
            } else {
                $settings = [];
            }
        }

        return $key ? data_get($settings, $key) : $settings;
    }
}


// if (!function_exists('getSettings')) {
//     function getSettings()
//     {
//         $path = storage_path('app/settings.json');

//         // Debug: Check if file exists
//         if (!file_exists($path)) {
//             dump("File not found at: " . $path);
//             return [];
//         }

//         // Debug: Check if file is readable
//         if (!is_readable($path)) {
//             dump("File exists but is not readable: " . $path);
//             return [];
//         }

//         // Debug: Get file contents
//         $content = file_get_contents($path);
//         if ($content === false) {
//             dump("Failed to read file contents: " . $path);
//             return [];
//         }

//         // Debug: Show raw content
//         dump("Raw content: " . $content);

//         // Decode JSON
//         $data = json_decode($content, true);

//         // Debug: Check JSON errors
//         if (json_last_error() !== JSON_ERROR_NONE) {
//             dump("JSON Error: " . json_last_error_msg());
//             return [];
//         }

//         return $data;
//     }
// }

