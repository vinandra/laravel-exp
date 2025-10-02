<x-layout>
    <h1>hanya tersedia untuk admin</h1>

    @if ($name == 'Vinandra')
        <p>ini di dalam if kondisi</p>
    @endif

    <ul>
        @foreach ($var as $item)
            <li>
                <x-card href="/vinandra/{{ $item['id'] }}" :highlight="$item['age'] >= 20">
                    <h3>{{ $item['name'] }}</h3>
                </x-card>
            </li>
        @endforeach
    </ul>
</x-layout>
