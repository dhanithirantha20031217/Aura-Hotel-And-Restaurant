<?php
// Calculate live bill details for an active customer
function calculateCustomerBill($pdo,$customer_id) {
    // 1. Get customer & room details
    $stmt =$pdo->prepare("
        SELECT c.*, r.room_number, r.category, r.price_per_day 
        FROM customers c 
        JOIN rooms r ON c.room_id = r.id 
        WHERE c.id = ?
    ");
    $stmt->execute([$customer_id]);
    $customer =$stmt->fetch();

    if (!$customer) return null;

    // 2. Calculate days stayed (Minimum 1 day)
    $checkIn = new DateTime($customer['check_in_date']);
    $today = new DateTime(date('Y-m-d'));$diff = $checkIn->diff($today);
    $days = max(1, (int)$diff->days);

    $room_charge = $days * (float)$customer['price_per_day'];

    // 3. Get ordered meals (excluding cancelled orders)
    $mealStmt =$pdo->prepare("
        SELECT oi.id, oi.item_name, oi.quantity, oi.unit_price, oi.subtotal, o.created_at
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        WHERE o.customer_id = ? AND oi.item_type = 'meal' AND o.status != 'cancelled'
    ");
    $mealStmt->execute([$customer_id]);
    $meals =$mealStmt->fetchAll();

    $meals_charge = 0;
    foreach ($meals as$m) {
        $meals_charge += (float)$m['subtotal'];
    }

    // 4. Get ordered liquors (excluding cancelled orders)
    $liquorStmt =$pdo->prepare("
        SELECT oi.id, oi.item_name, oi.quantity, oi.unit_price, oi.subtotal, o.created_at
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        WHERE o.customer_id = ? AND oi.item_type = 'liquor' AND o.status != 'cancelled'
    ");
    $liquorStmt->execute([$customer_id]);
    $liquors =$liquorStmt->fetchAll();

    $liquors_charge = 0;
    foreach ($liquors as$l) {
        $liquors_charge += (float)$l['subtotal'];
    }

    $total_amount =$room_charge + $meals_charge +$liquors_charge;

    return [
        'customer'       => $customer,
        'days'           => $days,
        'room_charge'    => $room_charge,
        'meals'          => $meals,
        'meals_charge'   => $meals_charge,
        'liquors'        => $liquors,
        'liquors_charge' => $liquors_charge,
        'total_amount'   => $total_amount
    ];
}

// Get Next Auto-Increment Customer ID
function getNextCustomerId($pdo) {
    $stmt =$pdo->query("SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'aura_hotel_and_restaurant' AND TABLE_NAME = 'customers'");
    $row =$stmt->fetch();
    return $row ? $row['AUTO_INCREMENT'] : 1;
}
?>