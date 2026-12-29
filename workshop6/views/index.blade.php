@extends('layout')

@section('title', 'Full Stack')

@section('content')

<section class="hero">
    <figure>
        <img src="audio, img/LearnIT.jpg" class="hero-img" alt="hero">
    </figure>

    <div class="hero-text">
        <p>WELCOME TO THE LearnIT</p>
        <h1>Learn. Build. Grow.</h1>
        <p>Explore programming resources, learn new skills and build your knowledge in web development.</p>
        <a href="#resources" class="btn">Explore Resources</a>
    </div>
</section>

<section id="resources" class="resources">

    <div class="main-content">

        <h2>Learning Resources</h2>
        <p>Explore different topics in web development.</p>

        <form method="get" action="index.php">

            <input type="search" name="q"
                   placeholder="Search resources"
                   value="{{ $search }}">

            <select name="filter">

                <option value="">All Levels</option>

                <option value="Beginner"
                    {{ $filter === 'Beginner' ? 'selected' : '' }}>
                    Beginner
                </option>

                <option value="Intermediate"
                    {{ $filter === 'Intermediate' ? 'selected' : '' }}>
                    Intermediate
                </option>

            </select>

            <button type="submit">Search</button>

            <a href="index.php">Reset</a>

        </form>

        <div class="resource-grid">

            @forelse ($resources as $resource)

                @include('partials.resource-card', ['resource' => $resource])

            @empty

                <p>No records found.</p>

            @endforelse

        </div>

        @for ($i = 1; $i <= $totalPages; $i++)

            @php
                $linkParams = ['page' => $i];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }

                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }

                $url = 'index.php?' . http_build_query($linkParams);
            @endphp

            <a href="{{ $url }}">{{ $i }}</a>

        @endfor

        <section class="modules">
            <h2>Study Modules</h2>

            <ul>
                <li>Introduction to Web Development</li>
                <li>HTML Structure and Elements</li>
                <li>CSS Styling and Layout</li>
                <li>Flexbox and CSS Grid</li>
                <li>Responsive Web Design</li>
            </ul>
        </section>

        <section id="tutorials" class="tutorials">

            <h2>Video Tutorial</h2>

            <figure>
                <video controls width="100%">
                    <source src="audio, img/Vid.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>

                <figcaption>Watch a video tutorial to improve your web development knowledge.</figcaption>
            </figure>

            <h2>Audio Learning</h2>
            <p>Listen to an audio learning resource.</p>

            <audio controls>
                <source src="audio, img/audio.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>

        </section>

    </div>

    <aside class="sidebar">

        <h2>Study Tips</h2>

        <ul>
            <li>Practice coding every day.</li>
            <li>Take notes while learning.</li>
            <li>Build small projects.</li>
            <li>Review what you learned.</li>
        </ul>

        <h3>Announcements</h3>
        <p>New web development learning materials are available this week.</p>

        <h3>Useful Websites</h3>

        <ul>
            <li>
                <a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a>
            </li>

            <li>
                <a href="https://www.w3schools.com/" target="_blank">W3Schools</a>
            </li>

            <li>
                <a href="https://www.freecodecamp.org/" target="_blank">freeCodeCamp</a>
            </li>
        </ul>

    </aside>

</section>

@endsection
