<?php
    session_start();
    if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha'])){
        include_once('./config.php');
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $sql = "SELECT * FROM USUARIOS WHERE email='$email' AND senha='$senha'";
        $result = $conexao->query($sql);
        if(mysqli_num_rows($result) < 1){
            unset($_SESSION['EMAIL']);
            unset($_SESSION['SENHA']);
            header("Location: login.php");
        }else{
            $_SESSION['EMAIL'] = $email;
            $_SESSION['SENHA'] = $senha;
            header("Location: sistema.php");
        }
    }else{
        header("Location: login.php");
    }
    echo "teste";
?>