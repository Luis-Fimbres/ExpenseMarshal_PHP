<?php session_start();
    if(!isset($_SESSION['user_data'])){
        header("Location: ./log-in.php");
    }
     $_SESSION['current'] = "Settings";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="description" content="ExpenseMarshal is a free, open-source tool that helps you log expenses, organize categories, and view clear reports to take control of your finances.">
    <meta charset="UTF-8" content="text format">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExpenseMarshal - Settings</title>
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
            <section id="settings">
                <h1>Account Settings</h1>
                <div>
                    <form action="./php/settingsManager.php" method="POST">
                        <fieldset>
                            <label for="accountOwner">Account Owner</label>
                            <input name="updateOwnerName" type="text" id="accountOwner" value="<?php echo($_SESSION['user_data']['name']); ?>" maxlength=72 readonly required>
                        </fieldset>
                        <fieldset>
                            <label for="accountUserName">Account Username</label>
                            <input name="updateUserName" type="text" id="accountUserName" value="<?php echo($_SESSION['user_data']['user_name']); ?>" maxlength=32 readonly required>
                        </fieldset>
                        <div>
                            <button onclick="editAccount(this)" id="btnEdit" type="button">Edit</button>
                            <button id="btnSave" type="button" class="disableButtonAS">Save</button>
                        </div>
                    </form>
                </div>
            </section>
            <section id="accountInfo">
                <h1>Account Information</h1>
                <div>
                    <h3><b>Account Owner: </b><i><?php echo($_SESSION['user_data']['name']) ?></i></h3>
                    <h3><b>Account Username: </b><i><?php echo($_SESSION['user_data']['user_name']) ?></i></h3>
                    <h3><b>Account Email: </b><i><?php echo($_SESSION['user_data']['email']) ?></i></h3>
                    <h3><b>Account Creation: </b><i><?php echo($_SESSION['user_data']['created']) ?></i></h3>
                </div>
            </section>
            <section id="accountDel">
                <h1>Account Deletion</h1>
                <div>
                    <form action="./php/settingsManager.php" method="POST">
                        <fieldset>
                            <label>CAUTION: Account deletion cannot be undone!</label>
                            <input name="DELETE" style="display:none;" type="text" value="DELETE">
                        </fieldset>
                        <div>
                            <button type="submit">DELETE ACCOUNT</button>
                        </div>
                    </form>
                </div>
            </section>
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