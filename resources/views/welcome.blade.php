<!DOCTYPE html>
<html>

<head>
    <title>Ahmad Aziz Wira Widodo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top, #0f2027, #203a43, #2c5364);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .card {
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 35px;
            width: 320px;
            text-align: center;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: fadeIn 1s ease;
        }

        /* FOTO PROFIL */
        .avatar img {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #00f5d4;
            box-shadow: 0 0 15px #00f5d4;
            transition: 0.3s;
        }

        .avatar img:hover {
            transform: scale(1.1);
        }

        h1 {
            margin: 10px 0;
            font-size: 20px;
        }

        .info {
            text-align: left;
            margin-top: 20px;
        }

        .info p {
            margin: 10px 0;
            font-size: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 5px;
        }

        .label {
            color: #00f5d4;
            font-weight: bold;
        }

        .value {
            float: right;
        }

        .social {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 18px;
            transition: 0.3s;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.1);
        }

        .social a:hover {
            background: #00f5d4;
            color: black;
            transform: scale(1.2);
            box-shadow: 0 0 15px #00f5d4;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #aaa;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="card">

        <!-- FOTO PROFIL -->
        <div class="avatar">
            <img src="foto_profile.jpg"
                alt="Profile">
        </div>

        <h1>Ahmad Aziz Wira Widodo</h1>

        <div class="info">
            <p><span class="label">NIM</span> <span class="value">102062400112</span></p>
            <p><span class="label">Kelas</span> <span class="value">IS0703</span></p>
            <p><span class="label">Status</span> <span class="value">Mahasiswa Aktif</span></p>
        </div>

        <div class="social">
            <a href="https://www.instagram.com/wirraa.wdd/" target="_blank">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://github.com/AzizWira" target="_blank">
                <i class="fab fa-github"></i>
            </a>
            <a href="https://wa.me/6289650484363" target="_blank">
                <i class="fab fa-whatsapp"></i>
            </a>
        </div>

        <div class="footer">
            🚀 Tugas 2 IAE
        </div>

    </div>

</body>

</html>