<article class="card">

    <img src="{{ (strpos($resource['image'], '/') === false && strpos($resource['image'], '\\') === false)
        ? 'uploads/' . $resource['image']
        : $resource['image'] }}"
        class="img"
        alt="{{ $resource['alt'] }}">

    <h3>{{ $resource['title'] }}</h3>

    <p>{{ $resource['description'] }}</p>

    <p class="btn">Learn {{ $resource['title'] }}</p>

    <a href="edit.php?id={{ $resource['id'] }}">Edit</a>
    <a href="delete.php?id={{ $resource['id'] }}">Delete</a>

</article>
