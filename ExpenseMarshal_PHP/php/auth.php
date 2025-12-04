<?php 
    if(isset($_SESSION['user_data'])){
        session_destroy();
    }

    session_start();

    include "./connection.php";

    if(isset($_POST['txtEmail']) && isset($_POST['txtPassword'])){
        $email = $_POST['txtEmail'];
        $password = sha1($_POST['txtPassword']);
        
        $sql = "SELECT * FROM `users` WHERE email = '$email' and user_password = '$password';";

        $res = $connection -> query($sql) or die($connection -> error);

        if(mysqli_num_rows($res) > 0){
            $row = mysqli_fetch_row($res);

            $_SESSION['user_data'] = [
                "user_id" => $row[0],
                "user_name" => $row[1],
                "email" => $row[2],
                "name" => $row[3],
                "user_password" => $row[4],
                "file" => $row[5],
                "created" => $row[6]
            ];

            header("Location: ../dashboard_home.php");
            //echo("SUCCESS");
        }
        else{
            //echo("NO RETURNS");
            $_SESSION['error'] = "<b>Incorrect Login</b></br>Please check your credentials";
            header("Location: ../log-in.php");
        }
    }
    else if(isset($_POST['txtName']) && isset($_POST['txtUserName']) && isset($_POST['txtEmailS']) && isset($_POST['txtPasswordS']) && isset($_POST['txtPasswordS2'])){
        $name = $_POST['txtName'];
        $userName = $_POST['txtUserName'];
        $email = $_POST['txtEmailS'];
        $password = $_POST['txtPasswordS'];
        $password2 = $_POST['txtPasswordS2'];

        $sql = "SELECT * FROM `users` WHERE email = '$email';";
        $res = $connection -> query($sql) or die($connection -> error);
        $exists = false;
        if(mysqli_num_rows($res) > 0){
            $row = mysqli_fetch_row($res);
            $exists = true;
        }

        $correctPassword = false;
        if($password == $password2){
            $correctPassword = true;
            $password = sha1($password);
        }

        //$sql = "INSERT INTO `users`(`user_name`, `email`, `name`, `user_password`, `created`) VALUES ('$userName','$email','$name','$password',NOW());";
        //echo ($sql);
        $stmt = $connection -> prepare(
            "INSERT INTO `users`(`user_name`, `email`, `name`, `user_password`, `created`) VALUES (?,?,?,?,NOW());"
        );
        $stmt -> bind_param("ssss", $userName, $email, $name, $password);


        if($correctPassword && !$exists){
            if($stmt -> execute()){
                //echo ("SUCCESS, the data was inserted correctly");
                $_SESSION['created'] = "<b>Account Created Successfully</b></br>Please log-in to your new Account";
                header("Location: ../log-in.php");
            }
            else{
                die($stmt -> error);
                echo ("THERE WAS A ERROR WITH THE INSERT");
            }
        }
        elseif ($exists){
            $_SESSION['error_s'] = "This email address is already in use";
            header("Location: ../sign-up.php");
        }
        else{
            $_SESSION['error_s'] = "Passwords do not match";
            header("Location: ../sign-up.php");
        }
        
    }
    else{
        //header("Location: ../login.php");
        echo("ERROR IN EVERYTHING");
    }

?>