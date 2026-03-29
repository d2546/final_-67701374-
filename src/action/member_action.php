<?php
include("../config/db.php");

$action = $_POST['action'];

if ($action == "create") {
    $stmt = $conn->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['member_id'], $_POST['fullname'], $_POST['faculty']]);
    echo "success";
}

if ($action == "read") {
    $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action == "delete") {
    $stmt = $conn->prepare("DELETE FROM members WHERE id=?");
    $stmt->execute([$_POST['id']]);
    echo "deleted";
}

if ($action == "update") {
    $stmt = $conn->prepare("UPDATE members SET member_id=?, fullname=?, faculty=? WHERE id=?");
    $stmt->execute([$_POST['member_id'], $_POST['fullname'], $_POST['faculty'], $_POST['id']]);
    echo "updated";
}
?>