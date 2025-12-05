<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/TextEncoder.php';

use App\TextEncoder;

$inputText = '';
$encoding = 'base64';
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputText = $_POST['text'] ?? '';
    $encoding = $_POST['encoding'] ?? 'base64';

    try {
        $encoder = new TextEncoder();

        if ($encoding === 'base64') {
            $result = $encoder->base64Encode($inputText);
        } elseif ($encoding === 'rot13') {
            $result = $encoder->rot13($inputText);
        } else {
            $error = 'Неизвестный тип кодирования';
        }
    } catch (Throwable $e) {
        $error = 'Произошла ошибка: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>TextEncoder — Base64 и ROT13</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f5f5f5; }
        h1 { color: #333; }
        form { background: #fff; padding: 20px; border-radius: 8px; max-width: 600px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        textarea { width: 100%; min-height: 100px; padding: 8px; resize: vertical; }
        .row { margin-bottom: 15px; }
        .result, .error { margin-top: 20px; padding: 15px; border-radius: 8px; max-width: 600px; }
        .result { background-color: #e8f5e9; border: 1px solid #c8e6c9; }
        .error { background-color: #ffebee; border: 1px solid #ffcdd2; color: #c62828; }
        .encoding-options { display: flex; gap: 15px; }
        button { padding: 10px 20px; border: none; border-radius: 4px; background-color: #1976d2; color: #fff; cursor: pointer; }
        button:hover { background-color: #1565c0; }
    </style>
</head>
<body>
    <h1>TextEncoder — Base64 и ROT13</h1>
    <p>Введите текст и выберите способ кодирования.</p>

    <form method="post">
        <div class="row">
            <label for="text"><strong>Текст для кодирования:</strong></label><br>
            <textarea name="text" id="text"><?php echo htmlspecialchars($inputText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
        </div>

        <div class="row">
            <strong>Тип кодирования:</strong><br>
            <div class="encoding-options">
                <label>
                    <input type="radio" name="encoding" value="base64" <?php echo $encoding === 'base64' ? 'checked' : ''; ?>>
                    Base64
                </label>
                <label>
                    <input type="radio" name="encoding" value="rot13" <?php echo $encoding === 'rot13' ? 'checked' : ''; ?>>
                    ROT13
                </label>
            </div>
        </div>

        <button type="submit">Закодировать</button>
    </form>

    <?php if ($error !== null): ?>
        <div class="error">
            <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($result !== null && $error === null): ?>
        <div class="result">
            <strong>Результат кодирования (<?php echo htmlspecialchars($encoding, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>):</strong>
            <pre><?php echo htmlspecialchars($result, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
        </div>
    <?php endif; ?>
</body>
</html>
