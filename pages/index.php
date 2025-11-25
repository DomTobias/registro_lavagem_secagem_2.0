<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <title>Registros</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f2f2f2;
        }

        .cards-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            flex-wrap: nowrap; 
        }

        .card-link {
            text-decoration: none; 
            color: inherit; 
            display: block; 
        }

        .card {
            background-color: #00A4A7;
            color: white;
            width: 220px;
            height: 320px;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 1.2rem;
            text-align: center;
            cursor: pointer;
            padding: 30px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.25);
        }

        .card span {
            font-size: 60px;
            margin-bottom: 15px;
        }

        @media (max-width: 1400px) {
            .cards-container {
                flex-wrap: wrap;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="cards-container">

        <a href="secagem/secagem.php" class="card-link">
            <div class="card">
                <span class="material-symbols-outlined">laundry</span>
                Secagem
            </div>
        </a>

        <a href="pesagem/pesagem.php" class="card-link">
            <div class="card">
                <span class="material-icons">scale</span>
                Pesagem
            </div>
        </a>  

        <a href="../graficos/index.php" target="_blank" class="card-link">
            <div class="card">
                <span class="material-symbols-outlined">insert_chart</span>
                Dashboard
            </div>
        </a>

        <a href="logistica/index.php" class="card-link">
            <div class="card">
                <span class="material-symbols-outlined">delivery_truck_speed</span>
                Logística
            </div>
        </a>

    </div>
</body>
</html>
