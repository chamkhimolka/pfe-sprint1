<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Première Page Laravel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            text-align: center;
            background: rgba(255,255,255,0.1);
            padding: 50px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 Bienvenue dans Laravel !</h1>
        <p>Vous avez créé votre première page !</p>
        <p>Date : {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
