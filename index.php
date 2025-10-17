<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro de Dados</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .mensagem {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .mensagem.sucesso {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .mensagem.erro {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        button {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-salvar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-salvar:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-mostrar {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-mostrar:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }
        
        .tabela-container {
            margin-top: 30px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
        }
        
        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
        }
        
        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: background-color 0.2s;
        }
        
        tbody tr:hover {
            background-color: #f5f5f5;
        }
        
        tbody tr:last-child {
            border-bottom: none;
        }
        
        .sem-dados {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Sistema de Registro de Dados</h1>
            <p>Gerencie seus registros de forma simples e eficiente</p>
        </div>
        
        <div class="content">
            <?php
            // Configuração e Definição de Variáveis
            date_default_timezone_set('America/Sao_Paulo');
            $arquivo_dados = 'registros.txt';
            $mensagem_status = '';
            
            // Coleta e Validação dos Dados do Formulário (POST)
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_registro'])) {
                $nome_usuario = filter_input(INPUT_POST, 'nome_usuario', FILTER_SANITIZE_SPECIAL_CHARS);
                $nota = filter_input(INPUT_POST, 'nota', FILTER_SANITIZE_SPECIAL_CHARS);
                $data_coletada = filter_input(INPUT_POST, 'data_coletada', FILTER_SANITIZE_SPECIAL_CHARS);
                $data_envio = date('d/m/Y H:i:s');
                
                // Validação
                if (!empty($nome_usuario) && !empty($nota) && !empty($data_coletada)) {
                    // Armazenamento de Dados no Arquivo de Texto
                    $registro = "$data_coletada | $nota | $nome_usuario | $data_envio\n";
                    
                    if (file_put_contents($arquivo_dados, $registro, FILE_APPEND | LOCK_EX)) {
                        $mensagem_status = '<div class="mensagem sucesso">✓ Registro salvo com sucesso!</div>';
                    } else {
                        $mensagem_status = '<div class="mensagem erro">✗ Erro ao salvar o registro. Verifique as permissões do arquivo.</div>';
                    }
                } else {
                    $mensagem_status = '<div class="mensagem erro">✗ Por favor, preencha todos os campos obrigatórios.</div>';
                }
            }
            
            // Exibir mensagem de status
            echo $mensagem_status;
            ?>
            
            <!-- Exibição do Formulário HTML -->
            <form method="POST" action="">
                <div class="form-group">
                    <label for="data_coletada">Data da Coleta *</label>
                    <input type="date" id="data_coletada" name="data_coletada" required>
                </div>
                
                <div class="form-group">
                    <label for="nota">Nota *</label>
                    <textarea id="nota" name="nota" placeholder="Digite sua anotação aqui..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="nome_usuario">Nome do Usuário *</label>
                    <input type="text" id="nome_usuario" name="nome_usuario" placeholder="Digite seu nome" required>
                </div>
                
                <div class="button-group">
                    <button type="submit" name="salvar_registro" class="btn-salvar">
                        💾 Salvar Registro
                    </button>
                    <button type="submit" name="mostrar_dados" class="btn-mostrar">
                        📋 Mostrar Todos os Dados Salvos
                    </button>
                </div>
            </form>
            
            <?php
            // Leitura e Visualização dos Registros
            function exibirDados($arquivo) {
                if (!file_exists($arquivo)) {
                    echo '<div class="sem-dados">Nenhum registro encontrado.</div>';
                    return;
                }
                
                $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                
                if (empty($linhas)) {
                    echo '<div class="sem-dados">Nenhum registro encontrado.</div>';
                    return;
                }
                
                echo '<div class="tabela-container">';
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Data da Coleta</th>';
                echo '<th>Nota</th>';
                echo '<th>Usuário</th>';
                echo '<th>Data de Envio</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                foreach ($linhas as $linha) {
                    $dados = explode(' | ', $linha);
                    
                    if (count($dados) === 4) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($dados[0]) . '</td>';
                        echo '<td>' . htmlspecialchars($dados[1]) . '</td>';
                        echo '<td>' . htmlspecialchars($dados[2]) . '</td>';
                        echo '<td>' . htmlspecialchars($dados[3]) . '</td>';
                        echo '</tr>';
                    }
                }
                
                echo '</tbody>';
                echo '</table>';
                echo '</div>';
            }
            
            // Mostrar dados se o botão foi pressionado
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mostrar_dados'])) {
                exibirDados($arquivo_dados);
            }
            ?>
        </div>
    </div>
</body>
</html>