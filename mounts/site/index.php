<?php
// Простенький роутер по параметру ?page=
$page = $_GET['page'] ?? 'home';

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Обработка формы "Контакты"
$formMessage = null;
if ($page === 'contact' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $text  = trim($_POST['text']  ?? '');

    if ($name === '' || $email === '' || $text === '') {
        $formMessage = 'Пожалуйста, заполните все поля.';
    } else {
        $formMessage = 'Спасибо, ' . e($name) . '! Ваше сообщение получено.';
        // Здесь в реальном проекте можно было бы отправить письмо или сохранить в БД
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Учебный PHP сайт</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
        header { margin-bottom: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #3366cc; }
        nav a.active { font-weight: bold; text-decoration: underline; }
        main { margin-top: 20px; }
        .card { border: 1px solid #ddd; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        form div { margin-bottom: 10px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], textarea { width: 100%; padding: 6px; box-sizing: border-box; }
        .message { padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        .message.error { background: #ffe0e0; border: 1px solid #ff8080; }
        .message.success { background: #e0ffe5; border: 1px solid #80c080; }
        footer { margin-top: 40px; font-size: 0.9em; color: #777; }
    </style>
</head>
<body>
<header>
    <h1>Учебный PHP-сайт</h1>
    <nav>
        <a href="?page=home"    class="<?php echo $page === 'home' ? 'active' : ''; ?>">Главная</a>
        <a href="?page=about"   class="<?php echo $page === 'about' ? 'active' : ''; ?>">О сайте</a>
        <a href="?page=contact" class="<?php echo $page === 'contact' ? 'active' : ''; ?>">Контакты</a>
        <a href="?page=phpinfo" class="<?php echo $page === 'phpinfo' ? 'active' : ''; ?>">phpinfo()</a>
    </nav>
</header>

<main>
    <?php if ($page === 'home'): ?>
        <div class="card">
            <h2>Главная страница</h2>
            <p>Это простой учебный сайт на PHP для лабораторной работы.</p>
            <ul>
                <li>Вывод динамического времени сервера;</li>
                <li>Простая маршрутизация через <code>$_GET['page']</code>;</li>
                <li>Форма обратной связи (POST, обработка на сервере);</li>
                <li>Страница с <code>phpinfo()</code> для проверки конфигурации.</li>
            </ul>
            <p><strong>Текущее серверное время:</strong> <?php echo date('d.m.Y H:i:s'); ?></p>
        </div>
    <?php elseif ($page === 'about'): ?>
        <div class="card">
            <h2>О сайте</h2>
            <p>Этот сайт сделан специально для лабораторной работы по Docker и PHP.</p>
            <p>Основные используемые элементы PHP:</p>
            <ul>
                <li>Суперглобальные массивы <code>$_GET</code> и <code>$_POST</code>;</li>
                <li>Функция <code>date()</code> для вывода времени;</li>
                <li>Функция <code>htmlspecialchars()</code> для защиты от XSS;</li>
                <li>Простая обработка форм.</li>
            </ul>
        </div>
    <?php elseif ($page === 'contact'): ?>
        <div class="card">
            <h2>Контакты</h2>

            <?php if ($formMessage !== null): ?>
                <div class="message <?php echo strpos($formMessage, 'Спасибо') === 0 ? 'success' : 'error'; ?>">
                    <?php echo $formMessage; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="?page=contact">
                <div>
                    <label for="name">Имя:</label>
                    <input type="text" id="name" name="name"
                           value="<?php echo e($_POST['name'] ?? ''); ?>">
                </div>
                <div>
                    <label for="email">E-mail:</label>
                    <input type="text" id="email" name="email"
                           value="<?php echo e($_POST['email'] ?? ''); ?>">
                </div>
                <div>
                    <label for="text">Сообщение:</label>
                    <textarea id="text" name="text" rows="4"><?php echo e($_POST['text'] ?? ''); ?></textarea>
                </div>
                <button type="submit">Отправить</button>
            </form>
        </div>
    <?php elseif ($page === 'phpinfo'): ?>
        <div class="card">
            <h2>Информация о PHP</h2>
            <p>Ниже вывод <code>phpinfo()</code> (можно использовать для проверки конфигурации PHP в контейнере).</p>
        </div>
        <?php phpinfo(); ?>
    <?php else: ?>
        <div class="card">
            <h2>404 — страница не найдена</h2>
            <p>Такой страницы нет. Вернуться на <a href="?page=home">главную</a>.</p>
        </div>
    <?php endif; ?>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Учебный PHP-сайт
</footer>

</body>
</html>
