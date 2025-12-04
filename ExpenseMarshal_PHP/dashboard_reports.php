<?php session_start();
    if(!isset($_SESSION['user_data'])){
        header("Location: ./log-in.php");
    }
     $_SESSION['current'] = "Reports";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="description" content="ExpenseMarshal is a free, open-source tool that helps you log expenses, organize categories, and view clear reports to take control of your finances.">
    <meta charset="UTF-8" content="text format">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExpenseMarshal - Reports</title>
    <link rel="icon" href="./img/logo_and_header/ExpenseMarshal_Logo_White_32x32.png" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/size_style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap">
</head>

<body>
    <main>
    <?php include "./layouts/header.php"?>
    <!-------------------------------------------MAIN and SIDEBAR--------------------------------------------->
    <div id="d_main">
        <?php include "./layouts/sidebar.php"?>
        <div id="dashboard_content">
            <!-------------------------------------------CONTENT--------------------------------------------->
            
            <!-------------------------------------------BOTTOM--------------------------------------------->
            <section class="bottom">
                <div><p><i>ExpenseMarshal 2025<br>Wison Incorporated</i></p></div>
            </section>
        </div>
    </div>
    </main>
    <script src="./js/script.js"></script>
    <div id="size_error">
        <h2>:(</h2>
        <p>Sorry, your resolution is not supported</p>
        <p>If you have this page windowed, making the window bigger might solve your problem</p>
        <p>If you are on a mobile device, maybe landscape orientation might help</p>
        <p>If nothing works, sorry once again…</p>
        <p>- ExpenseMarshal</p>
    </div>
</body>

</html>