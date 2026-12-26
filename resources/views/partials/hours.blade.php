<table class="hours">
    <caption class="sr">Opening hours</caption>
    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $i => $day)
        <tr @class(['today' => now()->isoWeekday() === $i + 1])><th scope="row">{{ $day }}</th><td>{{ $clinic['hours'][$i + 1] ?? 'Closed' }}</td></tr>
    @endforeach
</table>
