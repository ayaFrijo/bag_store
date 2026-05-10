<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f9f9f9;
        color: #333;
    }

    header {
        background-color: #ffffff;
        padding: 1rem 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
    }

    nav a {
        margin: 0 15px;
        text-decoration: none;
        color: #333;
        font-weight: bold;
    }

    .login-btn {
        background: #007bff;
        color: white;
        padding: 8px 20px;
        border-radius: 5px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        padding: 2rem 5%;
    }

    .card {
        background: white;
        padding: 15px;
        text-align: center;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .card img {
        max-width: 100%;
        border-radius: 8px;
    }

    .card button {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
    }

    .section {
        padding: 4rem 5%;
        text-align: center;
    }

    .auth-container {
        background: white;
        max-width: 400px;
        margin: auto;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    form {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    input {
        margin-bottom: 15px;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .submit-btn, .buy-btn {
        background: #333;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .remember-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
    }
    
    .remember-row input[type="checkbox"] {
        margin: 0;
        width: auto;
    }
    </style>
</head>
<body>
    
    <section id="login" class="section">
        <div class="auth-container">
            <h2>Connexion</h2>
            <form method="POST" action="authentification.php">
                <label>Identifiant (ID)</label>
                <input type="text" placeholder="Saisir ID" required name="id" 
                       value="<?php if(isset($_COOKIE['user_id'])) echo $_COOKIE['user_id']; ?>">
                
                <label>Mot de passe</label>
                <input type="password" placeholder="Saisir le mot de passe" required name="password" 
                       value="<?php if(isset($_COOKIE['user_pass'])) echo $_COOKIE['user_pass']; ?>">
                
                <div class="remember-row">
                    <input type="checkbox" name="remember" id="remember" 
                           <?php if(isset($_COOKIE['user_id'])) echo 'checked'; ?>>
                    <label for="remember">Se souvenir de moi</label>
                </div>
                
                <button type="submit" class="submit-btn">Connexion</button>
            </form>
        </div>
    </section>
</body>
</html>