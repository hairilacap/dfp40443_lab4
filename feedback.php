<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$ratingRaw = trim((string)($_POST['rating'] ?? ''));
$rating = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Semak CSRF token
    $token = (string)($_POST['token'] ?? '');

    if (!isValidToken($token)) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    // Validasi nama
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Isi nama dan pastikan tidak melebihi 50 aksara.';
    }

    // Validasi e-mel
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Alamat e-mel tidak sah.';
    }

    // Validasi penilaian
    $rating = filter_var($ratingRaw, FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 1,
            'max_range' => 5
        ]
    ]);

    if ($rating === false) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    // Validasi CAPTCHA
    $captchaAnswer = trim((string)($_POST['captcha'] ?? ''));

    if (!isCorrectCaptcha($captchaAnswer)) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    // Semak keputusan
    $success = empty($errors);

    // Jana CAPTCHA baharu jika terdapat ralat
    if (!$success) {
        $captchaQuestion = newCaptcha();
    }

} else {
    $captchaQuestion = newCaptcha();
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Maklum Balas Kursus</title>
</head>

<body>

<h1>Maklum Balas Kursus</h1>

<?php if ($success): ?>

    <p>Terima kasih, <?= escape($name) ?>.</p>
    <p>Penilaian anda: <?= escape((string)$rating) ?></p>
    <p>E-mel anda: <?= escape($email) ?></p>

<?php else: ?>

    <?php foreach ($errors as $error): ?>
        <p style="color:red">
            <?= escape($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post">

        <input type="hidden"
               name="token"
               value="<?= escape(csrfToken()) ?>">

        <p>
            Nama:
            <input type="text"
                   name="name"
                   value="<?= escape($name) ?>">
        </p>

        <p>
            E-mel:
           <input type="text"
                  name="email"
                  value="<?= escape($email) ?>">
        </p>

        <p>
            Penilaian (1-5):
            <input type="text"
                   name="rating"
                   value="<?= escape($ratingRaw) ?>">
        </p>

        <p>
            Berapakah <?= escape($captchaQuestion) ?>?
            <input type="text" name="captcha">
        </p>

        <button type="submit">Hantar</button>

    </form>

<?php endif; ?>

</body>
</html>