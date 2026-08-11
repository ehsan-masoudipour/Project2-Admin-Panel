<?php
$Menu = ( object ) [
    'Dashboard' => 'داشبورد',
    'Users'     => 'کاربران',
    'Products'  => 'محصولات',
    'Orders'    => 'سفارشات',
    'Settings'  => 'تنظیمات'
];
$Admin = ( object ) [
    'name' => "مدیر سیستم",
    'avatar' => "ا",
    'greeting' => "خوش آمدید، ادمین!",
    'subtext' => "امروز چه کاری می‌خواهید انجام دهید؟"
];
$Stats = new stdClass();
$Stats->users = 1243;
$Stats->orders = 42;
$Stats->sales = 32400;
$Stats->rating = 4.8;

$User1 = (object) [
    'name' => 'سارا محمدی',
    'email' => 'sara@mail.com',
    'role' => 'ویرایشگر', 
    'status' => 'فعال'
];
$User2 = (object) [
    'name' => 'علی رضایی', 
    'email' => 'ali@mail.com', 
    'role' => 'مدیر', 
    'status' => 'فعال'
];
$User3 = (object) [
    'name' => 'مهدی حسینی', 
    'email' => 'mahdi@mail.com', 
    'role' => 'کاربر', 
    'status' => 'غیرفعال'
];
$User4 = (object) [
    'name' => 'نرگس کریمی', 
    'email' => 'narges@mail.com', 
    'role' => 'نویسنده', 
    'status' => 'فعال'
];

$activity1 = (object) [
    'text' => 'علی رضایی سفارش جدید ثبت کرد', 
    'time' => '۱۰ دقیقه پیش'
];
$activity2 = (object) [
    'text' => 'سارا محمدی مطلب جدید منتشر کرد', 
    'time' => '۴۵ دقیقه پیش'
];
$activity3 = (object) [
    'text' => 'مهدی حسینی وارد سیستم شد', 
    'time' => '۲ ساعت پیش'
];
$activity4 = (object) [
    'text' => 'نرگس کریمی محصول جدید اضافه کرد', 
    'time' => '۵ ساعت پیش'
];

$footer = new stdClass();
$footer->text = "پنل مدیریت — احسان مسعودی پور";
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>پنل مدیریت</title>
    <link rel="stylesheet" href="Admin copy.css">
</head>
<body>

    <!-- ===== سایدبار ===== -->
    <aside class="sidebar">
        <div class="logo">پنل <span>مدیریت</span></div>
        <nav class="menu">
            <a href="#" class="active"><?php echo $Menu-> Dashboard ?></a>
            <a href="#"><?php echo $Menu-> Users ?></a>
            <a href="#"><?php echo $Menu-> Products ?></a>
            <a href="#"><?php echo $Menu-> Orders ?></a>
            <a href="#"><?php echo $Menu-> Settings ?></a>
        </nav>
    </aside>

    <!-- ===== محتوای اصلی ===== -->
    <main class="main">

        <!-- ===== هدر ===== -->
        <header class="header">
            <div class="greeting">
                <h2><?php echo $Admin-> greeting ?></h2>
                <p><?php echo $Admin-> subtext ?></p>
            </div>
            <div class="profile">
                <div class="avatar"><?php echo $Admin-> avatar ?></div>
                <span class="name"><?php echo $Admin-> name ?></span>
            </div>
        </header>

        <!-- ===== آمار ===== -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="icon">👥</div>
                <div class="number"><?php echo $Stats-> users ?></div>
                <div class="label">کاربران کل</div>
            </div>
            <div class="stat-card">
                <div class="icon">🛒</div>
                <div class="number"><?php echo $Stats-> orders ?></div>
                <div class="label">سفارش جدید</div>
            </div>
            <div class="stat-card">
                <div class="icon">💰</div>
                <div class="number"><?php echo $Stats-> sales ?></div>
                <div class="label">فروش امروز</div>
            </div>
            <div class="stat-card">
                <div class="icon">⭐</div>
                <div class="number"><?php echo $Stats-> rating ?></div>
                <div class="label">میانگین امتیاز</div>
            </div>
        </section>

        <!-- ===== جدول کاربران ===== -->
        <h3 class="section-title">📋 کاربران اخیر</h3>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>نام</th>
                        <th>ایمیل</th>
                        <th>نقش</th>
                        <th>وضعیت</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $User1-> name ?></td>
                        <td><?php echo $User1-> email ?></td>
                        <td><?php echo $User1-> role ?></td>
                        <td><span class="badge"><?php echo $User1-> status ?></span></td>
                    </tr>
                    <tr>
                        <td><?php echo $User2-> name ?></td>
                        <td><?php echo $User2-> email ?></td>
                        <td><?php echo $User2-> role ?></td>
                        <td><span class="badge"><?php echo $User2-> status ?></span></td>
                    </tr>
                    <tr>
                        <td><?php echo $User3-> name ?></td>
                        <td><?php echo $User3-> email ?></td>
                        <td><?php echo $User3-> role ?></td>
                        <td><span class="badge" style="color: #626262; background-color: #ffb7b7"><?php echo $User3-> status ?></span></td>
                    </tr>
                    <tr>
                        <td><?php echo $User4-> name ?></td>
                        <td><?php echo $User4-> email ?></td>
                        <td><?php echo $User4-> role ?></td>
                        <td><span class="badge"><?php echo $User4-> status ?></span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ===== فعالیت‌های اخیر ===== -->
        <h3 class="section-title">🕒 فعالیت‌های اخیر</h3>
        <div class="activity-list">
            <div class="activity-item">
                <span><?php echo $activity1-> text ?></span>
                <span class="time"><?php echo $activity1-> time ?></span>
            </div>
            <div class="activity-item">
                <span><?php echo $activity2-> text ?></span>
                <span class="time"><?php echo $activity2-> time ?></span>
            </div>
            <div class="activity-item">
                <span><?php echo $activity3-> text ?></span>
                <span class="time"><?php echo $activity3-> time ?></span>
            </div>
            <div class="activity-item">
                <span><?php echo $activity4 -> text ?></span>
                <span class="time"><?php echo $activity4 -> time ?></span>
            </div>
        </div>

        <!-- ===== فوتر ===== -->
        <footer class="footer">
            <?php echo $footer-> text ?>
        </footer>
    </main>
</body>
</html>