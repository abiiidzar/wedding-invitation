<section id="events" class="letter-events" aria-labelledby="events-title">
    <h2 id="events-title">Rangkaian Acara</h2>
    <div class="letter-event-list">
        @foreach ($invitation->events as $event)
            <article class="letter-event">
                <div class="letter-event-time">
                    <time datetime="{{ $event->date->toDateString() }}">{{ $event->date->copy()->locale('id')->translatedFormat('l, j F Y') }}</time>
                    @if ($event->time_start)
                        <p>
                            <time datetime="{{ $event->time_start->format('H:i') }}">{{ $event->time_start->format('H:i') }}</time>
                            @if ($event->time_end)
                                <span aria-hidden="true">–</span>
                                <time datetime="{{ $event->time_end->format('H:i') }}">{{ $event->time_end->format('H:i') }}</time>
                            @endif
                        </p>
                    @endif
                </div>
                <div class="letter-event-details">
                    <h3>{{ $event->name ?: ($event->type_label ?: 'Acara') }}</h3>
                    @if (filled($event->location))
                        <p class="letter-event-location">{{ $event->location }}</p>
                    @endif
                    @if (filled($event->location_detail))
                        <p class="letter-event-address">{{ $event->location_detail }}</p>
                    @endif
                    @if (filled($event->maps_url) || ($event->date && $event->time_start))
                        @php($calendar = $event->date && $event->time_start ? \App\View\EventCalendar::make($event) : null)
                        <div class="letter-event-actions" x-data="{ calendarOpen: false }"
                             @keydown.escape="if (calendarOpen) { calendarOpen = false; $refs.toggle.focus() }"
                             @click.outside="calendarOpen = false">
                            @if (filled($event->maps_url))
                                <a href="{{ trim($event->maps_url) }}" target="_blank" rel="noreferrer">Peta</a>
                            @endif
                            @if ($calendar)
                                <button type="button" x-ref="toggle" @click="calendarOpen = !calendarOpen"
                                        :aria-expanded="calendarOpen" aria-controls="event-calendar-{{ $loop->index }}">
                                    Kalender
                                </button>
                                <div id="event-calendar-{{ $loop->index }}" class="letter-calendar" hidden :hidden="!calendarOpen">
                                    @if ($calendar['estimated'])
                                        <p>Durasi kalender: 1 jam (perkiraan).</p>
                                    @endif
                                    <a href="{{ $calendar['google'] }}" target="_blank" rel="noopener noreferrer">Google Calendar</a>
                                    <a href="{{ $calendar['ics'] }}" download="acara-{{ $event->getKey() ?: $loop->index }}.ics">Unduh kalender (.ics)</a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</section>
