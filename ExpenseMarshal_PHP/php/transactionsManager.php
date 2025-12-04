<?php session_start();
    include "./connection.php";

    if(isset($_POST['transactionToDelete'])){
        echo($_POST['transactionToDelete']);
        $transactionToDelete = $_POST['transactionToDelete'];
        $sql = "DELETE FROM `transactions` WHERE transaction_id = $transactionToDelete;";
        if($connection -> query($sql)){
            echo("Delete worked!");
            $_SESSION['MESSAGE'] = "Transaction deleted";
            header("Location: ../dashboard_transactions.php");
        }
        else
            die($connection -> error);
            echo("Something went wrong!");
    }
    elseif(isset($_POST['changeSort'])){
        if($_SESSION['sortT'] == "Date"){
            $_SESSION['sortT'] = "Creation";
            header("Location: ../dashboard_transactions.php");
        }
        elseif($_SESSION['sortT'] == "Creation"){
            $_SESSION['sortT'] = "Date";
            header("Location: ../dashboard_transactions.php");
        }
    }
    elseif(isset($_POST['amountT']) && isset($_POST['dateT']) && isset($_POST['descriptionT']) && (isset($_POST['categoryTNew)']) || isset($_POST['categoryT']))){
        $userId = $_SESSION['user_data']['user_id'];
        $amountT = $_POST['amountT'];
        $dateT = $_POST['dateT'];
        $descriptionT = $_POST['descriptionT'];

        $stmt = $connection -> prepare("INSERT INTO `transactions` (`user_id`,`total`,`small_description`,`transaction_date`) VALUES ($userId,?,?,?);");
        $stmt -> bind_param("sss",$amountT,$descriptionT,$dateT);

        if($stmt -> execute()){
            $transactionId = mysqli_insert_id($connection);
            echo($transactionId);
            echo(isset($_POST['categoryT']));
            echo($_POST['categoryTNew']);

            $checkerCategoryT = true;
            if(isset($_POST['categoryT'])){
                if($_POST['categoryT'] == ''){
                    $checkerCategoryT = false;
                }
            }

            if(isset($_POST['categoryT']) && $checkerCategoryT){
                $checkerSubCategoryTNew2 = true;
                $checkerSubCategoryTNew3 = true;
                if(isset($_POST['subCategoryTNew'])){
                    if($_POST['subCategoryTNew'] == ''){
                        $checkerSubCategoryTNew2 = false;
                    }
                }
                if(isset($_POST['subCategoryT'])){
                    if($_POST['subCategoryT'] == ''){
                        $checkerSubCategoryTNew3 = false;
                    }
                }
                if(isset($_POST['subCategoryT']) && $checkerSubCategoryTNew3){
                    $categorySelected = $_POST['subCategoryT'];
                    $stmt = $connection -> prepare("INSERT INTO `transaction_categories` (`transaction_id`,`category_id`,`amount`) VALUES (?,?,?);");
                    $stmt -> bind_param("sss",$transactionId,$categorySelected,$amountT);
                    if($stmt -> execute()){
                        echo("The transaction was inserted correctly!");
                        $_SESSION['MESSAGE'] = "Transaction inserted successfully";
                        header("Location: ../dashboard_transactions.php");
                    }
                    else{
                        die($stmt -> error);
                        echo("Something went wrong");
                    }
                }
                elseif(isset($_POST['subCategoryTNew']) && $checkerSubCategoryTNew2){
                        $categorySelected2 = $_POST['categoryT'];
                        echo("<br>$categorySelected2 HELLO");
                        $subCategoryName = $_POST['subCategoryTNew'];
                        $stmt = $connection -> prepare("INSERT INTO `categories` (`user_id`,`name`,`type`,`parent_id`) VALUES (?,?,'expense',?);");
                        $stmt -> bind_param("sss",$userId,$subCategoryName,$categorySelected2);

                        if($stmt -> execute()){
                            $newCategoryId = mysqli_insert_id($connection);
                            $stmt = $connection -> prepare("INSERT INTO `transaction_categories` (`transaction_id`,`category_id`,`amount`) VALUES (?,?,?);");
                            $stmt -> bind_param("sss",$transactionId,$newCategoryId,$amountT);
                            if($stmt -> execute()){
                                echo("The transaction was inserted correctly!");
                                $_SESSION['MESSAGE'] = "Transaction inserted successfully";
                                header("Location: ../dashboard_transactions.php");
                            }
                            else{
                                die($stmt -> error);
                                echo("Something went wrong");
                            }
                        }
                        else{
                            die($stmt -> error);
                            echo("Something went wrong");
                        }
                }
                else{
                    $categorySelected = $_POST['categoryT'];
                    $stmt = $connection -> prepare("INSERT INTO `transaction_categories` (`transaction_id`,`category_id`,`amount`) VALUES (?,?,?);");
                    $stmt -> bind_param("sss",$transactionId,$categorySelected,$amountT);
                    if($stmt -> execute()){
                        echo("The transaction was inserted correctly!");
                        $_SESSION['MESSAGE'] = "Transaction inserted successfully";
                        header("Location: ../dashboard_transactions.php");
                    }
                    else{
                        die($stmt -> error);
                        echo("Something went wrong");
                    }
                }
            }
            elseif(isset($_POST['categoryTNew'])){
                $newCategory = $_POST['categoryTNew'];
                $stmt = $connection -> prepare("INSERT INTO `categories` (`user_id`,`name`,`type`) VALUES ($userId,?,'expense');");
                $stmt -> bind_param("s",$newCategory);

                $checkerSubCategoryTNew = true;
                if(isset($_POST['subCategoryTNew'])){
                    if($_POST['subCategoryTNew'] == ''){
                        $checkerSubCategoryTNew = false;
                    }
                }

                if($stmt -> execute()){
                    $newCategoryId = mysqli_insert_id($connection);
                    if(isset($_POST['subCategoryTNew']) && $checkerSubCategoryTNew){
                        $subCategoryName = $_POST['subCategoryTNew'];
                        $stmt = $connection -> prepare("INSERT INTO `categories` (`user_id`,`name`,`type`,`parent_id`) VALUES ($userId,?,'expense',?);");
                        $stmt -> bind_param("ss",$subCategoryName,$newCategoryId);

                        if($stmt -> execute()){
                            $newCategoryId = mysqli_insert_id($connection);
                            $stmt = $connection -> prepare("INSERT INTO `transaction_categories` (`transaction_id`,`category_id`,`amount`) VALUES (?,?,?);");
                            $stmt -> bind_param("sss",$transactionId,$newCategoryId,$amountT);
                            if($stmt -> execute()){
                                echo("The transaction was inserted correctly!");
                                $_SESSION['MESSAGE'] = "Transaction inserted successfully";
                                header("Location: ../dashboard_transactions.php");
                            }
                            else{
                                die($stmt -> error);
                                echo("Something went wrong");
                            }
                        }
                        else{
                            die($stmt -> error);
                            echo("Something went wrong");
                        }
                    }
                    else{
                        $stmt = $connection -> prepare("INSERT INTO `transaction_categories` (`transaction_id`,`category_id`,`amount`) VALUES (?,?,?);");
                        $stmt -> bind_param("sss",$transactionId,$newCategoryId,$amountT);
                        if($stmt -> execute()){
                            echo("The transaction was inserted correctly!");
                            $_SESSION['MESSAGE'] = "Transaction inserted successfully";
                            header("Location: ../dashboard_transactions.php");
                        }
                        else{
                            die($stmt -> error);
                            echo("Something went wrong");
                        }
                    }
                }
                else{
                    die($stmt -> error);
                    echo ("Something went wrong");
                }
            }
            else{
                echo("There has been an error!");
            }
        }
        else{
            die($stmt -> error);
            echo("There was an error");
        }
    }
    else{
        echo("nothing");
    }
    
?>