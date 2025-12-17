<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>คำนวณ BMI</title>
</head>
<body>

<h2>ระบบคำนวณ BMI</h2>

<form action="result.php" method="post">
    ชื่อ - สกุล : 
    <input type="text" name="name" required><br><br>

    วันเกิด :
    <input type="date" name="birth" required><br><br>

    น้ำหนัก (กก.) :
    <input type="number" name="weight" step="0.1" required><br><br>

    ส่วนสูง (ซม.) :
    <input type="number" name="height" required><br><br>

    <input type="submit" value="Submit">
    <input type="reset" value="Clear">
</form>

</body>
</html>
