
<?php
session_start();

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$matric = $_GET["matric"] ?? "";

if (!empty($matric)) {

    $sql = "DELETE FROM users WHERE matric = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);

    if ($stmt->execute()) {
        header("Location: users.php");
        exit();
    } else {
        echo "Delete failed: " . $stmt->error;
    }

    $stmt->close();

} else {
    echo "Invalid matric number.";
}
?>
