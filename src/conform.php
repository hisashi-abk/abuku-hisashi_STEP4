<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>入力内容確認</title>
</head>
<body>
  <h1>入力内容確認</h1>
  
  <?php
  // POSTデータの取得と検証
  $name = isset($_POST['name']) ? $_POST['name'] : '';
  $age = isset($_POST['age']) ? $_POST['age'] : '';
  $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
  $email = isset($_POST['email']) ? $_POST['email'] : '';
  $address = isset($_POST['address']) ? $_POST['address'] : '';
  $question = isset($_POST['question']) ? $_POST['question'] : '';
  $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
  
  $errors = array();
  
  // 名前の検証
  if (empty($name)) {
    $errors[] = '名前を入力してください。';
  } elseif (!preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z]+$/u', $name)) {
    $errors[] = '名前はひらがな、カタカナ、漢字、英字のみ使用できます。';
  }
  
  // 年齢の検証
  if (empty($age)) {
    $errors[] = '年齢を入力してください。';
  } elseif (!is_numeric($age) || $age < 0 || $age > 150) {
    $errors[] = '年齢は0から150の間で入力してください。';
  }
  
  // 電話番号の検証
  if (empty($phone)) {
    $errors[] = '電話番号を入力してください。';
  } elseif (!preg_match('/^[0-9\-]+$/', $phone)) {
    $errors[] = '電話番号は半角数字とハイフンのみ使用できます。';
  }
  
  // メールアドレスの検証
  if (empty($email)) {
    $errors[] = 'メールアドレスを入力してください。';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'メールアドレスの形式が正しくありません。';
  }
  
  // 住所の検証
  if (empty($address)) {
    $errors[] = '住所を入力してください。';
  } elseif (!preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z0-9\s]+$/u', $address)) {
    $errors[] = '住所はひらがな、カタカナ、漢字、英字のみ使用できます。';
  }
  
  // エラーがある場合
  if (!empty($errors)) {
    echo '<div style="color: red;">';
    echo '<h2>エラーが発生しました:</h2>';
    echo '<ul>';
    foreach ($errors as $error) {
      echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    echo '</ul>';
    echo '<p><a href="form.php">フォームに戻る</a></p>';
    echo '</div>';
  } else {
    // エラーがない場合、入力内容を表示
    echo '<p>名前: ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p>年齢: ' . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p>電話番号: ' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p>メールアドレス: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p>住所: ' . htmlspecialchars($address, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p>質問: ' . htmlspecialchars($question, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p>性別: ' . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . '</p>';
  }
  ?>
</body>
</html>