<?php
// contacts.php
session_start();
require_once 'config/db.php';

$msg_sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($link, trim($_POST['name']));
    $email = mysqli_real_escape_string($link, trim($_POST['email']));
    $subject = mysqli_real_escape_string($link, trim($_POST['subject']));
    $message = mysqli_real_escape_string($link, trim($_POST['message']));
    
    $insert = "INSERT INTO messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    if (mysqli_query($link, $insert)) {
        $msg_sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - Chef Chop</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1 class="section-title">Контакты</h1>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                <div style="background: white; border-radius: 20px; padding: 30px;">
                    <h3><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M162-120q-18 0-30-12t-12-30v-162q0-13 9-23.5t23-14.5l138-28q14-2 28.5 2.5T342-374l94 94q38-22 72-48.5t65-57.5q33-32 60.5-66.5T681-524l-97-98q-8-8-11-19t-1-27l26-140q2-13 13-22.5t25-9.5h162q18 0 30 12t12 30q0 125-54.5 247T631-329Q531-229 409-174.5T162-120Zm556-480q17-39 26-79t14-81h-88l-18 94 66 66ZM360-244l-66-66-94 20v88q41-3 81-14t79-28Zm358-356ZM360-244Z"/></svg>Свяжитесь с нами</h3>
                    <p><strong>Телефон:</strong> +7 (800) 555-35-35</p>
                    <p><strong>Email:</strong> info@shefchop.com</p>
                    <p><strong>Адрес:</strong> г. Москва, ул. Поварская, д. 7</p>
                    <p><strong>Режим работы:</strong> Пн-Пт 9:00-20:00, Сб-Вс 10:00-18:00</p>
                </div>
                
                <div style="background: white; border-radius: 20px; padding: 30px;">
                    <h3><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720v480q0 33-23.5 56.5T800-160H160Zm320-280L160-640v400h640v-400L480-440Zm0-80 320-200H160l320 200ZM160-640v-80 480-400Z"/></svg>Напишите нам</h3>
                    <?php if ($msg_sent): ?>
                        <div style="color: green; padding: 12px; background: #e0ffe0; border-radius: 10px;">Сообщение отправлено! Мы ответим вам в ближайшее время.</div>
                    <?php else: ?>
                        <form method="POST">
                            <input type="text" name="name" placeholder="Ваше имя" required style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px;">
                            <input type="email" name="email" placeholder="Ваш Email" required style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px;">
                            <input type="text" name="subject" placeholder="Тема" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px;">
                            <textarea name="message" rows="5" placeholder="Сообщение" required style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px;"></textarea>
                            <button type="submit" name="send_message" class="btn">Отправить</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>