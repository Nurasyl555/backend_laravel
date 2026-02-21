<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') | Моё Портфолио</title>

    <style>
        :root { --primary: #4f46e5; --dark: #1f2937; --light: #f3f4f6; }
        body { font-family: 'Inter', sans-serif; margin: 0; background: var(--light); color: var(--dark); line-height: 1.6; }
        .container { max-width: 800px; margin: 40px auto; padding: 20px; background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        header { text-align: center; padding: 20px 0; border-bottom: 2px solid var(--light); }
        .btn { display: inline-block; padding: 10px 20px; background: var(--primary); color: white; text-decoration: none; border-radius: 6px; transition: 0.3s; }
        .btn:hover { opacity: 0.8; transform: translateY(-2px); }
        footer { text-align: center; margin-top: 40px; font-size: 0.9rem; color: #6b7280; }
        .badge { background: #e0e7ff; color: #4338ca; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; margin: 5px; display: inline-block; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <nav>
            <a href="/" style="margin-right: 15px; color: var(--primary); font-weight: bold;">Главная</a>
            <a href="/about" style="color: var(--dark); text-decoration: none;">Об авторе</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>


</div>

</body>
</html>
