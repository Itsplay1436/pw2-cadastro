<?php
date_default_timezone_set('America/Sao_Paulo');

//processo para exluir
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $id_excluir = $_GET['excluir'];
    
    $arquivo_json = 'dados.json';
    if (file_exists($arquivo_json)) {
        $conteudo = file_get_contents($arquivo_json);
        $todos_dados = json_decode($conteudo, true);
        
        if (is_array($todos_dados)) {
            foreach ($todos_dados as $key => $cadastro) {
                if ($cadastro['id'] == $id_excluir) {
                    //exclui a foto 
                    if (!empty($cadastro['foto_caminho'])) {
                        $caminho_foto = $cadastro['foto_caminho'];
                        //vê se existe antes de eliminar
                        if (file_exists($caminho_foto)) {
                            if (unlink($caminho_foto)) {
                                // Deu bom
                                error_log("Foto excluída com sucesso: " . $caminho_foto);
                            } else {
                                // Deu ruim 
                                error_log("ERRO: Não foi possível excluir a foto: " . $caminho_foto);
                            }
                        } else {
                            //nao existe
                            error_log("Arquivo de foto não encontrado: " . $caminho_foto);
                        }
                    }
                    unset($todos_dados[$key]);
                    break;
                }
            }
            
            //reindexa o array e salva lol
            $todos_dados = array_values($todos_dados);
            file_put_contents($arquivo_json, json_encode($todos_dados, JSON_PRETTY_PRINT));
            
            header('Location: dados.php?excluido=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Icon" type="image/x-icon" href="img/form.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Dados Cadastrados</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php"><i class="fas fa-user-plus"></i> Formulário</a></li>
            <li><a href="dados.php"><i class="fas fa-database"></i> Dados</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="data-card">
            <h2><i class="fas fa-list"></i> Lista de Cadastros</h2>
            
            <?php
            if (isset($_GET['ok'])) {
                echo '<div class="sucesso-box"><i class="fas fa-check-circle"></i> Cadastro realizado com sucesso!</div>';
            }
            if (isset($_GET['excluido'])) {
                echo '<div class="sucesso-box"><i class="fas fa-trash-alt"></i> Cadastro e foto excluídos com sucesso!</div>';
            }
            
            //lê os dados
            $arquivo_json = 'dados.json';
            $todos_dados = [];
            
            if (file_exists($arquivo_json)) {
                $conteudo = file_get_contents($arquivo_json);
                $todos_dados = json_decode($conteudo, true);
                if (!is_array($todos_dados)) {
                    $todos_dados = [];
                }
            }
            
            //vê se tem cadastroi
            if (empty($todos_dados)) {
                echo '<div class="vazio-box">';
                echo '<p><i class="fas fa-inbox"></i> Nenhum cadastro encontrado</p>';
                echo '<a href="index.php" class="btn"><i class="fas fa-plus"></i> Fazer primeiro cadastro</a>';
                echo '</div>';
            } else {
                echo '<p class="total"><i class="fas fa-users"></i> Total de cadastros: ' . count($todos_dados) . '</p>';
                
                //exibe
                foreach ($todos_dados as $cadastro) {
                    echo '<div class="cadastro-item">';
                    echo '<h3><i class="fas fa-user-circle"></i> ' . htmlspecialchars($cadastro['nome']) . '</h3>';
                    echo '<p><i class="fas fa-envelope"></i> ' . htmlspecialchars($cadastro['email']) . '</p>';
                    echo '<p><i class="fas fa-calendar-alt"></i> ' . date('d/m/Y', strtotime($cadastro['data_nascimento'])) . ' (' . $cadastro['idade'] . ' anos)</p>';
                    
                    //exibe foto
                    if (!empty($cadastro['foto_caminho']) && file_exists($cadastro['foto_caminho'])) {
                        echo '<div class="foto-preview">';
                        echo '<img src="' . $cadastro['foto_caminho'] . '" alt="Foto">';
                        echo '</div>';
                    } else {
                        echo '<div class="foto-preview">';
                        echo '<p><i class="fas fa-image"></i> Sem foto</p>';
                        echo '</div>';
                    }
                    
                    echo '<small><i class="fas fa-clock"></i> Cadastrado em: ' . $cadastro['data_cadastro'] . '</small>';
                    echo '<div class="btn-excluir-container">';
                    echo '<a href="?excluir=' . $cadastro['id'] . '" class="btn-excluir" onclick="return confirm(\'Tem certeza que deseja excluir este cadastro? A foto também será removida!\')">';
                    echo '<i class="fas fa-trash-alt"></i> Excluir</a>';
                    echo '</div>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>