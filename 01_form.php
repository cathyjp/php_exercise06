<?php
$age = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $age = $_POST['age'];
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>フォームの作成</title>
</head>

<body>
    <h1>POSTメソッド</h1>
    <form action="" method="post">
        <label for="">年齢</label>
        <br>
        <input type="text" name="age" id="">
        <br>
        <button type="submit">送信</button>
    </form>
    <?php if ($age): ?>
        <p><?= '私は' . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . '歳です' ?></p>
    <?php endif; ?>
</body>

</html>
