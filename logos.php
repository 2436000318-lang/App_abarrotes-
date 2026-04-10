<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Botones Redes Sociales</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body {
      background-color: #333;
      font-family: 'Roboto', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px;
    }

    .social-button {
      display: flex;
      align-items: center;
      width: 320px;
      background: #eee;
      border-radius: 50px;
      margin: 15px 0;
      padding: 10px 20px;
      transition: transform 0.3s ease;
    }

    .social-button:hover {
      transform: scale(1.05);
    }

    .icon-circle {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      color: white;
      font-size: 22px;
    }

    .instagram {
      background: radial-gradient(circle at 30% 30%, #feda75, #d62976, #962fbf, #4f5bd5);
    }

    .twitter {
      background-color: #1da1f2;
    }

    .facebook {
      background-color: #1877f2;
    }

    .whatsapp {
      background-color: #25d366;
    }

    .username {
      color: #333;
      font-size: 18px;
      font-weight: 500;
    }
  </style>
</head>
<body>

  <div class="social-button">
    <div class="icon-circle instagram">
      <i class="fab fa-instagram"></i>
    </div>
    <div class="username">@YourUsername</div>
  </div>

  <div class="social-button">
    <div class="icon-circle twitter">
      <i class="fab fa-twitter"></i>
    </div>
    <div class="username">@YourUsername</div>
  </div>

  <div class="social-button">
    <div class="icon-circle facebook">
      <i class="fab fa-facebook-f"></i>
    </div>
    <div class="username">@YourUsername</div>
  </div>

  <div class="social-button">
    <div class="icon-circle whatsapp">
      <i class="fab fa-whatsapp"></i>
    </div>
    <div class="username">@YourNumber</div>
  </div>

</body>
</html>
