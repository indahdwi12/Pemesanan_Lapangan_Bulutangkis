<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pemesanan Lapangan Bulutangkis</title>

    <style>
        body {
            background: linear-gradient(to bottom right, #1e824c, #2574a9);
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            padding: 30px 0;
        }

        .header h1 {
            font-size: 38px;
            font-weight: bold;
            margin: 0;
        }

        .content {
            padding: 20px 40px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Sistem Pemesanan Lapangan Bulutangkis</h1>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>
</html>
