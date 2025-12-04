<?php session_start();
    if(!isset($_SESSION['user_data'])){
        header("Location: ./log-in.php");
    }
    $_SESSION['current'] = "Categories";

    include "./php/connection.php";

    $userId = $_SESSION['user_data']['user_id'];
    $sql = "SELECT * FROM categories WHERE user_id = $userId and parent_id IS NULL;";
    $res = $connection -> query($sql) or die($connection -> error);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="description" content="ExpenseMarshal is a free, open-source tool that helps you log expenses, organize categories, and view clear reports to take control of your finances.">
    <meta charset="UTF-8" content="text format">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExpenseMarshal - Categories</title>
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
            <section id="addCategory">
                <h1>Add a Category</h1>
                <div>
                    <form action="./php/addCategory.php" method="POST">
                        <fieldset>
                            <label for="inputAddCategory">Name of the Category</label>
                            <input name="newCategoryName" type="text" id="inputAddCategory" maxlength=20 required>
                        </fieldset>
                        <button type="submit">Add Category</button>
                    </form>
                </div>
            </section>
            <section id="categoriesMain">
                <h1>Categories</h1>
            </section>
            <section id="Categories">
                <?php
                    if(mysqli_num_rows($res) > 0){
                        $counter = 0;
                        while ($row = $res -> fetch_assoc()){
                            $counter = $counter + 1;
                            $categoryName = $row['name'];
                            $categoryId = $row['category_id'];
                            $sql2 = "SELECT * FROM categories WHERE user_id = $userId and parent_id = $categoryId;";
                            $res2 = $connection -> query($sql2) or die($connection -> error);
                            $subCategories = "";
                            if(mysqli_num_rows($res2) > 0){
                                while ($row2 = $res2 -> fetch_assoc()){
                                    $subCategory = $row2['name'];
                                    $subCategoryId = $row2['category_id'];
                                    $buttonBuild = '<form action="./php/addCategory.php" method="POST"><button><svg viewBox = "0 0 100 100" id="svg8978"><defs id="defs8980" /><g id="layer1"> <path d="M 6.3895625,6.4195626 C 93.580437,93.610437 93.580437,93.610437 93.580437,93.610437" style="fill:none;fill-rule:evenodd;stroke-width:18.05195999;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4;stroke-dasharray:none;stroke-opacity:1" id="path8986" /><path d="M 6.3894001,93.6106 C 93.830213,6.4194003 93.830213,6.4194003 93.830213,6.4194003" style="fill:none;fill-rule:evenodd;stroke-width:17.80202103;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4;stroke-dasharray:none;stroke-opacity:1" id="path8988" /></g></svg></button><input name="deleteSubCategoryId" style="display:none;" value="';
                                    $buttonBuild = "$buttonBuild$subCategoryId";
                                    $buttonBuild = $buttonBuild . '"></input></form>';
                                    $subCategories = "$subCategories<div><p>-$subCategory</p>$buttonBuild</div>";
                                }
                            }
                            echo <<<HTML
                                <div class="Category">
                                    <div class="CategoryTitle">
                                        <form action="./php/addCategory.php" method="POST"><button class="close"><svg viewBox = "0 0 100 100" id="svg8978"><defs id="defs8980" /><g id="layer1"> <path d="M 6.3895625,6.4195626 C 93.580437,93.610437 93.580437,93.610437 93.580437,93.610437" style="fill:none;fill-rule:evenodd;stroke-width:18.05195999;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4;stroke-dasharray:none;stroke-opacity:1" id="path8986" /><path d="M 6.3894001,93.6106 C 93.830213,6.4194003 93.830213,6.4194003 93.830213,6.4194003" style="fill:none;fill-rule:evenodd;stroke-width:17.80202103;stroke-linecap:butt;stroke-linejoin:miter;stroke-miterlimit:4;stroke-dasharray:none;stroke-opacity:1" id="path8988" /></g></svg></button><input name="deleteCategoryId" class="hiddenDelete" type="text" value="$categoryId"></form>
                                        <h3>$counter - $categoryName</h3>
                                        <button onclick="showSubcategories(this)" class="expand"><svg height="100" viewBox="0 0 24 24"><path d="M24 22h-24l12-20z"/></svg></button>
                                    </div>
                                    <div class="Subcategories">
                                        $subCategories
                                        <form action="./php/addCategory.php" method="POST"><input name="subCatName" id="newSubcategory$categoryId" class="newSubcategoryInput" type="text" maxlength="20" required><input name="CategoryId" class="hiddenId" type="submit" value="$categoryId"></form>
                                        <button onclick="addSubcategory(this)"><p>Add a Subcategory</p></button>
                                    </div>
                                </div>
                            HTML;
                        }
                    }
                    else{
                        echo <<<HTML
                            <div class="noCategories">
                                <h3><i>You currently have no categories</i></h3>
                            </div>
                        HTML;
                    }
                ?>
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