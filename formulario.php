<?php
// Incluir las clases necesarias de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Asegúrate de que el archivo 'PHPMailer/Exception.php' esté en la ruta correcta
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Configuración de la conexión SMTP
    $mail->SMTPDebug = 2;
    $mail->isSMTP();
    $mail->Host = 'mail.lilyramos.com.pe';  // Cambia esto por tu servidor SMTP
    $mail->SMTPAuth = true;
    $mail->Username = 'coach@lilyramos.com.pe';  // Tu correo de SMTP
    $mail->Password = 'EMPODERATE123456';  // La contraseña de tu correo
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    // Receptor del correo (el correo de Lily)
    $mail->setFrom('coach@lilyramos.com.pe', 'EMPODERATE');
    $mail->addAddress('coach@lilyramos.com.pe');  // El correo de Lily

    // Contenido del correo
    $mail->isHTML(true);
    $mail->Subject = 'Nuevo Mensaje desde el Formulario de Contacto';
    $mail->Body = '
        <h1>Nuevo Mensaje</h1>
        <p><strong>Nombre:</strong> ' . htmlspecialchars($_POST['nombre']) . '</p>
        <p><strong>Apellido:</strong> ' . htmlspecialchars($_POST['apellido']) . '</p>
        <p><strong>Correo:</strong> ' . htmlspecialchars($_POST['email']) . '</p>
        <p><strong>Telefono:</strong> ' . htmlspecialchars($_POST['telefono']) . '</p>
        <p><strong>Mensaje:</strong> ' . nl2br(htmlspecialchars($_POST['mensaje'])) . '</p>
    ';

    // Enviar el correo
    $mail->send();
    header('Location: index.php#contact');
    exit;
} catch (Exception $e) {
    echo "Hubo un error al enviar el mensaje. Error: {$mail->ErrorInfo}";
}
?>