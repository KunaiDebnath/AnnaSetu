
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AnnaSetu') | AnnaSetu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #216b50;
            --primary-dark: #103d2e;
            --sidebar: #103d2e;
            --background: #f4f6f1;
            --border: #dfe5df;
            --text: #173b30;
            --muted: #82918a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .main {
            flex: 1;
            min-width: 0;
            margin-left: 299px;
        }

        .content {
            padding: 32px 38px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--muted);
            margin-bottom: 28px;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 0;
            }

            .content {
                padding: 24px 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="app">

        @include('partials.sidebar')

        <div class="main">

            @include('partials.navbar')

            <main class="content">
                @yield('content')
            </main>

        </div>

    </div>

    @stack('scripts')

</body>
</html>
