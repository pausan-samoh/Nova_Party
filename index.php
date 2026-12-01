<?php include 'components/header.php'; ?>

<head>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        .confade-up {
            opacity: 1;
        }

        .fade-up {
            opacity: 1;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 1;
                transform: translateY(60%);
            }

            100% {
                opacity: 1;
                transform: none;
            }
        }

        .text-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(to top, rgb(89, 27, 139), rgba(107, 33, 168, 0.75), rgba(107, 33, 168, 0.5), rgba(107, 33, 168, 0));
            color: white;
            text-align: center;
            padding: 45px 15px 30px 15px;
            font-size: 25px;
            font-weight: bold;
            -webkit-text-stroke: 1px black;
            transition: 0.5s;
        }

        .text-overlay:hover {
            background: linear-gradient(to top, rgb(72, 22, 114), rgba(90, 27, 141, 0.75), rgba(97, 30, 151, 0.5), rgba(107, 33, 168, 0));
            padding-top: 75px;
            font-size: 27px;
        }

        @media (min-width: 40rem) {
            .text-overlay {
                font-size: 20px;
                padding: 30px 10px 20px 10px;
            }

            .text-overlay:hover {
                padding-top: 50px;
                font-size: 22px;
            }

            .confade-up {
                opacity: 1;
                animation: fadeInUp 1.5s ease-out forwards;
            }
            .fade-up {
                opacity: 0;
                animation: fadeInUp 1.75s ease-in-out forwards;
                animation-delay: 0.25s;
            }
        }

        @media (min-width: 48rem) {
            .text-overlay {
                font-size: 25px;
                padding: 30px 10px 20px 10px;
            }

            .text-overlay:hover {
                font-size: 27px;
            }

            .confade-up {
                opacity: 1;
                animation: fadeInUp 1.5s ease-out forwards;
            }

            .fade-up {
                opacity: 0;
                animation: fadeInUp 1.75s ease-in-out forwards;
                animation-delay: 0.25s;
            }
        }
    </style>
</head>

<body>
    <div class="confade-up">
    <div class="bg-gray-200 bg-opacity-50 flex justify-center items-center mt-120 rounded-xl xl:mb-20 mr-0 ml-0 xl:mr-20 xl:ml-20">
        <div class="container mt-10 lg:mt-12 xl:mt-15 mr-5 ml-5 xl:mr-40 xl:ml-40 pb-20">
            <div class="text-center">
                <p class="text-3xl lg:text-4xl xl:text-5xl font-semibold text-center pb-2 xl:pb-4 cursor-default">Welcome To NOVA Party</p>
                <p class="text-2xl lg:text-2xl xl:text-3xl font-semibold text-center pb-6 xl:pb-10 cursor-default">ยินดีต้อนรับสู่ NOVA Party</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 xl:grid-cols-3 gap-10 xl:gap-30 p-4">
                <a href="introduceMB.php">
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105">
                            <img src="img/2.png"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    Introduce Members
                                </h2>
                                <p>
                                    แนะนำสมาชิกทุกท่าน
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="policyOU.php">
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105">
                            <img src="img/1.png"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    Policy Of Us
                                </h2>
                                <p>
                                    นโยบายของเรา
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="https://wu-plus.site/" target="_blank">
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105">
                            <img src="img/3.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    Walailak Plus
                                </h2>
                                <p>
                                    วลัยลักษณ์พลัส
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    </div>

    <?php include 'components/footer.php'; ?>

</body>

</html>