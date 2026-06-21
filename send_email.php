<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

require 'vendor/autoload.php'; // Подключаем автозагрузчик Composer

// Загрузка переменных окружения из .env файла
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }

    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $message = sanitize_input($_POST['message']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Некорректный email.";
        exit;
    }

    if (empty($name) || empty($phone) || empty($message)) {
        echo "Все поля обязательны для заполнения.";
        exit;
    }

    $pattern = "/(content-type|bcc:|cc:|to:)/i";
    if (preg_match($pattern, $email) || preg_match($pattern, $name) || preg_match($pattern, $message)) {
        echo "Недопустимые символы в форме.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();                                            // Отправка через SMTP
        $mail->Host       = 'smtp.mail.ru';                         // SMTP сервер
        $mail->SMTPAuth   = true;                                   // Включение аутентификации SMTP
        $mail->Username   = 'gorohova.av@mail.ru';                  // SMTP логин
        $mail->Password   = 'Mama1307';                 // SMTP пароль из переменной окружения
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            // Включение шифрования SSL
        $mail->Port       = 465;                                    // TCP порт для подключения

        $mail->setFrom('gorohova.av@mail.ru', 'Contact Form');      // От кого (используем вашу почту)
        $mail->addAddress('gorohova.av@mail.ru');                   // Добавление адресата (ваш почтовый ящик)

        $mail->isHTML(false);                                       // Отправка в текстовом формате
        $mail->Subject = "Contact Form Submission from $name";      // Тема письма
        $mail->Body    = "Имя: $name\nEmail: $email\nТелефон: $phone\n\nСообщение:\n$message"; // Тело письма

        $mail->send();
        header("Location: index.php?status=success");
        exit;
    } catch (Exception $e) {
        // Вывод подробного сообщения об ошибке
        echo "Ошибка при отправке письма: {$mail->ErrorInfo}";
    }
} else {
    echo "Неправильный метод.";
}
?>