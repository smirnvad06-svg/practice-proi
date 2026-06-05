<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Styles -->

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/cred.css') }}" rel="stylesheet">
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>
                        
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('insert') }}">{{ __('Заполнение данных') }}</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('credits') }}">{{ __('Кредит') }}</a>
                        </li>
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Авторизация') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Регистрация') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Выйти') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <footer class="footer">
    <div class="footer-container container">
        <!-- Колонка 1: Логотип и контакты -->
        <div class="footer-column footer-brand">
            <img src="{{ asset('assets/image/welcomeimage.jpg') }}" alt="Logo" class="footer-logo">
            <div class="footer-contacts">
                <p><i class="phone-icon"></i> +1 (123) 456-7890</p>
                <p><i class="email-icon"></i> mail@dokidoki.com</p>
            </div>
        </div>

        <!-- Колонка 2: Навигация Услуги -->
        <div class="footer-column">
            <h5 class="footer-title">Услуги</h5>
            <ul class="footer-links">
                <li><a href="#">Документы</a></li>
                
            </ul>
        </div>

        <!-- Колонка 3: Навигация Организация -->
        <div class="footer-column">
            <h5 class="footer-title">Организация</h5>
            <ul class="footer-links">
                <li><a href="#">О нас</a></li>


            </ul>
        </div>
    </div>

    <!-- Нижняя часть подвала -->
    <div class="footer-bottom">
        <div class="container footer-bottom-wrapper">
            <p class="copyright">© 2026 dokidoki. Все права защищены.</p>
            <div class="accent-bar"></div>
            <div class="footer-legal-links">
                <a href="#">Политика конфиденциальности</a>
                <a href="#">Условия использования</a>
            </div>
        </div>
    </div>
</footer>

<style>

body {
    background-color: #d0ded8;
    font-family: 'Montserrat', sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
}

a {
    color: #ffffff;
    text-decoration: none;
    transition: all 0.3s ease;
}

h1, h2, h3, h4 {
    color: #18392b;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-top: 0;
}

/* Компоненты кнопка */
.btn-primary {
    background: #588b76 !important;
    border: none !important;
    font-weight: 700;
    text-transform: uppercase; 
    padding: 14px 35px !important; 
    border-radius: 8px !important;
    box-shadow: 0 4px 15px rgba(88, 139, 118, 0.4);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease !important;
    display: inline-block;
}

.btn-primary:hover {
    transform: translateY(-2px);
    background: #466f5e !important;
    box-shadow: 0 6px 20px rgba(88, 139, 118, 0.6);
}
/* Секция */
.section-header {
    text-align: center;
    width: 100%;
    margin: 80px auto 40px auto;
    padding: 0 20px;
}

.section-header .sub-title {
    font-size: 14px;
    text-transform: uppercase;
    color: #588b76;
    font-weight: 600;
    letter-spacing: 2px;
    display: block;
    margin-bottom: 8px;
}

.section-header h2 {
    font-size: 28px;
    margin-bottom: 15px;
}

.header-line {
    width: 60px;
    height: 4px;
    background: #588b76;
    margin: 0 auto;
    border-radius: 2px;
}

