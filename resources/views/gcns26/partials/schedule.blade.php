@php
    $scheduleData = App\Models\Event\Schedule::query()->where('gcns', 2026)->orderBy('scheduleDate', 'asc')->get();
@endphp

<div class="gcns-schedule-list">
    @forelse ($scheduleData as $dayIndex => $schedule)
        @php
            $sessionData = App\Models\Event\ScheduleSession::where('scheduleId', $schedule->id)
                ->orderBy('startTime', 'asc')->get();
            $scheduleDate = $schedule->scheduleDate
                ? date_format(date_create($schedule->scheduleDate), 'j F Y')
                : 'Programme day ' . ($dayIndex + 1);
        @endphp
        <section class="gcns-schedule-day" aria-labelledby="gcns-day-{{ $dayIndex }}">
            <header class="gcns-schedule-day__header">
                <span class="gcns-card-kicker">Day {{ str_pad($dayIndex + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <h3 id="gcns-day-{{ $dayIndex }}">{{ $scheduleDate }}</h3>
            </header>
            <div class="gcns-session-list">
                @forelse ($sessionData as $session)
                    @php
                        $start = $session->startTime ? date_format(date_create($session->startTime), 'h:i A') : '';
                        $end = $session->endTime ? date_format(date_create($session->endTime), 'h:i A') : '';
                    @endphp
                    <details class="gcns-session">
                        <summary class="gcns-session__summary">
                            <span class="gcns-session__time">{{ $start }}{{ $end ? ' – ' . $end : '' }}</span>
                            <span class="gcns-session__main">
                                <strong>{{ $session->title }}</strong>
                                @if ($session->sessionTag)
                                    <span class="gcns-session__tag">{{ $session->sessionTag }}</span>
                                @endif
                            </span>
                            <span class="gcns-session__toggle" aria-hidden="true">+</span>
                        </summary>
                        <div class="gcns-session__content">{!! $session->description !!}</div>
                    </details>
                @empty
                    <p class="gcns-empty-state">The programme for this day will be updated soon.</p>
                @endforelse
            </div>
        </section>
    @empty
        <p class="gcns-empty-state">The conference schedule will be announced soon.</p>
    @endforelse
</div>
