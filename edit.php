<?php
    if(!empty($_GET['id'])){
        include_once('config.php');
        $id = $_GET['id'];

        $sqlSelect = "SELECT * FROM USUARIOS WHERE id=$id";

        $result = $conexao->query($sqlSelect);
        
        if($result->num_rows >0){
            while($userData = mysqli_fetch_assoc($result)){
                $email = $userData['email'];
                $senha = $userData['senha'];
            }
            
        }else{
            header("Location: sistema.php");
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="style.css">
        <title>Edição</title>
    </head>
    <body>
        <main>
            <h1>Editar cadastro</h1>
            <form action="saveEdit.php" method="post" name="cadastro">
                <div>
                    
                    <input type="text" name="id" id="block" <?php echo "value=\"$id\"";?> readonly>
                </div>
                <div>
                    
                    <input type="email" name="email" id="email" <?php echo "value=\"$email\"";?>required>
                </div>
                <div id="editSenha">
                    <input type="password" name="senha" id="senha" <?php echo "value=\"$senha\"";?> required>
                    <span id="show"><i class="fa-solid fa-eye"></i></span>
                </div>
                <input type="submit" name="update" value="Atualizar" id="enviar">
            </form>
        </main>
        <script>
            show.addEventListener("click",e=>{
                if(senha.type =="password"){
                    senha.type = "text"
                }else{
                    senha.type = "password"
                }
            });
        </script>
    </body>
</html>