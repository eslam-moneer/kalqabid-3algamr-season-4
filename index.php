<?php
include './inc/conn.php';
include './inc/form.php';

// Fetch all users
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_free_result($result);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kalqabid 3la algamr</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css"
        integrity="sha384-Xbg45MqvDIk1e563NLpGEulpX6AvL404DP+/iCgW9eFa2BqztiwTexswJo2jLMue" crossorigin="anonymous">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container mt-5">


        <h2 class="mb-3">تسجيل دخول</h2>
        <form>
            <div class="form-floating mb-3">
                <input type="text" name="firstname" class="form-control" id="floatingInput"
                    placeholder="name@example.com">
                <label for="floatingInput">البريد الإلكتروني</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" name="lastname" class="form-control" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">الكنيه</label>
            </div>
            <button type="submit" class="btn btn-primary">دخول</button>
        </form>

        <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
            <div class="col-md-6 p-lg-5 mx-auto my-5">
                <h1 class="display-4 fw-normal">كالقابض ج 4</h1>
                <p class="lead fw-normal">نأمل في الدفعه القادمه خيرا </p>
                <p class="lead fw-normal">باقي علي التسجيل</p>
                <p id="countdown"></p>


                <a class="btn btn-outline-secondary" href="#">لاتنسونا من دعائكم</a>
            </div>
        </div>


        <div class="list-group mb-4">
            <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
                ما الذي ستتعلمه
            </a>
            <a href="#" class="list-group-item list-group-item-action">جزء ديني الواجب الشرعي</a>
            <a href="#" class="list-group-item list-group-item-action">تعلم اساسيات الويب و الاندرويد</a>
            <a href="#" class="list-group-item list-group-item-action">ستكون علاقات ممتازه</a>
            <a href="#" class="list-group-item list-group-item-action disabled" tabindex="-1" aria-disabled="true">
                صلي عالحبيب
            </a>
        </div>


        <h2>تسجيل الدخول</h2>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="index.php" method="post" class="mb-4">
            <input type="text" name="firstname" class="form-control mb-2" placeholder="اسم البطل"
                value="<?php echo htmlspecialchars($firstname); ?>">
            <input type="text" name="lastname" class="form-control mb-2" placeholder="اسم الجد"
                value="<?php echo htmlspecialchars($lastname); ?>">
            <input type="email" name="email" class="form-control mb-2" placeholder="وينه البريد الالكتروني"
                value="<?php echo htmlspecialchars($email); ?>">
            <input type="submit" name="submit" class="btn btn-success" value="Submit">
        </form>

        <h2>Users List</h2>
        <button id="pickWinnerBtn">اختيار الرابح</button>
        <div id="winnerCard" style="margin-top:20px;"></div>
        <?php foreach ($users as $user): ?>


            <div class="border p-3 mb-2 rounded">

                <h5><?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']); ?></h5>
                <p class="mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        <?php endforeach; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <script src="./js/script.js"></script>
</body>

</html>