<?php session_start();
    include "./connection.php";
    $userId = $_SESSION['user_data']['user_id'];

    if(isset($_POST['updateOwnerName']) && isset($_POST['updateUserName'])){
        $updateName = $_POST['updateOwnerName'];
        $updateUserName = $_POST['updateUserName'];

        echo($updateName);
        echo($updateUserName);

        $stmt = $connection -> prepare("UPDATE `users` SET `user_name` = ?, `name` = ? WHERE `user_id` = ?;");
        $stmt -> bind_param("sss",$updateUserName,$updateName,$userId);

        if($stmt -> execute()){
            echo("UPDATE WAS DONE CORRECTLY");
            $userId = $_SESSION['user_data']['user_name'] = $updateUserName;
            $userId = $_SESSION['user_data']['name'] = $updateName;
            $_SESSION['MESSAGE'] = "Information was updated successfully";
            header("Location: ../dashboard_settings.php");
        }
        else{
            die($stmt -> error);
            echo("UPDATE FAILED!");
            header("Location: ../dashboard_settings.php");
        }
    }
    elseif(isset($_POST['DELETE'])){
        echo("DELETE");
        $sql = 'DELETE FROM `users` WHERE user_id = ' .$userId . ';';
        if($connection -> query($sql)){
            echo("Delete worked!");
            session_destroy();
            header("Location: ../index.php");
        }
        else{
            die($connection -> error);
            echo("Something went wrong!");
        }
    }
    else{
        echo("There has been an error");
    }
?>