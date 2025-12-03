<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Анкета</title>
</head>
<body>

<h2>Анкета опитування</h2>

<form action="submit.php" method="POST">

    Ім’я: <br>
    <input type="text" name="name" required><br><br>

    Email: <br>
    <input type="email" name="email" required><br><br>

    1. Яку операційну систему ви використовуєте найчастіше?<br>
    <select name="os">
        <option>Windows</option>
        <option>Linux</option>
        <option>macOS</option>
    </select><br><br>

    2. Ваш рівень роботи з комп’ютерами?<br>
    <select name="level">
        <option>Початковий</option>
        <option>Середній</option>
        <option>Просунутий</option>
    </select><br><br>

    3. Які технології хочете вивчити?<br>
    <input type="text" name="tech" required><br><br>

    <button type="submit">Надіслати</button>

</form>

</body>
</html>