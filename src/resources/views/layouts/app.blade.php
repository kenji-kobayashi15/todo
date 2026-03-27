<!DOCTYPE html>
<html lang="jp">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css')}}" />
    <link rel="stylesheet" href="{{ asset('css/common.css')}}" />
    @yield('css')
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <div class="header-utilities">
                <a class="header__logo" href="/">
                    Todo
                </a>
                <nav>
                    <!-- ul 順序なしリストunordered listの略 -->
                    <ul class="header-nav">
                        <!-- li リスト項目listitemの略 -->
                        <!-- or は数字が入った順序となる -->
                        <li class="header-nav__item">
                            <a class="header-nav_link" href="/categories">カテゴリー一覧</a>
                        </li>
                    </ul>
                </nav>
            </div>

        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>

</html>