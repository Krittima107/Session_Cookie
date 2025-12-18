<?php
if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    setcookie("user", $username, time() + 3600, "/");
    // อัปเดตตัวแปรเพื่อให้แสดงผลได้ทันทีในหน้านี้
    $welcome_message = "ยินดีต้อนรับกลับ คุณ " . $username;
} elseif (isset($_COOKIE["user"])) {
    $welcome_message = "ยินดีต้อนรับกลับ คุณ " . $_COOKIE["user"];
} else {
    $welcome_message = "สวัสดี ผู้เยี่ยมชมใหม่";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>การใช้ Cookie</title>
</head>

<body>
    <h1><?php echo $welcome_message; ?></h1>

    <form method="post" action="">
        <label for="username">ชื่อผู้ใช้: </label>
        <input type="text" name="username" required>
        <button type="submit" name="submit">submit</button>
    </form>
</body>

</html>