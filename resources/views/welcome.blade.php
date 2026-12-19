<!DOCTYPE html>
<html lang="th">
    <head>
        <meta charset="UTF-8">
        <title>Worhshop</title>
        <link rel="stylesheet" href="css/mycss.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
        <style>
            h1{
                color: rgb(255, 255, 255);
            }

            body {
                display: flex;
                flex-direction: column;
                justify-content: center; /* จัดกึ่งกลางแนวนอน (ซ้าย-ขวา) */
                align-items: center;     /* จัดกึ่งกลางแนวตั้ง (บน-ล่าง) */
                min-height: 100vh;       /* ให้ความสูงเต็มหน้าจอ 100% */
                margin: 0;
                font-family: "Archivo Black", sans-serif;
                background-color: rgb(211, 23, 111);

            }

            .form-row {
                margin-bottom: 8px;
            }
            label {
                display: inline-block;
                width: 200px; 
                font-family: "Archivo Black" , sans-serif;
            }
            .container{
                padding: 30px;
                border: 1px solid #ccc;  /* ใส่เส้นกรอบบาง ๆ รอบฟอร์ม (ลบออกได้ถ้าไม่ต้องการ) */
                border-radius: 10px;
                background-color: rgb(255, 255, 255);
            }
            .form-row-button {
                margin-top: 20px;
            }
            .form-row-button input[type="submit"] {
                margin-left: 10px;
                background-color: rgb(211, 23, 111); /* สีพื้นหลังปุ่ม (สีชมพู) */
                color: rgb(255, 255, 255);           /* สีตัวอักษร (ใช้ color ไม่ใช่ font-color) */
                border: none;                        /* เอาเส้นขอบสีดำเดิมออก */
                border-radius: 20px;                 /* ทำให้ปุ่มโค้งมน (เลขยิ่งเยอะยิ่งมน) */
                padding: 8px 20px;                   /* ขยายขนาดปุ่มให้ดูอ้วนขึ้น (บน-ล่าง 8px, ซ้าย-ขวา 20px) */
                cursor: pointer;
            }
            .form-row-button input[type="reset"] {
                margin-right: 5px;
                background-color: rgb(255, 255, 255); /* สีพื้นหลังปุ่ม (สีชมพู) */
                color: rgb(0, 0, 0);           /* สีตัวอักษร (ใช้ color ไม่ใช่ font-color) */
                border-radius: 20px;                 /* ทำให้ปุ่มโค้งมน (เลขยิ่งเยอะยิ่งมน) */
                padding: 8px 20px;                   /* ขยายขนาดปุ่มให้ดูอ้วนขึ้น (บน-ล่าง 8px, ซ้าย-ขวา 20px) */
                cursor: pointer;
            }

        
        </style>
    <head>

    <body>
        <h1>Workshop #HTML - FORM</h1>
        <div class="container">
            <form>
            <div class="form-row">
                <label>ชื่อ</label>
                <input type="text" name="name">
            </div>
            
            <div class="form-row">
                <label>นามสกุล</label>
                <input type="text" name="surname">
            </div>

            <div class="form-row">
                <label>วัน/เดือน/ปี</label>
                <input type="date" name="ิbirthdate">
            </div>

            <div class="form-row">
                <label>อายุ</label>
                <input type="number" name="age">
            </div>

            <div class="form-row">
                <label>เพศ</label>
                <input type="radio" name="gender" value="ชาย"> ชาย
                <input type="radio" name="gender" value="หญิง"> หญิง
            </div>

            <div class="form-row">
                <label>รูป</label>
                <input type="file" name="image">
            </div>

            <div class="form-row">
                <label>ที่อยู่</label>
                <textarea name="address"></textarea>
            </div>

            <div class="form-row">
                <label>สีที่ชอบ</label>
                <select name="color">
                    <option value="แดง">แดง</option>
                    <option value="เขียว">เขียว</option>
                    <option value="น้ำเงิน">น้ำเงิน</option>
                </select>
            </div>

            <div class="form-row">
                <label>แนวดพลงที่ชอบ</label>
                <input type="radio" name="music[]" value="เพื่อชีวิต"> เพื่อชีวิต
                <input type="radio" name="music[]" value="ลูกทุ่ง"> ลูกทุ่ง
                <input type="radio" name="music[]" value="อื่นๆ"> อื่นๆ
            </div>
            
            <div class="form-row-checkbox">
                <input type="checkbox" name="agree" value="ยินยอมให้เก็บข้อมูลส่วนตัว"> ยินยอมให้เก็บข้อมูลส่วนตัว
            </div>

            <div class="form-row-button">
                <input type="reset" value="reset"> 
                <input type="submit" value="submit" style="margin-left: 350px;">
            </div>
        </form>

        </div>

    <body>
</html> 