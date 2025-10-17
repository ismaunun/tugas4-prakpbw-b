<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - LaraPress</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f3f8ff; /* pastel biru muda */
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 60px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.05);
        }

        h1 {
            color: #ff88b7; /* pastel pink */
            margin-bottom: 20px;
            text-align: center;
        }

        p {
            line-height: 1.8;
            margin-bottom: 20px;
            color: #555;
        }

        ul {
            padding-left: 20px;
            margin-top: -10px;
            color: #444;
        }

        li {
            margin-bottom: 10px;
        }

        nav {
            margin-top: 30px;
            text-align: center;
        }

        nav a {
            display: inline-block;
            color: #5c9eff;
            text-decoration: none;
            margin: 0 12px;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #777;
        }

        hr {
            margin: 40px 0;
            border: none;
            border-top: 1px solid #e0e0e0;
        }

        @media (max-width: 600px) {
            .container {
                margin: 30px 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Tentang LaraPress</h1>

        <p>
            <strong>LaraPress</strong> adalah sebuah proyek blog sederhana yang dibuat 
            untuk mempelajari dasar-dasar framework <strong>Laravel 12</strong>.  
            Proyek ini bertujuan untuk membantu pemula memahami bagaimana membuat 
            aplikasi web sederhana menggunakan Laravel, mulai dari routing, view, hingga form handling.
        </p>

        <p>
            Melalui LaraPress, diharapkan kamu dapat memahami konsep dasar seperti:
        </p>
        <ul>
            <li>Struktur folder Laravel</li>
            <li>Blade templating engine</li>
            <li>Routing dan controller</li>
            <li>Pengelolaan form dan validasi</li>
        </ul>

        <hr>

        <nav>
            <a href="/">🏠 Halaman Utama</a>
            <a href="/kontak">📞 Hubungi Kami</a>
        </nav>

        <footer>
            <p>© 2025 LaraPress. Semua hak cipta dilindungi.</p>
        </footer>
    </div>

</body>
</html>
