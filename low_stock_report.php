<?php
// ใช้ autoload ของ Composer
require 'vendor/autoload.php';
require 'Chi_conn.php'; // ไฟล์เชื่อมต่อฐานข้อมูล

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ค้นหาสินค้าที่มีสต็อกต่ำกว่า 10 ชิ้น
$low_stock_threshold = 10;
$sql = "SELECT * FROM Chisanupong_Pro WHERE C_StockQuantity < $low_stock_threshold";
$result = mysqli_query($conn, $sql);

// ตรวจสอบว่ามีสินค้าที่สต็อกต่ำหรือไม่
if (mysqli_num_rows($result) > 0) {
    // สร้างไฟล์ PDF
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 12);
    
    $pdf->Write(0, ' Low Stock Report');
    $pdf->Ln(10);

    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->Write(0, "Product ID: " . $row['C_ProID']);
        $pdf->Ln(8);
        $pdf->Write(0, "Product Name: " . $row['C_ProName']);
        $pdf->Ln(8);
        $pdf->Write(0, "Stock Remaining: " . $row['C_StockQuantity']);
        $pdf->Ln(10);
    }

    // ตั้งชื่อไฟล์ PDF
    $pdf_file = __DIR__ . '/low_stock_report.pdf';
    $pdf->Output($pdf_file, 'F'); // บันทึกไฟล์

    // ส่งอีเมลแจ้งเตือน
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'mailtestforproject11@gmail.com';  // เปลี่ยนเป็นอีเมลของคุณ
        $mail->Password = 'wgmx dxqx ftql mahb';  // ใช้ App Password จาก Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('mailtestforproject11@gmail.com', 'Inventory System');
        $mail->addAddress('chisanupongphetruen@gmail.com');

        // แนบไฟล์ PDF
        $mail->addAttachment($pdf_file);  

        $mail->isHTML(true);
        $mail->Subject = '⚠️ Low Stock Alert!';
        $mail->Body = '<h3>The following products are running low on stock.</h3><p>See the attached PDF report for details.</p>';

        $mail->send();
        echo 'Email sent successfully!';
        header('Location: editpro.php');
        exit();
    } catch (Exception $e) {
        echo "Email could not be sent. Error: {$mail->ErrorInfo}";
    }
} else {
    echo "No low stock products.";
}
?>
