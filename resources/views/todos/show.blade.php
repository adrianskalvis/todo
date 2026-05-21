<x-layout>

    <x-slot:title>
        {{ $todo->content }}
    </x-slot:title>

    <h1>{{ $todo->content }}</h1>

    <p>Pabeigts?: {{ old("completed", $todo->completed) ? 'YES' : 'NĒ' }}</p>

    <a href="/todos/{{ $todo->id }}/edit">Rediģēt uzdevumu</a>
    <br><br>
    <form method="POST" action="{{ $todo->id }}">
        @csrf
        @method('DELETE')

        <button>Dzēst Uzdevumu</button>
    </form>

</x-layout>
