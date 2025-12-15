<?php
// متغير لتخزين الـ hash
$hashedPassword = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // قراءة كلمة المرور من النموذج
    $password = $_POST["password"] ?? "";

    // عند الضغط على زر التجزئة
    if (isset($_POST["hash"])) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    }

    // عند الضغط على زر التحقق
    if (isset($_POST["verify"])) {
        $hashedPassword = $_POST["stored_hash"] ?? "";

        if (password_verify($password, $hashedPassword)) {
            $result = "match";
        } else {
            $result = "no match";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Password Hashing</title>
</head>
<body>

    <h2>PHP Password Hashing & Verification</h2>

    <form method="post">
        <label>Enter Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <!-- نحتفظ بالـ hash المخزن -->
        <input type="hidden" name="stored_hash" value="<?php echo htmlspecialchars($hashedPassword); ?>">

        <button type="submit" name="hash">Hash Password</button>
        <button type="submit" name="verify">Verify Password</button>
    </form>

    <hr>

    <?php if (!empty($hashedPassword)): ?>
        <p><strong>Hashed Password:</strong></p>
        <p><?php echo htmlspecialchars($hashedPassword); ?></p>
    <?php endif; ?>

    <?php if (!empty($result)): ?>
        <p><strong>Verification Result:</strong> <?php echo $result; ?></p>
    <?php endif; ?>

</body>
</html>
