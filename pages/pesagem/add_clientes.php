<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Clientes</title>

    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" 
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" 
          crossorigin="anonymous">

    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;   
            align-items: center;      
            background-color: #f8f9fa; 
        }

        .form-container {
            background: white;
            padding: 40px 60px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .form-group label {
            font-weight: 500;
        }

        button i {
            margin-right: 6px;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1 class="mb-4">Adicionar Cliente</h1>

        <form action="../../config/pesagem/config_clientes.php" method="post">
            <div class="form-group">
                <label for="nome_cliente">Nome do Cliente</label>
                <input type="text" class="form-control" id="nome_cliente" name="nome_cliente" placeholder="Digite o nome do cliente" required>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <button type="submit" name="submit" class="btn btn-success mx-2">
                    <i class="fa-solid fa-paper-plane"></i> Salvar
                </button>

                <button type="button" class="btn btn-danger mx-2" data-toggle="modal" data-target="#ExemploModalCentralizado">
                    <i class="fa fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>

    <div class="modal fade" id="ExemploModalCentralizado" tabindex="-1" role="dialog" aria-labelledby="TituloModalCentralizado" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="TituloModalCentralizado">Confirmação</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body">
                    Tem certeza que deseja cancelar o cadastro?
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                    <a href="clientes.php" class="btn btn-danger">Sim</a>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

</body>
</html>
