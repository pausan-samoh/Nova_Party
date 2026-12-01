<?php include 'components/header.php'; ?>
<head>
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
            padding: 45px 15px 30px 15px;
            font-size: 20px;
            font-weight: bold;
            -webkit-text-stroke: 1px black;
            transition: 0.5s;
        }

        .text-overlay:hover {
            background: linear-gradient(to top, rgb(72, 22, 114), rgba(90, 27, 141, 0.75), rgba(97, 30, 151, 0.5), rgba(107, 33, 168, 0));
            padding-bottom: 45px;
        }

        .text-overlay h2 {
            color: white;
            font-size: 22px;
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
        }
    </style>
</head>

<body>
<div class="confade-up">
    <div class="bg-gray-200 bg-opacity-50 flex justify-center items-center mt-120 lg:mr-20 lg:ml-20 xl:mr-30 xl:ml-30 rounded-xl mb-20">
        <div class="container mt-10 lg:mt-20 mr-5 ml-5 lg:mr-10 lg:ml-10 pb-20">
            <div class="text-center">
                <p class="text-3xl lg:text-5xl font-semibold text-center pb-1 lg:pb-4">Policy Of Us</p>
                <p class="text-1xl lg:text-3xl font-semibold text-center pb-6 lg:pb-10">นโยบายของเรา</p>
                <div>
                <p class="text-1xl lg:text-2xl font-semibold text-left pb-2">N = Network เครือข่ายความสัมพันธ์</p>
                <p class="text-1xl text-left pb-2">
                    1. ส่งเสริมกิจกรรมของนักศึกษา ผ่านการแสดงความคิดเห็นช่องทาง เว็บไซต์ วลัยลักพลัส (ไม่ยืนยันตัวตนของผู้
                    แสดงความคิดเห็นหรือแสดงปัญหาที่เกิดขึ้น) และเชื่อมโยงเครือข่ายของผู้นำนักศึกษา องค์การนักศึกษาต่างๆ
                    เพื่อประโยชน์สูงสุดของนักศึกษา
                </p>
                <p class="text-1xl text-left indent-10 pb-2">
                    1.1 นักศึกษา ชมรม สโมสรนักศึกษา รวมไปถึงบุคลากรทางการศึกษา สามารถถ่ายรูปแจ้งปัญหาที่พบ
                    เห็นในมหาวิทยาลัย ทางพรรคจะเป็นตัวกลางประสานงานปัญหาที่เกิดขึ้นไปยังผู้รับผิดชอบ เพื่อแก้ไขปัญหาที่
                    เกิดขึ้น เช่น การถ่ายรูปพัดลมสาธารณะใช้งานไม่ได้ ระบุสถานที่ และรายละเอียด 
                </p>      
                <p class="text-1xl text-left indent-10 pb-2">
                    * สิ่งที่นักศึกษารายงานปัญหาที่เกิดขึ้น ทางพรรคจะไม่ปิดเผยข้อมูลของผู้รายงาน
                </p>     
                <p class="text-1xl text-left indent-10 pb-5">
                    1.2 เพื่อต่อยอดกิจกรรมที่เกิดขึ้นเป็นสิ่งที่นักศึกษา ชมรม สโมสรนักศึกษา รวมไปถึงองค์กรใน
                    มหาวิทยาลัย ได้เสนอแนวทางในการจัดกิจกรรมร่วมกัน เช่น นักศึกษาที่สนใจกิจกรรมทางองค์การบริหาร 
                    สามารถเข้าสู่เว็บไซต์ แสดงความคิดเห็นสิ่งที่อยากเห็นในกิจกรรมนั้นๆ ทั้งการแสดง ธีมของกิจกรรม รวมไปถึง
                    เกณฑ์การตัดสิน
                </p>
                <p class="text-1xl lg:text-2xl font-semibold text-left pb-2">O = Opportunity ขยายการเข้าถึงโอกาส</p>
                <p class="text-1xl text-left pb-2">
                    2. เพื่อส่งเสริมนักศึกษาทางด้าน กิจกรรม วิชาการ ความสามารถทั้งพรแสวงและพรสวรรค์ รวมไปถึงสุขภาวะ
                    ด้านเศษฐกิจของนักศึกษา ขยายโอกาสของนักศึกษาในทุกมิติ
                </p>
                <p class="text-1xl text-left indent-10 pb-2">
                    2.1 จัดทำตลาดนัดนักศึกษา บริเวณลานไทร เพื่อให้นักศึกษามีรายได้ระหว่างเรียน โดยการจัดตั้งตลาด
                    ทุกๆวันเสาร์แรกของเดือน
                </p>
                <p class="text-1xl text-left indent-10 pb-2">
                    2.2 ต่อยอดตลาดนัดจันทร์ประดู่ โดยการขยายพื้นที่ของตลาด และจัดหาพื้นที่รับประธานอาหารสร้าง
                    บรรยากาศจากเสียงเพลงให้กับนักศึกษา เช่น บริการที่นั่งแคมป์ปิ้ง เป็นต้น
                </p>
                <p class="text-1xl text-left indent-10 pb-2">
                    2.3 ส่งเสริมกิจกรรมทางด้านศิลปะ นาฏศิลป์ ดนตรี กีฬา ที่ให้นักศึกษาได้แสดงศักยภาพ โดยการจัดหา
                    รายการแข่งขันจากหน่วยงานภายนอกให้กับนักศึกษา ชมรม สโมสรนักศึกษาที่มีความสนใจ เช่น จัดหาการแข่งขัน
                    ทางด้านดนตรี การแข่งขันทางด้านนาฏศิลป์ เป็นต้น
                </p>
                <p class="text-1xl text-left indent-10 pb-2">
                    2.4 ผลักดันให้กิจกรรมที่มีอยู่ มีความหลากหลายมากขึ้น
                </p>
                <p class="text-1xl text-left indent-20 pb-2">
                    2.4.1 ต่อยอดการแข่งขันกีฬาภายใน ให้มีการแข่งขันรายการ E-Sports (อีสปอร์ต) เพื่อส่งเสริมทักษะ
                    การสื่อสารและสร้างทักษะการทำงานกันเป็นทีม
                </p>
                <p class="text-1xl text-left indent-20 pb-5">
                    2.4.2 ผลักดันให้กิจกรรมดาวเดือนปรับเกณฑ์การประกวดให้เน้นการแสดงความสามารถทักษะและ
                    ความคิดสร้างสรรค์ไปพร้อมกับความสวยงาม
                </p>
                <p class="text-1xl lg:text-2xl font-semibold text-left pb-2">
                    V = Vision ผลักดันวิสัยทัศน์ใหม่ๆ
                </p>
                <p class="text-1xl text-left indent-10 pb-2">
                    3. ผลักดันให้วลัยลักษณ์เป็นหลักในถิ่นในด้านวิชาการ ผ่านการจัดการแข่งขัน Walailak academic 
                    competitions โดยการจัดการแข่งขันร่วมกับสำนักวิชาต่างๆเช่น
                </p>
                <p class="text-1xl text-left indent-20 pb-2">
                    3.1 จัดวันวลัยลักษณ์ competition 19 สำนักวิชาและวิทยาลัย เพื่อให้วลัยลักษณ์ เป็นที่รู้จักในด้าน
                    วิชาการ
                </p>
                <p class="text-1xl text-left indent-20 pb-5">
                    3.2 ผลักดันให้วลัยลักษณ์เป็นพื้นที่ในการเรียนรู้ของเด็กๆหรือชุมชนรายล้อมมหาวิทยาลัย เช่น พรรคจะ
                    เป็นส่วนหนึ่งในการขับเคลื่อน ช่วยเหลือ และส่งเสริมชุมชนเป็นหลักในถิ่น นำถิ่นเป็นเลิศสู่สากล
                </p>
                <p class="text-1xl lg:text-2xl font-semibold text-left pb-2">
                    A = Action เน้นการกระทำจริง และจับต้องได้
                </p>
                <p class="text-1xl text-left indent-10 pb-20">
                    เราจะปฏิบัติตามนโยบายที่ได้กล่าวมา เพื่อประโยชน์แก่ตัวมหาวิทยาลัย นักศึกษาและสังคม เพราะหน้าที่ของ
                    เราคือการทำงานให้กับส่วนรวมเป็นหัวใจหลักในการให้นักศึกษาได้รับประโยชน์ ทางด้านต่างๆครบ เป็นทั้งคนดี 
                    คนเก่ง และที่สำคัญ คือ มีความสุข
                </p>
                <div class="flex justify-center">
                    <img src="img/logo.png" alt="NOVA Party Logo" class="h-60 w-60">
                </div>
            </div>
        </div>
    </div>
</div>

        <?php include 'components/footer.php'; ?>
  
</body>
