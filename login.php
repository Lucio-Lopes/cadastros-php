<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="style.css">
        <title>Login</title>
    </head>
    <body>
        <main>
            <h1>Login</h1>
            <form action="testLogin.php" method="post">
                <input type="email" name="email" id="email" placeholder="Digite seu email">
                <div id="editSenha">
                    <input type="password" name="senha" id="senha" placeholder="Digite sua senha" required>
                    <span id="show"><i class="fa-solid fa-eye"></i></span>
                </div>
                <input type="submit" name="submit" value="Entrar" id="enviar">
                <p>Não tem uma conta?<a href="formulario.php">Criar conta</a></p>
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