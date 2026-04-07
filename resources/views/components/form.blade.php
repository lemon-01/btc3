@props(['action', 'method' => 'POST', 'enctype' => null])

<form action="{{ $action }}" method="POST" @if($enctype) enctype="{{ $enctype }}" @endif class="card">
    @csrf
    @if (!in_array(strtoupper($method), ['GET', 'POST']))
        @method($method)
    @endif

    {{ $slot }}
</form>
