<?php session_start();
    if(!isset($_SESSION['user_data'])){
        header("Location: ./log-in.php");
    }
    $_SESSION['current'] = "Transactions";

    include "./php/connection.php";

    $userId = $_SESSION['user_data']['user_id'];
    $sql = "SELECT * FROM categories WHERE user_id = $userId and parent_id IS NULL;";
    $res = $connection -> query($sql) or die($connection -> error);

    if(!isset($_SESSION['sortT'])){
        $_SESSION['sortT'] = "Date";
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="description" content="ExpenseMarshal is a free, open-source tool that helps you log expenses, organize categories, and view clear reports to take control of your finances.">
    <meta charset="UTF-8" content="text format">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExpenseMarshal - Transactions</title>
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
            <section id="Transactions">
                <h1>Transactions by <?php echo($_SESSION['sortT']); ?>: <div style="display: flex; gap:10px;"><form action="./php/transactionsManager.php" method="POST"><input name="changeSort" value="change" style="display:none;" type="text"><button type="submit" class="topButton">Change Sort</button></form><a href="#addTransaction" style="text-decoration: none;"><button class="topButton">Add a Transaction</button></a></div></h1>
                <div>
                    <?php
                        $currentUserId = $_SESSION['user_data']['user_id'];
                        $sql3 = "";
                        if($_SESSION['sortT'] == "Date"){
                            $sql3 = "SELECT transactions.transaction_id,transactions.user_id,transactions.small_description,transactions.total,transactions.transaction_date,transaction_categories.transaction_id,transaction_categories.category_id, categories.name, categories.parent_id, categories_parent.name as parent_name FROM transactions INNER JOIN transaction_categories ON transactions.transaction_id = transaction_categories.transaction_id INNER JOIN categories ON transaction_categories.category_id = categories.category_id INNER JOIN categories AS categories_parent ON categories.parent_id = categories_parent.category_id WHERE transactions.user_id = $currentUserId ORDER BY transactions.transaction_date DESC, transaction_categories.transaction_id DESC;";
                        }
                        else{
                            $sql3 = "SELECT transactions.transaction_id,transactions.user_id,transactions.small_description,transactions.total,transactions.transaction_date,transaction_categories.transaction_id,transaction_categories.category_id, categories.name, categories.parent_id, categories_parent.name as parent_name FROM transactions INNER JOIN transaction_categories ON transactions.transaction_id = transaction_categories.transaction_id INNER JOIN categories ON transaction_categories.category_id = categories.category_id INNER JOIN categories AS categories_parent ON categories.parent_id = categories_parent.category_id WHERE transactions.user_id = $currentUserId ORDER BY transactions.created DESC;";
                        }
                        $res3 = $connection -> query($sql3) or die($connection -> error);
                        if(mysqli_num_rows($res3) > 0){
                            while($row3 = $res3 -> fetch_assoc()){
                                $CategoryN = $row3['name'];
                                $Description = $row3['small_description'];
                                $total = $row3['total'];
                                $date = $row3['transaction_date'];
                                $transactionId = $row3['transaction_id'];
                                $CategoryParent = $row3['parent_name'];
                                if($CategoryParent != ""){
                                    $CategoryN = "$CategoryParent($CategoryN)";
                                }
                                echo <<<HTML
                                    <div class="transaction">
                                        <p class="costT">$$total</p>
                                        <p class="smallDescription"><b>$CategoryN:</b><i style="color:#b2c7f8;"> $Description</i></p>
                                        <div class="dateT">
                                            <p>$date</p>
                                            <form action="./php/transactionsManager.php" method="POST">
                                                <input value="$transactionId" name="transactionToDelete" style="display:none;" type="text">
                                                <button><svg viewBox = "0 0 100 100" id="svg8978"><defs id="defs8980" /><g id="layer1"><path d="M 6.3895625,6.4195626 C 93.580437,93.610437 93.580437,93.610437 93.580437,93.610437" style="fill:none;fill-rule:evenodd;stroke-width:18.05195999;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4;stroke-dasharray:none;stroke-opacity:1" id="path8986" /><path d="M 6.3894001,93.6106 C 93.830213,6.4194003 93.830213,6.4194003 93.830213,6.4194003" style="fill:none;fill-rule:evenodd;stroke-width:17.80202103;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4;stroke-dasharray:none;stroke-opacity:1" id="path8988" /></g></svg></button>
                                            </form>
                                        </div>
                                    </div>
                                HTML;
                            }
                        }
                        else{
                            echo("<h3><i>You currently don't have any transactions</i></h3>");
                        }
                    ?>
                </div>
            </section>
            <section id="addTransaction" style="scroll-margin-top: 68.5px;">
                <h1>Add a Transaction</h1>
                <div>
                    <form action="./php/transactionsManager.php" method="POST">
                            <?php
                                if(mysqli_num_rows($res) > 0){
                                    $datalistBuilder2 = '<datalist id="CATLIST">';
                                    while($row = $res -> fetch_assoc()){
                                        $categoryName = $row['name'];
                                        $categoryId = $row['category_id'];
                                        $sql2 = "SELECT * FROM categories WHERE user_id = $userId and parent_id = $categoryId;";
                                        $res2 = $connection -> query($sql2) or die($connection -> error);

                                        $datalistBuilder2 = $datalistBuilder2 . '<option id="' .$row['category_id'] . '" value="' . $row['name'] . '"></option>';

                                        if(mysqli_num_rows($res2) > 0){
                                            $datalistBuilder = '<datalist id="DT' . $categoryId . '">';
                                            while($row2 = $res2 -> fetch_assoc()){
                                                $datalistBuilder = $datalistBuilder . '<option id="' . $row2['category_id'] . '" value="' . $row2['name'] . '"></option>';
                                            }
                                            $datalistBuilder = $datalistBuilder . '</datalist>';
                                            echo($datalistBuilder);
                                        }
                                    }
                                    $datalistBuilder2 = $datalistBuilder2 . '</datalist>';
                                    echo($datalistBuilder2);
                                }
                            ?>
                        <fieldset>
                            <label for="amountInput">Amount:</label>
                            <input name="amountT" id="amountInput" type="number" max=1000000000 min=0 step="0.01" required>
                        </fieldset>
                        <fieldset>
                            <label for="dateInput">Time and Date:</label>
                            <input id="dateInput" name="dateT" type="date" required>
                        </fieldset>
                        <fieldset>
                            <label for="descriptionInput">Small Description:</label>
                            <input name="descriptionT" id="descriptionInput" type="text" maxlength=490 required>
                        </fieldset>
                        <fieldset>
                            <label for="categoryInput">Category:</label>
                            <input name="categoryTNew" oninput="updateList()" list="CATLIST" id="categoryInput" type="text" required>
                            <input name="categoryT" id="categoryInputSend" style="display:none;" type="text">
                        </fieldset>
                        <fieldset>
                            <label for="subCategoryInput">SubCategory:</label>
                            <input name="subCategoryTNew" oninput="updateSubCategoryId()" id="subCategoryInput" type="text" required>
                            <input name="subCategoryT" id="subCategoryInputSend" style="display:none;" type="text">
                        </fieldset>
                        <button type="submit">Add Transaction</button>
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