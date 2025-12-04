<?php session_start();?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="description" content="ExpenseMarshal is a free, open-source tool that helps you log expenses, organize categories, and view clear reports to take control of your finances.">
    <meta charset="UTF-8" content="text format">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExpenseMarshal: Log in</title>
    <link rel="icon" href="./img/logo_and_header/ExpenseMarshal_Logo_White_32x32.png" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/size_style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap">
</head>

<body id="log-in_body">
    <main>
    <!-------------------------------------------HEADER--------------------------------------------->
    <section id="header">
        <header>
            <div id="header_left">
                <div>
                    <a href="index.php"><button aria-label="Back to welcome"><svg viewBox="0 0 40 31">
                                <path
                                    d="M17.7339 0.826064C17.1981 0.297135 16.4715 0 15.7139 0C14.9563 0 14.2297 0.297135 13.6939 0.826064L0.836544 13.5223C0.300903 14.0514 0 14.7689 0 15.517C0 16.2652 0.300903 16.9827 0.836544 17.5118L13.6939 30.208C14.2328 30.7219 14.9545 31.0063 15.7036 30.9999C16.4528 30.9935 17.1694 30.6967 17.6991 30.1736C18.2289 29.6505 18.5294 28.9429 18.5359 28.2031C18.5424 27.4634 18.2544 26.7507 17.7339 26.2186L9.99954 18.3384H37.1428C37.9006 18.3384 38.6273 18.0412 39.1631 17.5121C39.699 16.9829 40 16.2653 40 15.517C40 14.7688 39.699 14.0511 39.1631 13.522C38.6273 12.9929 37.9006 12.6956 37.1428 12.6956H9.99954L17.7339 4.81551C18.2696 4.28642 18.5705 3.56892 18.5705 2.82079C18.5705 2.07265 18.2696 1.35515 17.7339 0.826064Z" />
                            </svg></button></a>
                    <a href="index.php">
                        <p>Back Home</p>
                    </a>
                </div>
            </div>
            <div id="header_right">
                <a href="sign-up.php" class="log-in_sign-up">Sign-Up</a>
            </div>
        </header>
    </section>
    <div id="top_space">Howdy!: this is hidden text</div>
    <!-------------------------------------------LOG-IN--------------------------------------------->
    <section id="log-in">
        <div>
            <div id="log-in_picture">
                <img src="./img/home/hero/hero_background_dark.png">
            </div>
            <div id="log-in_form_div">
                <div>
                    <img src="./img/logo_and_header/ExpenseMarshal Logo (Dark Blue).png" alt="Company Logo">
                </div>
                <?php if (isset($_SESSION['error'])){?>
                <div id="error">
                    <p><?php echo ($_SESSION['error']);?></p>
                </div>
                <?php
                        unset($_SESSION['error']);
                    }?>
                <?php if (isset($_SESSION['created'])){?>
                <div id="error" style="background: blue;">
                    <p><?php echo ($_SESSION['created']);?></p>
                </div>
                <?php
                        unset($_SESSION['created']);
                    }?>
                <div>
                    <form id="log-in_form" action="./php/auth.php" method="POST">
                        <fieldset>
                            <label for="log-in_username_email">Email:</label>
                            <input name="txtEmail" type="email" id="log-in_username_email" maxlength=80 required>
                        </fieldset>
                        <fieldset>
                            <label for="log-in_password">Password:</label>
                            <input name="txtPassword" type="password" id="log-in_password" maxlength=80 required>
                        </fieldset>
                        <fieldset>
                            <button type="submit" aria-label="Log-In">Log in</button>
                        </fieldset>
                    </form>
                </div>
                <div id="d_account">
                    <p><i>Don't have an account?&nbsp;<a href="sign-up.php">Sign-up</a></i></p>
                </div>
            </div>
        </div>
    </section>
    <!-------------------------------------------BOTTOM--------------------------------------------->
    <section class="bottom">
        <div><p><i>ExpenseMarshal 2025<br>Wison Incorporated</i></p></div>
    </section>
    </main>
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