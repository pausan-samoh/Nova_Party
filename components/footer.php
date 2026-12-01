<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        footer {
        font-family: "Sarabun", serif;
        font-weight: 400;
        font-style: normal;
        background-color: #222;
        /* พื้นหลังสีเข้ม */
        color: #fff;
        /* ตัวอักษรสีขาว */
        text-align: center;
        padding: 20px 0;
        bottom: 0;
        width: 100%;
        }

        .footer-content {
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
        }

        .footer-content p {
        margin: 0;
        font-size: 16px;
        }

        .socials {
        list-style: none;
        padding: 0;
        margin: 10px 0 0;
        display: flex;
        justify-content: center;
        gap: 15px;
        }

        .socials li {
        display: inline-block;
        }

        .socials a {
        text-decoration: none;
        color: #fff;
        font-size: 20px;
        transition: 0.3s ease-in-out;
        }

        .socials a:hover {
        color: #00aced;
        /* เปลี่ยนสีเมื่อโฮเวอร์ */
        }

        /* เพิ่มไอคอนให้ดูดีขึ้น */
        .socials i {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.2);
        transition: background 0.3s ease-in-out;
        }

        .socials i:hover {
        background-color: rgba(255, 255, 255, 0.4);
        }
    </style>
</head>

<body>
    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> NOVA Party. All rights reserved.</p>
            <ul class="socials">
                <li><a href="https://www.facebook.com/profile.php?id=61572565559870" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
                <li><a href="https://www.instagram.com/novaparty.official/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
            </ul>
        </div>
    </footer>
</body>
