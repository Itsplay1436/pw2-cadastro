<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Icon" type="image/x-icon" href="img/form.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Formulário</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php"><i class="fas fa-user-plus"></i> Formulário</a></li>
            <li><a href="dados.php"><i class="fas fa-database"></i> Dados</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2><i class="fas fa-edit"></i> Cadastro de Usuário</h2>
            
            <?php
            session_start();
            if (isset($_SESSION['erros']) && !empty($_SESSION['erros'])) {
                echo '<div class="erro-box">';
                foreach ($_SESSION['erros'] as $erro) {
                    echo '<p><i class="fas fa-exclamation-triangle"></i> Deu ruim, irmão, ' . $erro . '</p>';
                }
                echo '</div>';
                unset($_SESSION['erros']);
            }
            ?>
            
            <form action="salvar.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nome:</label>
                    <input type="text" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Data de Nascimento:</label>
                    <input type="date" name="data_nascimento" id="data_nascimento" required>
                    <small>Formato: DD/MM/AAAA (apenas 4 dígitos no ano)</small>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-camera"></i> Foto:</label>
                    <input type="file" name="foto" accept="image/*">
                    <small>JPG, PNG ou GIF - Máx 5MB</small>
                </div>
                
                <button type="submit"><i class="fas fa-save"></i> Cadastrar</button>
            </form>
        </div>
    </div>
    <!-- esse dá pra entender -->
    <script src="js/script.js"></script>
</body>
</html>