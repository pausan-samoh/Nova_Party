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
                transform: translateY(30%);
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
            padding: 45px 8px 30px 8px;
            font-size: 11px;
            font-weight: bold;
            transition: 0.5s;
        }

        .text-overlay:hover {
            background: linear-gradient(to top, rgb(72, 22, 114), rgba(90, 27, 141, 0.75), rgba(97, 30, 151, 0.5), rgba(107, 33, 168, 0));
            padding-bottom: 45px;
        }

        .text-overlay h2 {
            color: white;
            font-size: 13px;
            font-weight: bold;
            -webkit-text-stroke: 0.5px tomato;
            transition: 0.5s;
        }

        @media (min-width: 48rem) {
            .confade-up {
                opacity: 1;
                animation: fadeInUp 1.5s ease-out forwards;
            }
            .fade-up {
                opacity: 0;
                animation: fadeInUp 1.75s ease-in-out forwards;
                animation-delay: 0.25s;
            }
            .text-overlay {
                font-size: 20px;
                padding: 45px 15px 30px 15px;
                -webkit-text-stroke: 1px black;
            }

            .text-overlay h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="confade-up">
    <div class="bg-gray-200 bg-opacity-50 flex justify-center items-center mt-120 xl:mr-20 xl:ml-20 rounded-xl xl:mb-20">
        <div class="container mt-10 lg:mt-12 xl:mt-15 mr-5 ml-5 xl:mr-20 xl:ml-20 pb-20">
            <div class="text-center">
                <p class="text-3xl lg:text-5xl xl:text-5xl font-semibold text-center pb-2 xl:pb-4">Introduce Member</p>
                <p class="text-1xl lg:text-2xl xl:text-3xl font-semibold text-center pb-6 xl:pb-10">แนะนำสมาชิกทุกท่าน</p>
            </div>
            <div class="grid grid-cols-2 gap-2 lg:grid-cols-4 xl:grid-cols-4 xl:gap-10 p-4">
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/12.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายวิษณุ หมัดพวงศ์
                                </h2>
                                <p>
                                    นายกองค์การบริหาร
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/13.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายสรชัช ช่างเหล็ก
                                </h2>
                                <p>
                                    อุปนายกองค์การบริหารคนที่ ๑
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/14.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายภูมิรพี หัสภาค
                                </h2>
                                <p>
                                    อุปนายกองค์การบริหารคนที่ ๒
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/15.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวเขมจิรา ศรีเทพ
                                </h2>
                                <p>
                                    เหรัญญิก
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/16.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวณัฐชยา ชูจักร
                                </h2>
                                <p>
                                    เลขานุการ
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/17.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวจิราภรณ์ เจ๊ะหล้อ
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการวิชาการ
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/18.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวกนิษฐา จันทร์ประสิทธิ์
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการศิลปะและวัฒนธรรม
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/19.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายบารมี บุณวรรณโณ
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการพัฒนาและส่งเสริมวินัยนักศึกษา
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/20.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวกนกพร ทองรัก
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการพัฒนาสังคมและบำเพ็ญประโยชน์
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/21.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวพลอยชมพู คงชัยศรี
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการนักศึกษาสัมพันธ์และที่พักนักศึกษา
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/22.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายธงชัย เกตุแป้น
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการกีฬานันทนาการและพัฒนาบุคลิคภาพ
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/23.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายภานุมาศ ศรีรัตน์
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการสวัสดิการและโภชนาการ
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/24.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวลัลล์ลลิล กองเอียด
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการนิติการ
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/25.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายเพาซัน สาเม๊าะ
                                </h2>
                                <p>
                                    ประธานคณะอนุกรรมการ Information Technology
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/26.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวอมรรัตน์ วงษ์สิม
                                </h2>
                                <p>
                                    ประธานอนุกรรมการประสานงานชมรมและสโมสร
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/27.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายภาสกร คีรีรักษ
                                </h2>
                                <p>
                                    ประธานอนุกรรมการสื่อสารสนเทศและคอนเทนต์
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/28.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวปนัดดา แก้วดวงงาม
                                </h2>
                                <p>
                                    กรรมการฝ่ายพิธีการและการดำเนินงาน
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/29.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายอนุภัทร สารบูรณ์
                                </h2>
                                <p>
                                    กรรมการฝ่ายวิเทศสัมพันธ์สากล
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/30.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวชนากานต์ ติกบริพัตร
                                </h2>
                                <p>
                                    กรรมการฝ่ายวิเทศสัมพันธ์สากล
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/31.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาววรรณฤดี วรรณทอง
                                </h2>
                                <p>
                                    กรรมการฝ่ายนิติการ
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/32.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายฮาซูวัน ขวัญ
                                </h2>
                                <p>
                                    กรรมการฝ่าย Information Technology
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/33.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นายแวอีซอมุดดีน แวนาแว
                                </h2>
                                <p>
                                    กรรมการฝ่าย Information Technology
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/34.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวชฎาทิพย์ เศษคง
                                </h2>
                                <p>
                                    กรรมการฝ่ายประสานงานชมรมและสโมสร
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                    <div class="fade-up">
                        <div class="bg-purple-800 rounded-sm relative inline-block hover:shadow-xl transition duration-500 transform hover:-translate-y-1 hover:scale-105 cursor-default">
                            <img src="img/MB/35.jpg"
                                alt="Placeholder Image" class="rounded-sm block">
                            <div class="text-overlay">
                                <h2>
                                    นางสาวสกาวรัตน์ โคตรสาล
                                </h2>
                                <p>
                                    กรรมการฝ่ายนักศึกษาสัมพันธ์และที่พักนักศึกษา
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