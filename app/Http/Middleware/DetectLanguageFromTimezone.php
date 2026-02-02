<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;

class DetectLanguageFromTimezone
{
    /**
     * Map timezone to language code
     */
    private function getLanguageFromTimezone(string $timezone): string
    {
        $timezoneToLanguage = [
            // India timezones
            'Asia/Kolkata' => 'hi',
            'Asia/Calcutta' => 'hi',
            'Asia/Delhi' => 'hi',
            'Asia/Mumbai' => 'hi',
            
            // US timezones
            'America/New_York' => 'en',
            'America/Chicago' => 'en',
            'America/Denver' => 'en',
            'America/Los_Angeles' => 'en',
            'America/Phoenix' => 'en',
            'America/Anchorage' => 'en',
            'America/Detroit' => 'en',
            'America/Indianapolis' => 'en',
            'America/New_York' => 'en',
            'America/Puerto_Rico' => 'en',
            'America/Toronto' => 'en',
            'America/Vancouver' => 'en',
            
            // Italy timezones
            'Europe/Rome' => 'it',
            'Europe/Milan' => 'it',
            
            // Other common timezones
            'Europe/London' => 'en',
            'Europe/Paris' => 'fr',
            'Europe/Berlin' => 'de',
            'Europe/Madrid' => 'es',
            'Asia/Tokyo' => 'ja',
            'Asia/Shanghai' => 'zh',
            'Asia/Dubai' => 'ar',
            'Asia/Karachi' => 'ur',
            'Asia/Dhaka' => 'bn',
        ];

        return $timezoneToLanguage[$timezone] ?? 'en';
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if timezone is sent in session (from previous request)
        $timezone = $request->session()->get('user_timezone');

        if ($timezone) {
            $locale = $this->getLanguageFromTimezone($timezone);
            
            // Set Laravel locale
            App::setLocale($locale);
        } else {
            // Fallback: try to detect from Accept-Language header
            $preferredLanguage = $request->getPreferredLanguage(['en', 'hi', 'it', 'fr', 'de', 'es', 'ja', 'zh', 'ar', 'ur', 'bn']);
            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
            }
        }

        return $next($request);
    }
}
