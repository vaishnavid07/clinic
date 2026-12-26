<a class="brand" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
    @include('partials.care-mark', ['badge' => true])
    <span>{{ $clinic['name'] }}</span>
</a>
