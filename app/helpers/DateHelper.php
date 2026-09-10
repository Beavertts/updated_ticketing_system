<?php

class DateHelper
{
    /**
     * Convert UTC datetime to user's timezone
     * 
     * @param string $utcDateTime UTC datetime string
     * @param string $userTimezone User's timezone (e.g., 'America/New_York')
     * @param string $format Output format
     * @return string Formatted datetime in user's timezone
     */
    public static function toUserTimezone($utcDateTime, $userTimezone = 'UTC', $format = 'M d, Y h:i A')
    {
        if (empty($utcDateTime)) {
            return '';
        }

        try {
            // Create DateTime object in UTC
            $date = new DateTime($utcDateTime, new DateTimeZone('UTC'));
            
            // Convert to user's timezone
            $date->setTimezone(new DateTimeZone($userTimezone));
            
            // Return formatted date
            return $date->format($format);
        } catch (Exception $e) {
            // If conversion fails, return original
            return date($format, strtotime($utcDateTime));
        }
    }

    /**
     * Get current UTC datetime
     * 
     * @return string Current datetime in UTC
     */
    public static function nowUTC()
    {
        $date = new DateTime('now', new DateTimeZone('UTC'));
        return $date->format('Y-m-d H:i:s');
    }

    /**
     * Convert user's local time to UTC for storage
     * 
     * @param string $dateTime DateTime string in user's timezone
     * @param string $userTimezone User's timezone
     * @return string DateTime in UTC
     */
    public static function toUTC($dateTime, $userTimezone = 'UTC')
    {
        try {
            // Create DateTime object in user's timezone
            $date = new DateTime($dateTime, new DateTimeZone($userTimezone));
            
            // Convert to UTC
            $date->setTimezone(new DateTimeZone('UTC'));
            
            // Return formatted date for database
            return $date->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return date('Y-m-d H:i:s', strtotime($dateTime));
        }
    }

    /**
     * Get relative time (e.g., "2 hours ago", "3 days ago")
     * 
     * @param string $utcDateTime UTC datetime string
     * @param string $userTimezone User's timezone
     * @return string Relative time string
     */
    public static function timeAgo($utcDateTime, $userTimezone = 'UTC')
    {
        if (empty($utcDateTime)) {
            return '';
        }

        try {
            // Create DateTime objects
            $date = new DateTime($utcDateTime, new DateTimeZone('UTC'));
            $date->setTimezone(new DateTimeZone($userTimezone));
            
            $now = new DateTime('now', new DateTimeZone($userTimezone));
            
            // Calculate difference
            $diff = $now->diff($date);
            
            // Format relative time
            if ($diff->y > 0) {
                return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
            } elseif ($diff->m > 0) {
                return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
            } elseif ($diff->d > 0) {
                return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
            } elseif ($diff->h > 0) {
                return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
            } elseif ($diff->i > 0) {
                return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
            } else {
                return 'Just now';
            }
        } catch (Exception $e) {
            return '';
        }
    }

    /**
     * Get timezone offset string (e.g., "GMT+5:30")
     * 
     * @param string $timezone Timezone identifier
     * @return string Offset string
     */
    public static function getTimezoneOffset($timezone)
    {
        try {
            $tz = new DateTimeZone($timezone);
            $now = new DateTime('now', $tz);
            $offset = $tz->getOffset($now);
            
            $hours = floor(abs($offset) / 3600);
            $minutes = floor((abs($offset) % 3600) / 60);
            
            $sign = $offset >= 0 ? '+' : '-';
            
            if ($minutes > 0) {
                return "GMT{$sign}{$hours}:" . str_pad($minutes, 2, '0', STR_PAD_LEFT);
            } else {
                return "GMT{$sign}{$hours}";
            }
        } catch (Exception $e) {
            return 'GMT';
        }
    }

    /**
     * Get list of common timezones
     * 
     * @return array Array of timezone identifiers grouped by region
     */
    public static function getTimezones()
    {
        return [
            'Africa' => [
                'Africa/Accra' => 'Accra (GMT)',
                'Africa/Cairo' => 'Cairo (GMT+2)',
                'Africa/Lagos' => 'Lagos (GMT+1)',
                'Africa/Nairobi' => 'Nairobi (GMT+3)',
                'Africa/Johannesburg' => 'Johannesburg (GMT+2)',
            ],
            'America' => [
                'America/New_York' => 'New York (EST/EDT)',
                'America/Chicago' => 'Chicago (CST/CDT)',
                'America/Denver' => 'Denver (MST/MDT)',
                'America/Los_Angeles' => 'Los Angeles (PST/PDT)',
                'America/Toronto' => 'Toronto (EST/EDT)',
                'America/Mexico_City' => 'Mexico City (CST)',
            ],
            'Asia' => [
                'Asia/Dubai' => 'Dubai (GMT+4)',
                'Asia/Kolkata' => 'Mumbai/Kolkata (GMT+5:30)',
                'Asia/Shanghai' => 'Beijing/Shanghai (GMT+8)',
                'Asia/Tokyo' => 'Tokyo (GMT+9)',
                'Asia/Singapore' => 'Singapore (GMT+8)',
                'Asia/Hong_Kong' => 'Hong Kong (GMT+8)',
            ],
            'Europe' => [
                'Europe/London' => 'London (GMT/BST)',
                'Europe/Paris' => 'Paris (CET/CEST)',
                'Europe/Berlin' => 'Berlin (CET/CEST)',
                'Europe/Rome' => 'Rome (CET/CEST)',
                'Europe/Moscow' => 'Moscow (GMT+3)',
            ],
            'Pacific' => [
                'Pacific/Auckland' => 'Auckland (GMT+12/+13)',
                'Pacific/Fiji' => 'Fiji (GMT+12)',
                'Australia/Sydney' => 'Sydney (GMT+10/+11)',
            ],
            'UTC' => [
                'UTC' => 'UTC (Universal Time)',
            ],
        ];
    }

    /**
     * Format datetime for JavaScript
     * 
     * @param string $utcDateTime UTC datetime string
     * @return string ISO 8601 format for JavaScript
     */
    public static function toISO8601($utcDateTime)
    {
        if (empty($utcDateTime)) {
            return '';
        }

        try {
            $date = new DateTime($utcDateTime, new DateTimeZone('UTC'));
            return $date->format('c'); // ISO 8601 format
        } catch (Exception $e) {
            return '';
        }
    }
}
