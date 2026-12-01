<?php
$errors = [];
$name = '';
$email = '';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($isPost) {
    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';

    if (trim($name) === '') {
        $errors[] = "Поле «Ім’я» не може бути порожнім.";
    }

    if (trim($email) === '') {
        $errors[] = "Поле «Email» не може бути порожнім.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email має некоректний формат.";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>Результат</title>
  <link rel="stylesheet" href="../public/style.css">
</head>
<body class="result-page">
  <div class="card">
    <h2>Результат</h2>

    <?php if (!$isPost): ?>
      <div class="msg error">Будь ласка, відкрийте форму.</div>

    <?php elseif ($errors): ?>
      <ul class="msg error">
        <?php foreach ($errors as $err): ?>
          <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
      </ul>

    <?php else: ?>
      <div class="msg success">
        Дякуємо, <b><?= htmlspecialchars($name) ?></b>!
        Ваш email <b><?= htmlspecialchars($email) ?></b> успішно збережено.
      </div>
    <?php endif; ?>

    <a href="../public/form.html">← Повернутися до форми</a>
  </div>
</body>
</html>