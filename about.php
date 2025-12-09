<?php
$students = [
    ['title' => "ชนาธิป เปรมใจ", 'studentnumber' => "6630202139"],
    ['title' => "ชิษณุพงศ์ เพ็ชรรื่น", 'studentnumber' => "6630202155"],
    ['title' => "นรากร เหล่าศรีไชย", 'studentnumber' => "6630202392"],
    ['title' => "ภูธเนศ ภูษณะภิบาลคุปต์", 'studentnumber' => "6630202619"],
    ['title' => "ธิติสรณ์ วีระพงศ์พร", 'studentnumber' => "6630202368"]
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include('menu.php'); ?>
    <title>Member</title>
    <style>
        body {
            margin-top: 180px; /* เพิ่มระยะห่างด้านบน */
        }
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
            font-size: 24px;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
            margin-top: 50px;
            font-size: 40px; /* ขยายขนาดตัวอักษรหัวข้อ */
        }
    </style>
</head>
<body>
    <h2 style="text-align: center; margin-top: 50px;">Member</h2>
    <table>
        <tr>
            <th>ชื่อ-นามสกุล</th>
            <th>รหัสนักศึกษา</th>
        </tr>
        <?php foreach ($students as $student) : ?>
        <tr>
            <td><?php echo htmlspecialchars($student['title']); ?></td>
            <td><?php echo htmlspecialchars($student['studentnumber']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
