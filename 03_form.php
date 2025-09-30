<?php
$age = '';
$err_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $age = $_POST['age'];

    if (empty($age)) {
        $err_msg = '年齢を入力してください。';
    }
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>バリデーションの作成</title>
</head>

<body>
    <h1>POSTメソッド</h1>
    <?php if ($err_msg): ?>
        <ul>
            <li><?= $err_msg ?></li>
        </ul>
    <?php endif; ?>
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
