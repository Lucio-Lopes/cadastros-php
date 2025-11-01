<?php

    include_once('config.php');
    if(isset($_POST['update'])){
        $id = $_REQUEST['id'];
        $email = $_REQUEST['email'];
        $senha = $_REQUEST['senha'];
        $sqlUpdate = "UPDATE USUARIOS set email='$email',senha='$senha' where id='$id'";
        $result = $conexao->query($sqlUpdate);
        
    }
    header("Location: sistema.php");
    
?>