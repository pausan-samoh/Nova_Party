<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/logo.png" type="image/png">
    <title>NOVA Party</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .textheader {
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: 0.75s;
        }

        .textheader:hover {
            color: #fff;
            font-size: 18px;
            text-shadow: 0 0 8px #fff;
        }
        
        nav {
            opacity: 0;
            animation: slideDown 1s ease-out forwards;
            z-index: 1000;
        }

        nav ul {
            display: none;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 1;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .banner-container {
            width: 100%;
            height: 600px;
            background-image: url('BG.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: 0;
            overflow: hidden;
            z-index: -1;
            opacity: 0;
            animation: fadeIn 2s ease-in-out forwards;
        }
        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        .banner-container img {
            animation: fadeIn 1s ease-in-out forwards;
            filter: drop-shadow(0 0 10px #000);
        }

        @media (min-width: 48rem) {
            nav ul {
                display: flex;
            }
        }

    </style>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body>
    <nav class="bg-gray-900 border-b-4 border-purple-500 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-white text-lg font-bold">
                <a href="index.php">
                    <img src="./img/logo.png" alt="NOVA Party Logo" class="h-10 w-10 inline">
                    <p class="inline">NOVA Party</p>
                </a>
            </div>
            <div>
                <ul class="flex space-x-4">
                    <li><a href="index.php" class="textheader opacity-0">Home</a></li>
                    <li><a href="introduceMB.php" class="textheader">Introduce Member</a></li>
                    <li><a href="policyOU.php" class="textheader">Policy Of Us</a></li>
                    <li><a href="https://wu-plus.site/" target="_blank" class="textheader">Wu Plus</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="banner-container">
        <img src="./img/logo.png" alt="NOVA Party Logo" class="h-70 w-70">
    </div>
</body>