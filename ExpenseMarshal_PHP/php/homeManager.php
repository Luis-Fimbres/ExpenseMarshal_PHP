<?php session_start();

    if(!isset($_SESSION['currentHomeView'])){
        $_SESSION['currentHomeView'] = "month";
    }

    if(isset($_POST['month'])){
        echo("Month view");
        $_SESSION['currentHomeView'] = "month";
        header("Location: ../dashboard_home.php");
    }
    elseif(isset($_POST['year'])){
        echo("Year view");
        $_SESSION['currentHomeView'] = "year";
        header("Location: ../dashboard_home.php");
    }
    elseif(isset($_POST['all'])){
        echo("Everything view");
        $_SESSION['currentHomeView'] = "all";
        header("Location: ../dashboard_home.php");
    }
    else{
        echo("There was been an error in the homeManager.php");
    }
?>