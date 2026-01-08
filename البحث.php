<?php
// إعدادات الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "assignment_db";

$conn = new mysqli($host, $user, $pass, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search_result = "";

// عند الضغط على زر البحث
if (isset($_POST['search'])) {
    $user_input = $_POST['username'];

    // --- الحل باستخدام Prepared Statements لحماية الموقع من SQL Injection ---
    
    // 1. تحضير الاستعلام مع علامة الاستفهام كـ Placeholder
    $stmt = $conn->prepare("SELECT username, email FROM users WHERE username = ?");
    
    // 2. ربط المدخلات (s تعني string)
    $stmt->bind_param("s", $user_input);
    
    // 3. التنفيذ
    $stmt->execute();
    
    // 4. الحصول على النتيجة
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $search_result .= "<b>المستخدم:</b> " . $row['username'] . " | <b>الإيميل:</b> " . $row['email'] . "<br>";
        }
    } else {
        $search_result = "لم يتم العثور على نتائج.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بحث المستخدمين - حماية SQL Injection</title>
</head>
<body>
    <h2>نموذج البحث عن مستخدم</h2>
    
    <form method="POST" action="">
        <input type="text" name="username" placeholder="أدخل اسم المستخدم..." required>
        <button type="submit" name="search">بحث</button>
    </form>

    <hr>

    <h3>نتائج البحث:</h3>
    <div>
        <?php echo $search_result; ?>
    </div>
</body>
</html>