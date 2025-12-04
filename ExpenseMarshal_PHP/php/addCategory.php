<?php session_start();
    include "./connection.php";

    if(isset($_POST['subCatName']) && isset($_POST['CategoryId'])){
        $userID = $_SESSION['user_data']['user_id'];
        $categoryId = $_POST['CategoryId'];
        $subCategoryName = $_POST['subCatName'];

        $stmt = $connection -> prepare("INSERT INTO `categories` (`user_id`,`name`,`type`,`parent_id`) VALUES ($userID,?,'expense',$categoryId);");
        $stmt -> bind_param("s",$subCategoryName);

        if($stmt -> execute()){
            echo ("It Worked!");
            $_SESSION['MESSAGE'] = "Subcategory created successfully";
            header("Location: ../dashboard_categories.php");
        }
        else{
            die($stmt -> error);
            echo ("Something went wrong");
        }
    }
    elseif(isset($_POST['newCategoryName'])){
        $userID = $_SESSION['user_data']['user_id'];
        $categoryName = $_POST['newCategoryName'];
        $stmt = $connection -> prepare("INSERT INTO `categories` (`user_id`,`name`,`type`) VALUES ($userID,?,'expense');");
        $stmt -> bind_param("s",$categoryName);

        if($stmt -> execute()){
            echo ("It Worked!");
            $_SESSION['MESSAGE'] = "Category created successfully";
            header("Location: ../dashboard_categories.php");
        }
        else{
            die($stmt -> error);
            echo ("Something went wrong");
        }
    }
    elseif(isset($_POST['deleteCategoryId'])){
        $userID = $_SESSION['user_data']['user_id'];
        $categoryDeleteId = $_POST['deleteCategoryId'];

        $sql = "DELETE FROM `categories` WHERE user_id = $userID and category_id = $categoryDeleteId;";
        if($connection -> query($sql)){
            echo("Delete worked!");
            $_SESSION['MESSAGE'] = "Category deleted";
            header("Location: ../dashboard_categories.php");
        }
        else
            die($connection -> error);
            echo("Something went wrong!");
    }
    elseif(isset($_POST['deleteSubCategoryId'])){
        $userID = $_SESSION['user_data']['user_id'];
        $categoryDeleteId = $_POST['deleteSubCategoryId'];

        $sql = "DELETE FROM `categories` WHERE user_id = $userID and category_id = $categoryDeleteId;";
        if($connection -> query($sql)){
            echo("Delete worked!");
            $_SESSION['MESSAGE'] = "Subcategory deleted";
            header("Location: ../dashboard_categories.php");
        }
        else{
            die($connection -> error);
            echo("Something went wrong!");
        }
    }
    else{
        header("Location: ../dashboard_categories.php");
    }
?>