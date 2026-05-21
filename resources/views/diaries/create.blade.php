<x-layout>

    <x-slot:title>Veidot Ierakstu</x-slot:title>
    <h1>Rakstīt Ierakstu Dienasgrāmatā</h1>

    <form method="POST" action="/diaries">
        @csrf
        <li><label for="title">Nosaukums</label><input id="title" name="title" /></li>
        <li><label for="content">Ieraksta Saturs</label><input id="content" name="content" /></li>
        <li><label for="date">Datuma Izvēlne</label><input id="date" name="date" type="date"/></li>
        <button>Saglabāt</button>
        @foreach ($errors->messages() as $field => $messages)
            @foreach ($messages as $message)
                <p>{{ $field }}: {{ $message }}</p>
            @endforeach
        @endforeach
    </form>

</x-layout>
