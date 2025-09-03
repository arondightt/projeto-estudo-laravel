<header class="navbar nav d-flex flex-wrap justify-content-center py-2 border-bottom fixed-top" data-bs-theme="light">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none">
        <svg class="bi me-2" width="40" height="32"><use xlink:href="#bootstrap"></use></svg>
        <span class="fs-4">Ficticio</span>
    </a>
    <ul class="nav nav-pills me-4">
        <li class="nav-item"><a href="{{route('home')}}" class="nav-link" aria-current="page">Home</a></li>
        <li class="nav-item"><a href="{{route('login')}}" class="nav-link">Login</a></li>
        <li class="nav-item"><a href="{{route('client.index')}}" class="nav-link">Client</a></li>
    </ul>
</header>