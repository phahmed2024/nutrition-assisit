<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $current_MAIL_USERNAME =  config('mail.mailers.smtp.username');

        $current_MAIL_PASSWORD =  config('mail.mailers.smtp.password');
        $current_MAIL_FROM_ADDRESS = config('mail.from.address');

        return view('settings.index', compact('current_MAIL_USERNAME', 'current_MAIL_PASSWORD', 'current_MAIL_FROM_ADDRESS'));
    }
    public function update(Request $request)
    {
        $new_MAIL_USERNAME = $request->input('MAIL_USERNAME');
        $new_MAIL_PASSWORD = $request->input('MAIL_PASSWORD');

        setEnvValue('MAIL_USERNAME', $new_MAIL_USERNAME);
        setEnvValue('MAIL_PASSWORD', "'$new_MAIL_PASSWORD'");
        setEnvValue('MAIL_FROM_ADDRESS', $new_MAIL_USERNAME);

        // Artisan::call('config:clear');
           return redirect()->route('settings.index')->with('success', 'Mail settings updated successfully.');
    }
     public function updatelinks(Request $request)
    {
       // Get textarea content
       $rawLinks = $request->input('links');
        // Split by newlines into array

        $linksArray = preg_split('/[\r\n,]+/', trim($rawLinks));
        // Optionally filter out empty lines
         $linksArray = array_filter($linksArray);

        // Load existing settings
        $settings = [];
        if (Storage::exists('settings.json')) {
            $settings = json_decode(Storage::get('settings.json'), true);
        }

        // Update the value
        $settings['links'] = $linksArray;

        // Save back to file
        Storage::put('settings.json', json_encode($settings));

        return back()->with('success', 'Links updated!');
    }
}
