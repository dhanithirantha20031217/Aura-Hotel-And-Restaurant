<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$action = $_REQUEST['action'] ?? '';

// 1. Fetch available rooms by category (AJAX JSON)
if ($action === 'get_rooms_by_category') {
    header('Content-Type: application/json');
    $category = $_GET['category'] ?? '';
    $stmt = $pdo->prepare("SELECT id, room_number, price_per_day FROM rooms WHERE category = ? AND status = 'available' ORDER BY room_number ASC");
    $stmt->execute([$category]);
    echo json_encode($stmt->fetchAll());
    exit;
}

// 2. Register New Customer
if ($action === 'register_customer' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name     = trim($_POST['full_name']);
    $nic_number    = trim($_POST['nic_number']);
    $address       = trim($_POST['address']);
    $phone_number  = trim($_POST['phone_number']);
    $email         = trim($_POST['email']);
    $room_id       = (int)$_POST['room_id'];
    $check_in_date = $_POST['check_in_date'];
    $check_in_time = $_POST['check_in_time'];

    try {
        $pdo->beginTransaction();

        // Insert customer
        $stmt = $pdo->prepare("
            INSERT INTO customers (full_name, nic_number, address, phone_number, email, room_id, check_in_date, check_in_time, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')
        ");
        $stmt->execute([$full_name, $nic_number, $address, $phone_number, $email, $room_id, $check_in_date, $check_in_time]);
        $customer_id = $pdo->lastInsertId();

        // Mark room as booked
        $updateRoom = $pdo->prepare("UPDATE rooms SET status = 'booked' WHERE id = ?");
        $updateRoom->execute([$room_id]);

        // Create initial unpaid bill record
        $initBill = $pdo->prepare("INSERT INTO bills (customer_id, status) VALUES (?, 'unpaid')");
        $initBill->execute([$customer_id]);

        $pdo->commit();
        header("Location: ../dashboards/counter.php?page=customers&msg=registered");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Registration Error: " . $e->getMessage());
    }
}

// 3. Create Final Bill & Checkout Customer
if ($action === 'create_final_bill' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_POST['customer_id'];
    $billData = calculateCustomerBill($pdo, $customer_id);

    if ($billData) {
        try {
            $pdo->beginTransaction();

            // Update bill to paid
            $stmt = $pdo->prepare("
                UPDATE bills 
                SET room_charge = ?, meals_charge = ?, liquors_charge = ?, total_amount = ?, status = 'paid', paid_at = NOW() 
                WHERE customer_id = ?
            ");
            $stmt->execute([
                $billData['room_charge'],
                $billData['meals_charge'],
                $billData['liquors_charge'],
                $billData['total_amount'],
                $customer_id
            ]);

            // Checkout customer
            $custStmt = $pdo->prepare("UPDATE customers SET status = 'checked_out', check_out_datetime = NOW() WHERE id = ?");
            $custStmt->execute([$customer_id]);

            // Make room available again
            $roomStmt = $pdo->prepare("UPDATE rooms SET status = 'available' WHERE id = ?");
            $roomStmt->execute([$billData['customer']['room_id']]);

            $pdo->commit();
            header("Location: ../dashboards/counter.php?page=final_bill&customer_id=" . $customer_id . "&msg=finalized");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            die("Checkout Error: " . $e->getMessage());
        }
    }
}
?>