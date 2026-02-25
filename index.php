<!DOCTYPE html>
<html>
<head>
    <title>Digify</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #ff9ecf, #f76fa8);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-custom {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            color: white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .btn-pink {
            background-color: white;
            color: #ff5fa2;
            border-radius: 30px;
            padding: 10px 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-pink:hover {
            background-color: #ffe3f1;
            color: #ff2f8f;
            transform: scale(1.05);
        }

        h1 {
            font-weight: 700;
            font-size: 48px;
        }

        p {
            font-size: 18px;
            opacity: 0.9;
        }
    </style>
</head>

<body>

<div class="card-custom">
    <h1>Digify</h1>
    <p>Smart Digital Library System</p>
    <a href="buku.php" class="btn btn-pink btn-lg mt-3">Masuk ke Sistem</a>
</div>

</body>
</html>