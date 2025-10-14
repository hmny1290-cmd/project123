<?php
include 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// تعريف المتغيرات
$firstName = '';
$lastName  = '';
$email     = '';
$errors = [
    'firstNameError' => '',
    'lastNameError'  => '',
    'EmailError'     => ''
];
$users = [];

// عند إرسال التسجيل
if (isset($_POST['submit'])) {
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName  = mysqli_real_escape_string($conn, $_POST['lastName']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);

    if (empty($firstName)) $errors['firstNameError'] = 'يرجى إدخال الاسم الأول';
    if (empty($lastName))  $errors['lastNameError']  = 'يرجى إدخال الاسم الأخير';
    if (empty($email)) {
        $errors['EmailError'] = 'يرجى إدخال البريد الإلكتروني';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['EmailError'] = 'يرجى إدخال بريد إلكتروني صحيح';
    }

    if (!array_filter($errors)) {
        $sql = "INSERT INTO users (fistName, lastName, email) VALUES ('$firstName', '$lastName', '$email')";
        if (!mysqli_query($conn, $sql)) {
            if ($conn->errno == 1062) {
                $errors['EmailError'] = "هذا البريد الإلكتروني مسجل مسبقًا";
            } else {
                echo "خطأ: " . mysqli_error($conn);
            }
        } else {
            $firstName = $lastName = $email = '';
        }
    }
}

// جلب عشوائي للرابح
$sql = "SELECT * FROM users ORDER BY RAND() LIMIT 1";
$result = mysqli_query($conn, $sql);
if ($result) {
    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مسابقة إبراهيم _ تسجيل مشتركين</title>
    <link rel="stylesheet" href="bootstrap.rtl.min1.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .form-control {
            text-align: center;
            font-size: 16px;
            padding: 12px;
        }
        .btn {
            padding: 12px;
            font-size: 18px;
            margin-top: 10px;
        }
        /* Loader */
        #loader {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(255,255,255,0.95);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        #loader .spinner {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #007bff;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            animation: spin 1s linear infinite;
        }
        #percentage {
            margin-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <!-- Loader -->
    <div id="loader">
        <div class="spinner"></div>
        <div id="percentage">0%</div>
    </div>

    <div class="container">
        <h1 class="mb-4">مسابقة إبراهيم _ تسجيل مشتركين</h1>
        <img src="2.jpg" alt="صورة المسابقة" class="img-fluid mb-3">

        <!-- النموذج -->
        <form method="post" class="mb-3 text-start">
            <div class="mb-3">
                <label class="form-label">الاسم الأول</label>
                <input type="text" name="firstName" class="form-control" value="<?php echo $firstName ?>">
                <div class="text-danger"><?php echo $errors['firstNameError'] ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">الاسم الأخير</label>
                <input type="text" name="lastName" class="form-control" value="<?php echo $lastName ?>">
                <div class="text-danger"><?php echo $errors['lastNameError'] ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="<?php echo $email ?>">
                <div class="text-danger"><?php echo $errors['EmailError'] ?></div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">إرسال المعلومات</button>
        </form>

        <hr>

        <!-- زر اختيار الرابح -->
        <button type="button" id="winnerBtn" class="btn btn-primary w-100">اختيار الرابح</button>

        <!-- Modal -->
        <div class="modal fade" id="winnerModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">🎉 الرابح في المسابقة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body text-center">
                <?php if (!empty($users)): ?>
                  <h1 class="display-4 text-primary">
                    <?php echo htmlspecialchars($users[0]['fistName']) . ' ' . htmlspecialchars($users[0]['lastName']); ?>
                  </h1>
                <?php else: ?>
                  <p>لا يوجد مشتركين بعد</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
    </div>

    <script src="bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
    <script>
        document.getElementById('winnerBtn').addEventListener('click', function() {
            let loader = document.getElementById("loader");
            let percentage = document.getElementById("percentage");
            loader.style.display = "flex";

            let progress = 0;
            let interval = setInterval(() => {
                progress += 4; // 0→100% خلال 3 ثواني (75 خطوة × 40ms = ~3s)
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(interval);
                    loader.style.display = "none";

                    var modal = new bootstrap.Modal(document.getElementById('winnerModal'));
                    modal.show();
                    launchConfetti();
                }
                percentage.innerText = progress + "%";
            }, 40);
        });

        function launchConfetti() {
            const duration = 2000;
            const end = Date.now() + duration;
            (function frame() {
                confetti({ particleCount: 5, angle: 60, spread: 55, origin: { x: 0 } });
                confetti({ particleCount: 5, angle: 120, spread: 55, origin: { x: 1 } });
                if (Date.now() < end) requestAnimationFrame(frame);
            })();
        }
    </script>
</body>
</html>