/* Эффект градиентного текста*/
.gradient-text {
    background: linear-gradient(45deg, #18392b, #588b76);
    -webkit-background-clip: text; 
    -webkit-text-fill-color: transparent; 
}

/* Секция Hero */
.Hero {
    display: flex;
    flex-direction: column-reverse;
    align-items: center;
    gap: 40px;
    padding: 20px;
}

.Hero-block {
    display: flex;
    flex-direction: column;
    gap: 20px;
    text-align: center;
}

.Hero-block h1 {
    font-size: 32px;
    line-height: 1.2;
}

.Hero-block p {
    font-size: 16px;
    color: #4a5568;
    line-height: 1.6;
}

.Hero-block .btn-primary {
    align-self: center; 
}

.Hero-image {
    width: 100%;
    max-width: 600px;
}

.Hero-image img {
    width: 100%;
    height: auto;
    max-height: 400px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Секция Content */
.content {
    display: flex;
    flex-direction: column;
    gap: 60px;
    padding: 20px;
}

.content-items {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 30px;
    width: 100%;
}

.content-text {
    width: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.content-text h3 {
    font-size: 22px;
    margin-bottom: 15px;
}

.content-text p {
    line-height: 1.7;
    color: #2d3748;
    margin: 0;
}

.content-image {
    width: 100%;
}

.content-image img {
    width: 100%;
    height: 250px;
    object-fit: cover; 
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* Секция Advantages */
.advantages {
    display: flex;
    flex-wrap: wrap; 
    justify-content: center;
    gap: 24px;
    padding: 20px;
}

.advantages-item {
    background-color: #588b76;
    border-radius: 16px;
    padding: 30px 24px;
    flex: 1;
    min-width: 260px;
    max-width: 280px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: 0.3s ease, box-shadow 0.3s ease;
}

.advantages-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(24, 57, 43, 0.25);
}

.advantages-item .icon-wrapper {
    background: rgba(255, 255, 255, 0.15);
    padding: 15px;
    border-radius: 50%;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.advantages-item img {
    width: 50px;
    height: 50px;
    object-fit: contain;
}

.advantages-item h4 {
    color: #ffffff;
    font-size: 18px;
    margin-bottom: 12px;
}

.advantages-item p {
    color: #e2e8f0;
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
}

/* Секция FAQ */
.FAQ {
    padding: 0 20px 60px 20px;
}

.FAQ-wrapper {
    max-width: 750px;
    margin: 0 auto;
}

.FAQ-item {
    background: #85aa9b;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    margin-bottom: 16px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    overflow: hidden;
    transition: all 0.3s ease;
}

.FAQ-item:hover {
    border-color: #588b76;
    background: #8cb2a3;
}

.FAQ-item summary {
    padding: 20px 24px;
    font-weight: 600;
    color: #18392b;
    cursor: pointer;
    list-style: none;
    user-select: none;
    position: relative;
    transition: background-color 0.3s ease, color 0.3s ease;
}

/* Стрелочка */
.FAQ-item summary::after {
    content: '➔';
    position: absolute;
    right: 24px;
    top: 50%;
    transform: translateY(-50%) rotate(90deg);
    transition: transform 0.3s ease;
    font-size: 12px;
}

.FAQ-item[open] summary::after {
    transform: translateY(-50%) rotate(-90deg);
}

.FAQ-item summary::-webkit-details-marker {
    display: none;
}

.FAQ-item[open] summary {
    background-color: #588b76;
    color: #ffffff;
}

.FAQ-answer {
    background-color: #588b76;
}

.FAQ-answer p {
    margin: 0;
    padding: 0 24px 20px 24px;
    color: #ffffff;
    line-height: 1.6;
    font-size: 15px;
}

/* Медиа-запросы */
@media (min-width: 768px) {
    .Hero {
        flex-direction: row;
        justify-content: space-between;
        padding: 40px 20px;
    }

    .Hero-block {
        text-align: left;
        width: 50%;
    }

    .Hero-block h1 {
        font-size: 46px;
    }

    .Hero-block .btn-primary {
        align-self: flex-start;
    }

    .section-header h2 {
        font-size: 36px;
    }

    .content-items {
        flex-direction: row;
        gap: 50px;
    }

    .content-left {
        flex-direction: row-reverse;
    }

    .content-right {
        flex-direction: row;
    }

    .content-text {
        width: 50%;
    }

    .content-image {
        width: 50%;
    }

    .content-image img {
        height: 350px;
    }
}
/* Стили подвала */
.footer {
    background-color: #588b76;
    margin-top: 80px;
    border-top: 5px solid #BDDBD0;
    color: #EEEEEE;
    font-size: 15px;
}

/* Контейнер с колонками */
.footer-container {
    display: flex;
    flex-direction: column;
    gap: 40px;
    padding: 60px 20px 40px 20px;
}

.footer-column {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Логотип */
.footer-logo {
    width: 150px;
    height: auto;
    max-height: 50px;
    object-fit: contain;
    border-radius: 6px;
}

/* Контакты */
.footer-contacts p {
    margin: 6px 0;
    color: #e2e8f0;
}

/* Заголовки колонок */
.footer-title {
    color: #18392b;
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
}

/* Списки ссылок */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-links a {
    color: #e2e8f0;
    transition: color 0.2s ease, padding-left 0.2s ease;
    display: inline-block;
}

.footer-links a:hover {
    color: #18392b;
    padding-left: 4px;
}

/* Нижняя панель копирайта */
.footer-bottom {
    background-color: #18392b;
    padding: 20px 20px;
}

.footer-bottom-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    text-align: center;
}

.footer-bottom p.copyright {
    margin: 0;
    color: #a0aec0;
    font-size: 14px;
}

/* Декоративная линия */
.accent-bar {
    width: 150px;
    height: 3px;
    background: linear-gradient(90deg, #588b76, #BDDBD0); 
    border-radius: 10px;
    margin: 0 auto; 
}

/* Ссылки на политики */
.footer-legal-links {
    display: flex;
    gap: 20px;
}

.footer-legal-links a {
    color: #a0aec0;
    font-size: 14px;
}

.footer-legal-links a:hover {
    color: #ffffff;
}

/* Медиа-запрос */
@media (min-width: 768px) {
    .footer-container {
        flex-direction: row;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 60px;
    }

    .footer-column {
        flex: 1;
    }
    
    
    .footer-brand {
        flex: 1.5;
    }

    
    .footer-column:not(:last-child) {
        border-right: 1px solid rgba(189, 219, 208, 0.3);
        padding-right: 40px;
    }
    
    .footer-column:not(:first-child) {
        padding-left: 40px;
    }

    
    .footer-bottom-wrapper {
        flex-direction: row;
        justify-content: space-between;
        text-align: left;
    }

    .accent-bar {
        display: none;
    }
}

.final-cta {
    padding: 0 20px;
    margin-top: 40px;
    margin-bottom: 20px;
    text-align: center;
}

.cta-box {
    background-color: #18392b;
    padding: 40px 30px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(24, 57, 43, 0.2);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}

.cta-box h2 {
    color: #ffffff;
    font-size: 24px;
    margin: 0;
}

.cta-box p {
    color: #BDDBD0;
    max-width: 500px;
    margin: 0;
    line-height: 1.6;
    font-size: 16px;
}

.cta-box .btn-primary {
    background: #588b76 !important;
    box-shadow: 0 4px 15px rgba(88, 139, 118, 0.3);
}

.cta-box .btn-primary:hover {
    background: #6ba38c !important;
    box-shadow: 0 6px 20px rgba(88, 139, 118, 0.5);
}


@media (min-width: 768px) {

    .cta-box {
        padding: 60px 40px;
    }
    
    .cta-box h2 {
        font-size: 32px;
    }
}
</style>
</body>
</html>
