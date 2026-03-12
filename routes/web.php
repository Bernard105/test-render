<?php

return [
    '/' => function () {
        return <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Laravel Test Like</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 720px; margin: 40px auto; line-height: 1.6; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 4px; }
        .box { border: 1px solid #ddd; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Project test XAMPP dang chay</h1>
        <p>Day la project PHP cau truc giong Laravel de ban test nhanh tren XAMPP.</p>
        <p>Thu cac duong dan:</p>
        <ul>
            <li><a href="./">/</a></li>
            <li><a href="about">/about</a></li>
            <li><a href="hello?name=Dev">/hello?name=Dev</a></li>
        </ul>
    </div>
</body>
</html>
HTML;
    },
    '/about' => function () {
        return '<h1>About page</h1><p>XAMPP + PHP dang hoat dong binh thuong.</p>';
    },
    '/hello' => function () {
        $name = $_GET['name'] ?? 'ban';
        return '<h1>Hello, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!</h1>';
    },
];
