<?php
if (isset($_GET['id'])) {
    include("connect.php");
    $id = (int) $_GET['id']; // ✅ force integer
    $sql = "DELETE FROM books WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
            session_start();
            $_SESSION["delete"]="Record deleted Sucessfuly";
            header("Locaton: index.php");

    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }

    $conn->close();
}
?>
