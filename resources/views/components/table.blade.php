@props(['headers' => [], 'rows' => []])

<table {{ $attributes->merge(['class' => 'table table-bordered table-hover']) }}>
    @if(count($headers) > 0)
    <thead class="table-dark">
        <tr>
            @foreach($headers as $header)
                <th>{{ $header }}</th>
            @endforeach
        </tr>
    </thead>
    @endif
    
    <tbody>
        {{ $slot }}
    </tbody>
</table>