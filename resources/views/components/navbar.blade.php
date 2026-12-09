<div class="navbar-inner">
    <a class="navbar-brand" href="{{ route('welcome') }}">Training Institute</a>

    @auth
        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
        <form action="{{ route('logout') }}" method="POST" style="margin-left:auto">
            @csrf
            <button class="nav-link" type="submit">Log Out</button>
        </form>
    @endauth

    @guest
        <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}" style="margin-left:auto">Register</a>
        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
    @endguest
</div>
