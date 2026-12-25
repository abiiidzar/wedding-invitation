<?php

namespace App\View;

use App\Models\Event;

final class EventCalendar
{
    public static function make(Event $event): array
    {
        $start = $event->date->copy()->shiftTimezone($event->timezone ?: 'Asia/Jakarta')
            ->setTimeFrom($event->time_start);
        $end = $event->time_end ? $start->copy()->setTimeFrom($event->time_end) : null;
        $estimated = !$end || $end->equalTo($start);
        if ($estimated) {
            $end = $start->copy()->addHour();
        } elseif ($end->lessThan($start)) {
            $end->addDay();
        }

        $from = $start->utc()->format('Ymd\THis\Z');
        $to = $end->utc()->format('Ymd\THis\Z');
        $title = $event->name ?: 'Pernikahan';
        $location = implode(', ', array_filter([$event->location, $event->location_detail], 'filled'));
        $map = filled($event->maps_url) ? trim($event->maps_url) : null;
        $query = http_build_query([
            'action' => 'TEMPLATE', 'text' => $title, 'dates' => "$from/$to",
            'location' => $location, 'details' => $map,
        ], '', '&', PHP_QUERY_RFC3986);

        $lines = [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Wedding Invitation//Calendar//ID',
            'BEGIN:VEVENT', 'UID:event-'.$event->getKey().'@'.parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.now('UTC')->format('Ymd\THis\Z'),
            'DTSTART:'.$from, 'DTEND:'.$to,
            'SUMMARY:'.self::escape($title), 'LOCATION:'.self::escape($location),
        ];
        if ($map !== null) {
            $lines[] = 'DESCRIPTION:'.self::escape($map);
        }
        $lines[] = 'END:VEVENT';
        $lines[] = 'END:VCALENDAR';

        // RFC 5545: fold at 75 octets, counting the continuation space.
        $ics = '';
        foreach ($lines as $line) {
            while (strlen($line) > 75) {
                $part = mb_strcut($line, 0, 75, 'UTF-8');
                $ics .= $part."\r\n";
                $line = ' '.substr($line, strlen($part));
            }
            $ics .= $line."\r\n";
        }

        return [
            'google' => 'https://calendar.google.com/calendar/render?'.$query,
            'ics' => 'data:text/calendar;charset=utf-8;base64,'.base64_encode($ics),
            'estimated' => $estimated,
        ];
    }

    private static function escape(string $text): string
    {
        return strtr($text, [
            '\\' => '\\\\', ',' => '\\,', ';' => '\\;',
            "\r\n" => '\\n', "\n" => '\\n', "\r" => '\\n',
        ]);
    }
}
