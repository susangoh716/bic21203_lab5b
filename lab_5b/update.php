
<?php
session_start();

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$matric = $_GET["matric"] ?? "";
$message = "";

$stmt = $conn->prepare("SELECT * FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $role = $_POST["role"];
    $newPassword = $_POST["password"];

    if (!empty($newPassword)) {

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $sql = "UPDATE users
                SET name = ?, password = ?, role = ?
                WHERE matric = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $name,
            $hashedPassword,
            $role,
            $matric
        );

    } else {

        $sql = "UPDATE users
                SET name = ?, role = ?
                WHERE matric = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $role, $matric);
    }

    if ($stmt->execute()) {
        header("Location: users.php");
        exit();
    } else {
        $message = "Update failed: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

    <h2>Update User</h2>

    <form method="POST">

        Matric:
        <input type="text"
               value="<?php echo htmlspecialchars($user["matric"]); ?>"
               disabled>
        <br><br>

        Name:
        <input type="text"
               name="name"
               value="<?php echo htmlspecialchars($user["name"]); ?>"
               required>
        <br><br>

        Password:
        <input type="password"
               name="password"
               placeholder="Leave blank to keep current password">
        <br><br>

        Access Level:
        <select name="role" required>
            <option value="student"
                <?php if ($user["role"] == "student") echo "selected"; ?>>
                student
            </option>

            <option value="lecturer"
                <?php if ($user["role"] == "lecturer") echo "selected"; ?>>
                lecturer
            </option>
        </select>
        <br><br>

        <input type="submit" value="Update">

        <a href="users.php">Cancel</a>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
