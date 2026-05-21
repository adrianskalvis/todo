<x-layout>

    <x-slot:title>
        {{ $diary->title }}
    </x-slot:title>

    <h1>{{ $diary->title }}</h1>
    <p> {{ $diary->content }} </p>

    <a href="/diaries/{{ $diary->id }}/edit">Rediģēt Ierakstu</a>
    <br><br>
    <form method="POST" action=" {{ $diary->id }} ">
        @csrf
        @method('DELETE')

        <button>Dzēst Ierakstu</button>

    </form>

</x-layout>
