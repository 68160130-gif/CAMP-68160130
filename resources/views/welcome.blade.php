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
                color: rgb(211, 23, 111);
            }

            body {
                display: flex;
                justify-content: center; /* จัดกึ่งกลางแนวนอน (ซ้าย-ขวา) */
                align-items: center;     /* จัดกึ่งกลางแนวตั้ง (บน-ล่าง) */
                min-height: 100vh;       /* ให้ความสูงเต็มหน้าจอ 100% */
                margin: 0;
                font-family: "Archivo Black", sans-serif;

            }

            .form-row {
                margin-bottom: 8px;
            }
            label {
               display: inline-block;
            width: 200px; 
            font-weight: bold;
            }
            .container{
                padding: 20px;
                border: 1px solid #ccc;  /* ใส่เส้นกรอบบาง ๆ รอบฟอร์ม (ลบออกได้ถ้าไม่ต้องการ) */
                border-radius: 10px;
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
            
            <div class="form-row">
                <input type="checkbox" name="agree" value="ยินยอมให้เก็บข้อมูลส่วนตัว"> ยินยอมให้เก็บข้อมูลส่วนตัว
            </div>

            <div class="form-row">
                <input type="reset" value="reset"> 
                <input type="submit" value="submit" style="margin-left: 200px;">
            </div>
        </form>

        </div>

    <body>
</html> 