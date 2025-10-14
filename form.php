<?php
ini_set('display_errors' , 1);
ini_set('display_startup_errors' , 1);
error_reporting(E_ALL);
include 'db.php'; // الاتصال بقاعدة البيانات

error_reporting(E_ALL);
ini_set('display_errors', 1);

// تعريف المتغيرات فارغة كبداية
$firstName = '';
$lastName  = '';
$email     = '';

$errors = [
    'firstNameError' => '',
    'lastNameError'  => '',
    'EmailError'     => '',
];

if (isset($_POST['submit'])) {
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName  = mysqli_real_escape_string($conn, $_POST['lastName']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);

    // تحقق من الحقول
    if (empty($firstName)) {
        $errors['firstNameError'] = 'يرجى إدخال الاسم الأول';
    }
    if (empty($lastName)) {
        $errors['lastNameError'] = 'يرجى إدخال الاسم الأخير';
    }
    if (empty($email)) {
        $errors['EmailError'] = 'يرجى إدخال البريد الإلكتروني';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['EmailError'] = 'صيغة البريد الإلكتروني غير صحيحة';
    }

    // إذا ما في أخطاء → إدخال البيانات
    if (!array_filter($errors)) {
        $sql = "INSERT INTO users (firstName, lastName, email) VALUES ('$firstName', '$lastName', '$email')";

        if (mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success'>تم حفظ البيانات بنجاح!</div>";
            $firstName = $lastName = $email = ''; // تفريغ الحقول بعد الإرسال
        } else {
            echo "<div class='alert alert-danger'>خطأ في الحفظ: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
