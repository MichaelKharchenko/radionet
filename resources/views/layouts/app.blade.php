<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'RadioNet')</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
            background: #303030;
            padding: 15px;
        }

        nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
        }

        main {
            padding: 30px;
        }

        footer {
            border-top: 1px solid #ccc;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ url('/') }}">Головна</a>
        <a href="{{ url('/equipment') }}">Обладнання</a>
        <a href="{{ url('/about') }}">Про застосунок</a>
        <a href="{{ url('/contact') }}">Контакти</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        Харченко Михайло, РЕ-31 |
        RadioNet &copy; {{ date('Y') }}
    </footer>

</body>
</html>