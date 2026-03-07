<h1> {{ $heading }}</h1>

@if(count($listings) == 0)
    {{'No available Listings'}}
@endif

@foreach($listings as $listing)

    <h2>
        <a href="/Listings/{{ $listing['id'] }}">
            {{$listing['title']}}
        </a>
    </h2>

    <p>
        {{$listing['description']}}
    </p>

@endforeach


