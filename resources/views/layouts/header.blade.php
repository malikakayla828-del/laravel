<header>
    <h1 style="text-align: center">My Personal Website</h1>
</header>
<nav>
    <ul>
        <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
            <a href="/beranda">Beranda</a>
        </li>
        <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
            <a href="/datadiri">Data Diri</a>
        </li>
        <li class="{{ request()->routeIs('aktivitas') ? 'active' : '' }}">
            <a href="/aktivitas">Aktivitas</a>
        </li>
        <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
            <a href="/kontak">Kontak</a>
        </li>
    </ul>
</nav>
@yield('content')
<style>
    nav {
        background-color: #f8f9fa;
        padding: 10px;
    }

    ul{
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
        gap: 15px;
    }

    li {
        display: inline;
    }

    a {
        text-decoration: none;
        color: #007bff;
    }

    .active a {
        font-weight: bold;
        color: #011b37;
    }
</style>

