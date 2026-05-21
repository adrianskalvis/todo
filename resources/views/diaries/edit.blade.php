<x-layout>

    <x-slot:title>
        Rediģēt {{ $diary->title }}
    </x-slot:title>

    <h1>Rediģēt Ierakstu</h1>

    <form method="POST" action="/diaries/{{ $diary->id }}">
        @csrf
        @method('PUT')

        <label for="title">Ieraksta Nosaukums: <input id="title" name="title" type="text" value="{{ old("title", $diary->title) }}" /></label>
        <br>
        <label for="content">Saturs: <input id="content" name="content" type="text" value="{{ old("content", $diary->content) }}" /></label>
        <br>
        <label for="date">Datums: <input id="date" name="date" type="date" value="{{ old("date", $diary->date) }}" /></label>
        <br><br>

        <button>Saglabāt</button>

        @error("title")
        <p> {{ $message }} </p>
        @enderror

        @error("content")
        <p> {{ $message }} </p>
        @enderror

        @error("date")
        <p> {{ $message }} </p>
        @enderror

    </form>

</x-layout>
