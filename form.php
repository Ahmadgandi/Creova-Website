<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <form class="form">

<body>
    <form method="Post">
        <label>Enter Name</label>
        <input type="text" name="usernaame"></br>
        <label>Password</label>
        <input type="text" name="Password"></br>
        <button type="submit"> Submit</button>
    </form>
    <?php
    if ($SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $Password = $_POST['Password'];
    }

    ?>

</body>

</html>