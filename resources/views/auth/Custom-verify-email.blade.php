<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vérification de votre e-mail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; color: #333; }
        .container { max-width: 600px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 8px; }
        .button { display: inline-block; padding: 12px 20px; background-color: #3490dc; color: #fff; text-decoration: none; border-radius: 5px; }
        .footer { font-size: 12px; color: #777; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bonjour {{ $user->name }} !</h2>
        <p>Merci de vous être inscrit sur notre plateforme. Veuillez vérifier votre e-mail en cliquant sur le bouton ci-dessous :</p>
        <p><a href="{{ $url }}" class="button">Vérifier mon e-mail</a></p>
        <p class="footer">Si vous n'avez pas créé de compte, ignorez ce message.</p>
    </div>
</body>
</html>
