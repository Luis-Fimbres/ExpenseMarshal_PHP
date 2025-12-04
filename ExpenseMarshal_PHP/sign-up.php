<?php session_start();?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="description" content="ExpenseMarshal is a free, open-source tool that helps you log expenses, organize categories, and view clear reports to take control of your finances.">
    <meta charset="UTF-8" content="text format">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExpenseMarshal: Sign-up</title>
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
                <a href="log-in.php" class="log-in_sign-up">Log in</a>
            </div>
        </header>
    </section>
    <div id="top_space">Howdy!: this is hidden text</div>
    <!-------------------------------------------SIGN-UP--------------------------------------------->
    <section id="sign-up">
        <div>
            <div id="sign-up_picture">
                <img src="./img/home/hero/hero_background_dark.png">
            </div>
            <div id="sign-up_form_div">
                <div>
                    <img src="./img/logo_and_header/ExpenseMarshal Logo (Dark Blue).png" alt="Company Logo">
                </div>
                <?php if (isset($_SESSION['error_s'])){?>
                <div id="error">
                    <p><?php echo ($_SESSION['error_s']);?></p>
                </div>
                <?php
                        unset($_SESSION['error_s']);
                    }?>
                <div>
                    <form id="sign-up_form" action="./php/auth.php" method="POST">
                        <fieldset>
                            <label for="sign-up_name">Full Name (Name & Last-name):</label>
                            <input name="txtName" type="text" id="sign-up_name" maxlength=72 required>
                        </fieldset>
                        <fieldset>
                            <label for="sign-up_username">Username:</label>
                            <input name="txtUserName" type="text" id="sign-up_username" maxlength=32 required>
                        </fieldset>
                        <fieldset>
                            <label for="sign-up_email">Email:</label>
                            <input name="txtEmailS" type="email" id="sign-up_email" maxlength=80 required>
                        </fieldset>
                        <fieldset>
                            <label for="sign-up_password">Password:</label>
                            <input name="txtPasswordS" type="password" id="sign-up_password" maxlength=80 required>
                        </fieldset>
                        <fieldset>
                            <label for="sign-up_password_verify">Verify Password:</label>
                            <input name="txtPasswordS2" type="password" id="sign-up_password_verify" maxlength=80 required>
                        </fieldset>
                        <div><p><i>By creating an account, you confirm that you have read, understood, and agree to be bound by our&nbsp;<a href="">Terms of Service</a>&nbsp;and&nbsp;<a href="">Privacy Policy</a>.</i></p></div>
                        <fieldset>
                            <button aria-label="Sign-Up">Sign-Up</button>
                        </fieldset>
                    </form>
                </div>
                <div id="d_account">
                    <p><i>Already have an account?&nbsp;<a href="log-in.php">Log in</a></i></p>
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