@if ($errors->any())
    <section class="form-errors" tabindex="-1" data-form-errors aria-labelledby="form-errors-title">
        <h2 id="form-errors-title">Check the highlighted fields</h2>
        <ul>
            @foreach ($errors->getMessages() as $field => $messages)
                <li><a href="#{{ $field }}">{{ $messages[0] }}</a></li>
            @endforeach
        </ul>
    </section>
@endif
