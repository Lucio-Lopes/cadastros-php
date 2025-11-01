<?php
    session_start();
    include_once('./config.php');
    if(!isset($_SESSION['EMAIL']) == true && !isset($_SESSION['SENHA']) == true){
        unset($_SESSION['EMAIL']);
        unset($_SESSION['SENHA']);
        header("Location: login.php");
    }
    
    if(!empty($_REQUEST['search'])){
        $dados = $_GET['search'];
        $sql = "SELECT * FROM USUARIOS WHERE email LIKE '$dados%' ORDER BY email DESC";
    }else{
        $sql = "SELECT * FROM USUARIOS ORDER by id DESC";
    }
    
    $result = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="sistema.css">
        <title>Sistema</title>
        </style>
    </head>
    <body>
        <header>
            <h1>Sistema</h1>
            <a href="sair.php">Sair</a>
        </header>
        <main>
            <?php
                echo "<h2>Bem vindo " . $_SESSION['EMAIL'] . "!</h2>";
            ?>
            <div id="pesquisa">
                <input type="search" id="search" placeholder="pesquisar">
                <button onclick="pesquisar()" id="btn-pesq"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
            <div>
                <table>
                    <thead>
                        <tr>
                            <th>email</th>
                            <th>senha</th>
                            <th>opções</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while($user_data = mysqli_fetch_assoc($result)){
                                echo "<tr>";
                                echo "<td>".$user_data['email']."</td>";
                                echo "<td>".$user_data['senha']."</td>";
                                echo "<td><a href='edit.php?id=$user_data[id]' id='edit'><i class='fa-solid fa-pencil'></i></a>
                                          <a href='delete.php?id=$user_data[id]' id='del'><i class='fa-solid fa-trash'></i></a>
                                      </td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
        <script>
            search.addEventListener("keydown", e=>{
                if(e.key == 'Enter'){
                    pesquisar();
                }
            })
            function pesquisar(){

                location ="sistema.php?search="+search.value;
            }
        </script>
    </body>
</html>