<?php
    include 'includes/db.php';

    $event_id = (int)$_POST['event'];
    $tickets = (int)$_POST['tickets'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $payment_ref = $_POST['payment_ref'];

    // Get event price
    $stmt = $pdo->prepare("SELECT price FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();
    $total = ($event ? $event['price'] : 0) * $tickets;

    // Save to MySQL
    $sql = "INSERT INTO reservations (event_id, first_name, last_name, email, tickets, total, payment_ref, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$event_id, $first_name, $last_name, $email, $tickets, $total, $payment_ref]);

    // Simulate server delay
    sleep(1);

    // Redirect to success page
    header("Location: success.php");
    exit();
} else {
    // If accessed directly, go back
    header("Location: booking.php");
    exit();
}
?>
