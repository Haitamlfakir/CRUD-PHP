<?php
    include "config.php";
    $id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
    $user = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Edit User</title>
</head>
<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Edit User</h1>
            <form action="action.php?id=<?= $user['id'] ?>" method="post">
                <input type="text" name="name" placeholder="Name" value="<?= $user['name'] ?>" required>
                <input type="email" name="email" placeholder="Email" value="<?= $user['email'] ?>" required>
                <input type="text" name="phone" placeholder="Phone Number" value="<?= $user['phone'] ?>" required>
                <textarea name="address" placeholder="Adderss" required><?= $user['address'] ?></textarea>
                <div class="btn-box">
                    <button type="submit" class="btn" name="update">Update</button>
                    <a href="index.php" class="btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>