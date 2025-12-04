<?php session_start();
    if(!isset($_SESSION['user_data'])){
        header("Location: ./log-in.php");
    }
    $_SESSION['current'] = "Dashboard";

    if(!isset($_SESSION['currentHomeView'])){
        $_SESSION['currentHomeView'] = "month";
    }

    include "./php/connection.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="description" content="ExpenseMarshal is a free, open-source tool that helps you log expenses, organize categories, and view clear reports to take control of your finances.">
    <meta charset="UTF-8" content="text format">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExpenseMarshal - Dashboard</title>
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
            <!-------------------------------------------QUICK SUMMARY--------------------------------------------->
            <section id="balance_summary">
                <div id="dashboard_top"><h1>Dashboard</h1></div>
                <div id="view_buttons">
                    <form action="./php/homeManager.php" method="POST"><input name="month" style="display:none;" type="text"><button <?php if($_SESSION['currentHomeView'] == "month"){echo('class="active"');}?>>Monthly View</button></form>
                    <form action="./php/homeManager.php" method="POST"><input name="year" style="display:none;" type="text"><button <?php if($_SESSION['currentHomeView'] == "year"){echo('class="active"');}?>>Yearly View</button></form>
                    <form action="./php/homeManager.php" method="POST"><input name="all" style="display:none;" type="text"><button <?php if($_SESSION['currentHomeView'] == "all"){echo('class="active"');}?>>Everything</button></form>
                </div>
                <div id="title1">
                    <h1>Quick Summary (<?php if($_SESSION['currentHomeView'] == "month"){echo("This Month");}elseif($_SESSION['currentHomeView'] == "year"){echo("This Year");}else{echo("Everything");}?>):</h1>
                </div>
                <div id="widgets">
                    <?php
                        $currentUserId = $_SESSION['user_data']['user_id'];
                        $sql = "";
                        $sql2 = "";
                        if($_SESSION['currentHomeView'] == "month"){
                            $sql = "SELECT transactions.transaction_id,transactions.user_id,transactions.small_description,transactions.total,transactions.transaction_date,transaction_categories.transaction_id,transaction_categories.category_id, categories.name, categories.parent_id, categories_parent.name as parent_name FROM transactions INNER JOIN transaction_categories ON transactions.transaction_id = transaction_categories.transaction_id INNER JOIN categories ON transaction_categories.category_id = categories.category_id INNER JOIN categories AS categories_parent ON categories.parent_id = categories_parent.category_id WHERE transactions.user_id = " . $currentUserId . " AND YEAR(transaction_date) = YEAR(CURRENT_DATE) AND MONTH(transaction_date) = MONTH(CURRENT_DATE) ORDER BY transactions.transaction_date DESC, transaction_categories.transaction_id DESC;";
                        }
                        elseif($_SESSION['currentHomeView'] == "year"){
                            $sql = "SELECT transactions.transaction_id,transactions.user_id,transactions.small_description,transactions.total,transactions.transaction_date,transaction_categories.transaction_id,transaction_categories.category_id, categories.name, categories.parent_id, categories_parent.name as parent_name FROM transactions INNER JOIN transaction_categories ON transactions.transaction_id = transaction_categories.transaction_id INNER JOIN categories ON transaction_categories.category_id = categories.category_id INNER JOIN categories AS categories_parent ON categories.parent_id = categories_parent.category_id WHERE transactions.user_id = " . $currentUserId . " AND YEAR(transaction_date) = YEAR(CURRENT_DATE) ORDER BY transactions.transaction_date DESC, transaction_categories.transaction_id DESC;";
                        }
                        else{
                            $sql = "SELECT transactions.transaction_id,transactions.user_id,transactions.small_description,transactions.total,transactions.transaction_date,transaction_categories.transaction_id,transaction_categories.category_id, categories.name, categories.parent_id, categories_parent.name as parent_name FROM transactions INNER JOIN transaction_categories ON transactions.transaction_id = transaction_categories.transaction_id INNER JOIN categories ON transaction_categories.category_id = categories.category_id INNER JOIN categories AS categories_parent ON categories.parent_id = categories_parent.category_id WHERE transactions.user_id = " . $currentUserId . " ORDER BY transactions.transaction_date DESC, transaction_categories.transaction_id DESC;";
                        }
                        $res = $connection -> query($sql) or die($connection -> error);
                        if(mysqli_num_rows($res) > 0){
                            $transactions;

                            $totalMoney = 0;
                            while($row = $res -> fetch_assoc()){
                                $transactions[] = $row;
                                $totalMoney = $totalMoney + $row['total'];
                            }

                            $numberOfTransactions = count($transactions);

                            echo <<<HTML
                            <div>
                                <h2>Transactions</h2>
                                <p>$numberOfTransactions</p>
                            </div>
                            <!--<div>
                                <h2>Total Categories</h2>
                                <p>4</p>
                            </div>-->
                            <div>
                                <h2>Expenses</h2>
                                <p>-$$totalMoney</p>
                            </div>
                            HTML;
                        }
                        else{
                            echo <<<HTML
                            <div>
                                <h2>Transactions</h2>
                                <p>0</p>
                            </div>
                            <div>
                                <h2>Expenses</h2>
                                <p>-$0.00</p>
                            </div>
                            HTML;
                        }
                    ?>
                    <!--
                    <div>
                        <h2>Transactions</h2>
                        <p>30</p>
                    </div>
                        <h2>Total Categories</h2>
                        <p>4</p>
                    </div>
                    <div>
                        <h2>Expenses</h2>
                        <p>-$3,257.35</p>
                    </div>
                    -->
                </div>
            </section>
            <!-------------------------------------------QUICK SUMMARY--------------------------------------------->
            <section id="categorySummary">
                <h1>Expenses by Categories (<?php if($_SESSION['currentHomeView'] == "month"){echo("This Month");}elseif($_SESSION['currentHomeView'] == "year"){echo("This Year");}else{echo("Everything");}?>):</h1>
                <div>
                    <?php
                    if(isset($transactions)){
                        $categoriesFromTransactinos = [];
                        $categoryList = [];
                        foreach($transactions as $transaction){
                            $categoryId = $transaction['parent_id'];
                            $categoryList[$transaction['parent_id']] = $transaction['parent_name'];
                            $checker = false;
                            if(count($categoriesFromTransactinos) > 0){
                                foreach($categoriesFromTransactinos as $category){
                                    if($category == $categoryId){
                                        $checker = true;
                                    }
                                }
                                if($checker == false){
                                    $categoriesFromTransactinos[] = $categoryId;
                                }
                            }
                            else{
                                $categoriesFromTransactinos[] = $categoryId;
                            }
                        }

                        foreach($categoriesFromTransactinos as $categoryFinal){
                            $totalCash = 0;
                            $catagorySubcatagories = [];
                            $categoryOutput = $categoryList[$categoryFinal];
                            foreach($transactions as $transaction){
                                if($transaction['parent_id'] == $categoryFinal){
                                    $totalCash = $totalCash + $transaction['total'];
                                    $catagorySubcatagories[] = $transaction;
                                }
                            }
                            echo <<<HTML
                                <div class="categoryS">
                                    <div class="CategoryTitle">
                                        <div>
                                            <h3>$categoryOutput</h3>
                                            <p>$$totalCash</p>
                                        </div>
                                        <button onclick="showSubcategories2(this)" class="expand"><svg height="100" viewBox="0 0 24 24"><path d="M24 22h-24l12-20z"/></svg></button>
                                    </div>
                                    <div class="Subcategories">
                            HTML;

                            if(count($catagorySubcatagories) > 0){
                                $subCategoryList = [];

                                foreach($catagorySubcatagories as $subCategoryItem){
                                    if(count($subCategoryList) > 0){
                                        $checker = false;
                                        foreach($subCategoryList as $item){
                                            if($item != $subCategoryItem['name']){
                                                $checker = true;
                                            }
                                        }
                                        if($checker == true){
                                            $subCategoryList[] = $subCategoryItem['name'];
                                        }
                                    }
                                    else{
                                        $subCategoryList[] = $subCategoryItem['name'];
                                    }
                                }
                                
                                $subCategoryListCash = [];
                                for($j = 0; $j < count($subCategoryList); $j++){
                                    $localCash = 0;
                                    foreach($catagorySubcatagories as $subCategoryItem){
                                        if($subCategoryItem['name'] == $subCategoryList[$j]){
                                            $localCash = $localCash + $subCategoryItem['total'];
                                        }
                                    }
                                    $subCategoryListCash[] = $localCash;
                                    $localCash = 0;
                                }

                                if(count($subCategoryList) == count($subCategoryListCash)){
                                    for($i = 0; $i < count($subCategoryList); $i++){
                                        $subCategoryName = $subCategoryList[$i];
                                        $subCategoryCash = $subCategoryListCash[$i];
                                        echo <<<HTML
                                            <div>
                                                <p>-$subCategoryName</p>
                                                <p>$$subCategoryCash</p>
                                            </div>
                                        HTML;
                                    }
                                }
                                else{
                                    echo("ERROR IN SUBCATEGORY LIST GENERATION");
                                }
                            }

                            echo <<<HTML
                                    </div>
                                </div>
                            HTML;
                        }
                    }
                    else{
                        echo('<h3><i>There are no categories to show</i></h3>');
                    }
                    ?>
                    
                </div>
            </section>
            <!-------------------------------------------RECENT TRANSACTIONS--------------------------------------------->
            <section id="recent_transactions">
                <div id="title3">
                    <h1>Recent Transactions (<?php if($_SESSION['currentHomeView'] == "month"){echo("This Month");}elseif($_SESSION['currentHomeView'] == "year"){echo("This Year");}else{echo("Everything");}?>):</h1>
                </div>
                <div id="r_transactions">
                    <?php
                        if(isset($transactions)){
                            foreach($transactions as $transaction){
                                $transactionCost = $transaction['total'];
                                $transactionDescription = $transaction['small_description'];
                                $transactionCategory = $transaction['name'];
                                $transactionDate = $transaction['transaction_date'];
                                $CategoryParent = $transaction['parent_name'];
                                if($CategoryParent != ""){
                                    $transactionCategory = "$CategoryParent($transactionCategory)";
                                }
                                echo <<<HTML
                                    <div class="transaction">
                                        <p class="costT">$$transactionCost</p>
                                        <p class="smallDescription"><b>$transactionCategory:</b><i style="color:#b2c7f8;"> $transactionDescription</i></p>
                                        <div class="dateT">
                                            <p>$transactionDate</p>
                                        </div>
                                    </div>
                                HTML;
                            }
                        }
                        else{
                            echo('<h3><i>There are no transactions to show</i></h3>');
                        }
                    ?>
                    <!--<div class="transaction">
                        <p class="costT">$500.00</p>
                        <p class="smallDescription">Plane:<i> Airplane Tickets 2</i></p>
                        <div class="dateT">
                            <p>2025-12-01</p>
                        </div>
                    </div>-->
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