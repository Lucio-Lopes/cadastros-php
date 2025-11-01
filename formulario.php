<?php
    if(isset($_REQUEST['senha1'])){
        include_once('./config.php');
        $email = $_REQUEST['email'];
        $senha1 = $_REQUEST['senha1'];
        $senha2 = $_REQUEST['senha2'];
        if($senha1 == $senha2){
            $senha = $senha1;
        }
        $result = mysqli_query($conexao, "INSERT INTO USUARIOS (email,senha) values('$email','$senha')");
        header("Location: login.php");
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <title>Cadastro</title>
    </head>
    <body>
        <main>
            <h1>Cadastro</h1>
            <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post" name="cadastro">
                <input type="email" name="email" id="email" placeholder="Digite seu email">
                <input type="password" name="senha1" id="senha1" placeholder="Digite sua senha">
                <input type="password" name="senha2" id="senha2" placeholder="Confirme a senha">
                <input type="button" value="Cadastrar" id="enviar" onclick="validar()">
                <p>Já tem uma conta?<a href="login.php">Entrar</a></p>
            </form>
        </main>
        <script>
            function validar(){
                if(email.value === "" ){
                    alert("preencha o campo email")
                    email.focus()
                    return false
                }else if(senha1.value === ""){
                    
                    alert("preencha o campo senha")
                    senha1.focus()
                    return false
                    
                }else if(senha2.value === ""){
                    
                    alert("preencha o campo senha")
                    senha2.focus()
                    return false
                }else if(senha1.value != senha2.value){
                
                    alert("As senhas estão diferentes");
                    return false;
                }else{
                    document.forms["cadastro"].submit();
                } 
            }
        </script>
    </body>
</html>