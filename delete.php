<?php
    if(!empty($_GET['id'])){
        include_once('config.php');
        $id = $_GET['id'];
        echo $id;
        $sqlSelect = "SELECT * FROM USUARIOS WHERE id=$id";

        $result = $conexao->query($sqlSelect);
        
        if($result->num_rows >0){
            while($userData = mysqli_fetch_assoc($result)){
                $sqlDel = "DELETE FROM USUARIOS WHERE id =$id";
                $resultDel = $conexao->query($sqlDel);
            }
        }
            header("Location: sistema.php");
        
    }
?>