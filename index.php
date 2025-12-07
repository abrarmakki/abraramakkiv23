<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIPARK</title>
    <link rel="icon" type="image/png" href="assets/image/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/style_index.css">

</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo"><a href="#"><img src="assets/image/favicon_trnB.png" alt="UNIPARK LOGO"></a></div>
            <ul class="links">
                <li><a href="#">الرئيسية</a></li>
                <li><a href="#">الحجوزات</a></li>
                <li><a href="#">من نحن</a></li>
                <li><a href="#">تواصل معنا</a></li>
            </ul>
            <a href="registration.php" class="login_btn">تسجيل الدخول / انشاء حساب</a>
            <div class="toggle_btn">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>


        <div class="dropdown_menu">
             <li><a href="#">الرئيسية</a></li>
                <li><a href="#">الحجوزات</a></li>
                <li><a href="#">من نحن</a></li>
                <li><a href="#">تواصل معنا</a></li>
                <li><a href="registration.php" class="login_btn">تسجيل الدخول / انشاء حساب</a></li>
        </div>
    </header>


<script>
    const togglebtn=document.querySelector('.toggle_btn')
    const togglebtnicon=document.querySelector('.toggle_btn i')
    const dropdownmenu=document.querySelector('.dropdown_menu')

    togglebtn.onclick =function(){
        dropdownmenu.classList.toggle('open')
        const isopen =dropdownmenu.classList.contains('open')
        togglebtnicon.classList =isopen
        ?'fa-solid fa-xmark'
        :'fa-solid fa-bars'
        
    }

</script>

</body>
</html>