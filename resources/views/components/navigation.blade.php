<header>
    <nav>
        @guest
            <h1>Sveiks, viesi!</h1>
        @endguest
        <ul>
            @guest
                <li><a href="/">Sākums</a></li>
                <li><a href="/login">Pierakstīties (Ieet kontā)</a></li>
                <li><a href="/register">Reģistrēties (Jauns konts)</a></li>
            @endguest

            @auth
                <li><a href="/todos">Visi uzdevumi</a></li>
                <li><a href="/todos/create">Veidot uzdevumu</a></li>
                <li><a href="/diaries">Dienasgrāmata</a></li>
                <li><a href="/diaries/create">Veidot ierakstu</a></li>
                <li><a href="/why">Kāpēc?</a></li>
            @endauth
        </ul>
        @auth
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit">Atteikties</button>
                </form>
            @endauth
    </nav>
</header>
