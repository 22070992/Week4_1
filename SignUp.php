<?php
include("db_connectiion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        // Với DB của bạn hiện tại đang dùng MD5
        $hash = md5($password);

        $stmt = mysqli_prepare($link, "INSERT INTO users (username, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $username, $hash);

        if (mysqli_stmt_execute($stmt)) {
            echo "Thêm user thành công!";
        } else {
            echo "Lỗi: " . mysqli_error($link);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Vui lòng nhập đầy đủ username và password!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm User</title>
</head>
<body>
  <h2>Thêm User</h2>
  <form method="post" action="">
    <label for="username">Username:</label>
    <input id="username" type="text" name="username" required><br><br>
    
    <label for="password">Password:</label>
    <input id="password" type="password" name="password" required><br><br>
    
    <input type="submit" value="Thêm">
  </form>
</body>
</html>
