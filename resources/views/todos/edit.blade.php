<x-layout>

    <x-slot:title>
        Rediģēt {{ $todo->content }}
    </x-slot:title>

    <h1>Rediģēt Ierakstu</h1>

    <form method="POST" action="/todos/{{ $todo->id }}">
        @csrf
        @method("PUT")

        <label for="content"><input id="content" name="content" type="text" value="{{ old("content", $todo->content) }}" /></label>

        <label>
            Izpildīts:
            <input name="completed" type="hidden" value="0">
            <input name="completed" type="checkbox" value="1"{{ old("completed", $todo->completed) ? 'checked' : '' }}>
        </label>

        <button>Saglabāt</button>

        @error("content")
        <p>{{ $message }}</p>
        @enderror

        @error("completed")
        <p>{{ $message }}</p>
        @enderror

    </form>

</x-layout>
