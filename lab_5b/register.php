
<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST["matric"];
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $matric, $name, $password, $role);

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

    <h2>User Registration</h2>

    <form method="POST" action="">

        Matric:
        <input type="text" name="matric" maxlength="10" required>
        <br><br>

        Name:
        <input type="text" name="name" maxlength="100" required>
        <br><br>

        Password:
        <input type="password" name="password" required>
        <br><br>

        Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select>
        <br><br>

        <input type="submit" value="Submit">

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
