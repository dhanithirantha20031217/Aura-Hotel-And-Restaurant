<?php
require_once '../includes/auth.php';
checkAuth('counter');
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$page = $_GET['page'] ?? 'home';
?>

<!-- html2pdf Library for Instant PDF Download -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 0.75rem;
  }
  .btn-back {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid var(--border-glow);
    color: #fff;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: 0.2s;
  }
  .btn-back:hover {
    border-color: var(--accent-gold);
    color: var(--accent-gold);
  }
  .clickable-row {
    cursor: pointer;
    transition: background 0.2s;
  }
  .clickable-row:hover {
    background: rgba(245, 158, 11, 0.12);
  }
  .badge-avail {
    background: rgba(16, 185, 129, 0.2);
    color: #34d399;
    padding: 0.25rem 0.6rem;
    border-radius: 12px;
    font-size: 0.8rem;
  }
  .form-grid-2 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1rem;
  }
  /* Invoice Box for PDF */
  .invoice-box {
    background: #111827;
    border: 1px solid var(--accent-gold);
    border-radius: 12px;
    padding: 2rem;
    max-width: 750px;
    margin: 0 auto;
    color: #f9fafb;
  }
  @media (max-width: 600px) {
    .invoice-box { padding: 1.2rem; }
  }
</style>

<?php if ($page === 'home'): ?>
  <!-- MAIN COUNTER DASHBOARD BOXES -->
  <h2 style="color: var(--accent-gold); margin-bottom: 1rem;">Counter Dashboard</h2>
  <div class="dashboard-grid">
    <a href="?page=new_customer" class="dash-card">
      <i class="fa-solid fa-user-plus"></i>
      <h3>New Customer</h3>
    </a>
    <a href="?page=customers" class="dash-card">
      <i class="fa-solid fa-users"></i>
      <h3>Customers in the Hotel</h3>
    </a>
    <a href="?page=show_bill" class="dash-card">
      <i class="fa-solid fa-file-invoice-dollar"></i>
      <h3>Show Bill</h3>
    </a>
    <a href="?page=final_bill" class="dash-card">
      <i class="fa-solid fa-file-pdf"></i>
      <h3>Final Bill</h3>
    </a>
    <a href="?page=rooms" class="dash-card">
      <i class="fa-solid fa-bed"></i>
      <h3>Available Rooms</h3>
    </a>
    <a href="?page=meals" class="dash-card">
      <i class="fa-solid fa-utensils"></i>
      <h3>Available Meals</h3>
    </a>
    <a href="?page=liquors" class="dash-card">
      <i class="fa-solid fa-champagne-glasses"></i>
      <h3>Available Liquors</h3>
    </a>
  </div>

<?php elseif ($page === 'new_customer'): ?>
  <!-- 1. NEW CUSTOMER REGISTRATION FORM -->
  <?php $nextId = getNextCustomerId($pdo); ?>
  <div class="page-header">
    <h2 style="color: var(--accent-gold);"><i class="fa-solid fa-user-plus"></i> New Customer Registration</h2>
    <a href="counter.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
  </div>

  <div class="form-card" style="max-width: 800px; margin: 0 auto;">
    <form action="../api/counter_actions.php" method="POST">
      <input type="hidden" name="action" value="register_customer">
      
      <div class="form-grid-2">
        <div class="form-group">
          <label>Customer ID (Auto)</label>
          <input type="text" class="form-control" value="CUST-<?= str_pad($nextId, 4, '0', STR_PAD_LEFT) ?>" readonly>
        </div>
        <div class="form-group">
          <label>Full Name *</label>
          <input type="text" name="full_name" class="form-control" placeholder="Enter full name" required>
        </div>
        <div class="form-group">
          <label>NIC Number *</label>
          <input type="text" name="nic_number" class="form-control" placeholder="Enter NIC / Passport" required>
        </div>
        <div class="form-group">
          <label>Phone Number *</label>
          <input type="text" name="phone_number" class="form-control" placeholder="07X XXXXXXX" required>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="customer@example.com">
        </div>
        <div class="form-group">
          <label>Address *</label>
          <input type="text" name="address" class="form-control" placeholder="Enter home address" required>
        </div>
        <div class="form-group">
          <label>Room Type *</label>
          <select id="room_type" class="form-control" onchange="loadAvailableRooms()" required>
            <option value="">-- Select Room Category --</option>
            <option value="AC Couple">AC Couple Rooms</option>
            <option value="AC Family">AC Family Rooms</option>
            <option value="Non AC Couple">Non AC Couple Rooms</option>
            <option value="Non AC Family">Non AC Family Rooms</option>
            <option value="Open Area">Open Areas</option>
          </select>
        </div>
        <div class="form-group">
          <label>Room Number (Available Only) *</label>
          <select name="room_id" id="room_number" class="form-control" required>
            <option value="">-- Select Room Type First --</option>
          </select>
        </div>
        <div class="form-group">
          <label>Check-In Date (Auto)</label>
          <input type="date" name="check_in_date" id="auto_date" class="form-control" readonly required>
        </div>
        <div class="form-group">
          <label>Check-In Time (Auto)</label>
          <input type="time" name="check_in_time" id="auto_time" class="form-control" readonly required>
        </div>
      </div>

      <button type="submit" class="btn-primary" style="margin-top: 1rem;">
        <i class="fa-solid fa-check-circle"></i> Register Customer & Book Room
      </button>
    </form>
  </div>

  <script>
    // Auto-update Date & Time
    function updateDateTime() {
      const now = new Date();
      document.getElementById('auto_date').value = now.toISOString().split('T')[0];
      document.getElementById('auto_time').value = now.toTimeString().slice(0, 5);
    }
    updateDateTime();
    setInterval(updateDateTime, 30000);

    // Load Available Rooms dynamically based on Room Type
    function loadAvailableRooms() {
      const category = document.getElementById('room_type').value;
      const roomSelect = document.getElementById('room_number');
      roomSelect.innerHTML = '<option value="">Loading...</option>';

      if (!category) {
        roomSelect.innerHTML = '<option value="">-- Select Room Type First --</option>';
        return;
      }

      fetch(`../api/counter_actions.php?action=get_rooms_by_category&category=${encodeURIComponent(category)}`)
        .then(res => res.json())
        .then(data => {
          roomSelect.innerHTML = '';
          if (data.length === 0) {
            roomSelect.innerHTML = '<option value="">No available rooms in this category</option>';
          } else {
            data.forEach(room => {
              const opt = document.createElement('option');
              opt.value = room.id;
              opt.textContent = `Room ${room.room_number} (LKR ${parseFloat(room.price_per_day).toLocaleString()}/day)`;
              roomSelect.appendChild(opt);
            });
          }
        });
    }
  </script>

<?php elseif ($page === 'customers'): ?>
  <!-- 2. CUSTOMERS IN THE HOTEL -->
  <?php
  $stmt = $pdo->query("
    SELECT c.*, r.room_number, r.category, r.price_per_day 
    FROM customers c 
    JOIN rooms r ON c.room_id = r.id 
    WHERE c.status = 'active' 
    ORDER BY c.id DESC
  ");
  $customers = $stmt->fetchAll();
  $selectedId = isset($_GET['view_id']) ? (int)$_GET['view_id'] : null;
  $selectedCustomer = null;
  if ($selectedId) {
      foreach ($customers as $c) {
          if ($c['id'] == $selectedId) { $selectedCustomer = $c; break; }
      }
  }
  ?>
  <div class="page-header">
    <h2 style="color: var(--accent-gold);"><i class="fa-solid fa-users"></i> Customers in the Hotel</h2>
    <a href="counter.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
  </div>

  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registered'): ?>
    <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid var(--success); color: #6ee7b7; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
      Customer registered successfully!
    </div>
  <?php endif; ?>

  <div class="table-card">
    <p style="color: var(--text-muted); font-size: 0.9rem;">Click on a customer's name to view full details.</p>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Customer Name</th>
            <th>Room Number</th>
            <th>Room Category</th>
            <th>Check-In Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($customers)): ?>
            <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No active customers currently in the hotel.</td></tr>
          <?php else: ?>
            <?php foreach ($customers as $c): ?>
              <tr class="clickable-row" onclick="window.location='?page=customers&view_id=<?= $c['id'] ?>'">
                <td><strong style="color: var(--accent-gold);"><?= htmlspecialchars($c['full_name']) ?></strong></td>
                <td>Room <?= htmlspecialchars($c['room_number']) ?></td>
                <td><?= htmlspecialchars($c['category']) ?></td>
                <td><?= htmlspecialchars($c['check_in_date']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($selectedCustomer): ?>
    <div class="form-card" style="margin-top: 1.5rem; border-color: var(--accent-gold);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="color: var(--accent-gold);">Customer Full Details</h3>
        <a href="?page=customers" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-xmark"></i> Close</a>
      </div>
      <div class="form-grid-2">
        <div><strong>Customer ID:</strong> CUST-<?= str_pad($selectedCustomer['id'], 4, '0', STR_PAD_LEFT) ?></div>
        <div><strong>Full Name:</strong> <?= htmlspecialchars($selectedCustomer['full_name']) ?></div>
        <div><strong>NIC Number:</strong> <?= htmlspecialchars($selectedCustomer['nic_number']) ?></div>
        <div><strong>Phone Number:</strong> <?= htmlspecialchars($selectedCustomer['phone_number']) ?></div>
        <div><strong>Email:</strong> <?= htmlspecialchars($selectedCustomer['email'] ?: 'N/A') ?></div>
        <div><strong>Address:</strong> <?= htmlspecialchars($selectedCustomer['address']) ?></div>
        <div><strong>Room:</strong> Room <?= htmlspecialchars($selectedCustomer['room_number']) ?> (<?= htmlspecialchars($selectedCustomer['category']) ?>)</div>
        <div><strong>Check-In:</strong> <?= htmlspecialchars($selectedCustomer['check_in_date']) ?> at <?= htmlspecialchars($selectedCustomer['check_in_time']) ?></div>
      </div>
    </div>
  <?php endif; ?>

<?php elseif ($page === 'show_bill'): ?>
  <!-- 3. SHOW BILL (List every person's current bill & click for full bill + Create Final Bill button) -->
  <?php
  $stmt = $pdo->query("SELECT id FROM customers WHERE status = 'active' ORDER BY id DESC");
  $activeIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
  $viewBillId = isset($_GET['cust_id']) ? (int)$_GET['cust_id'] : null;
  $detailedBill = $viewBillId ? calculateCustomerBill($pdo, $viewBillId) : null;
  ?>
  <div class="page-header">
    <h2 style="color: var(--accent-gold);"><i class="fa-solid fa-file-invoice-dollar"></i> Current Customer Bills</h2>
    <a href="counter.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
  </div>

  <div class="table-card">
    <p style="color: var(--text-muted); font-size: 0.9rem;">Click on a customer's name to view full itemized bill and checkout.</p>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Customer Name</th>
            <th>Room Number</th>
            <th>Current Bill Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($activeIds)): ?>
            <tr><td colspan="3" style="text-align: center; color: var(--text-muted);">No active bills found.</td></tr>
          <?php else: ?>
            <?php foreach ($activeIds as $cid): 
              $b = calculateCustomerBill($pdo, $cid);
            ?>
              <tr class="clickable-row" onclick="window.location='?page=show_bill&cust_id=<?= $cid ?>'">
                <td><strong style="color: var(--accent-gold);"><?= htmlspecialchars($b['customer']['full_name']) ?></strong></td>
                <td>Room <?= htmlspecialchars($b['customer']['room_number']) ?></td>
                <td><strong>LKR <?= number_format($b['total_amount'], 2) ?></strong></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($detailedBill): ?>
    <div class="form-card" style="margin-top: 1.5rem; border-color: var(--accent-gold);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="color: var(--accent-gold);">Bill Details - <?= htmlspecialchars($detailedBill['customer']['full_name']) ?></h3>
        <a href="?page=show_bill" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-xmark"></i> Close</a>
      </div>

      <p><strong>Room:</strong> Room <?= htmlspecialchars($detailedBill['customer']['room_number']) ?> (<?= htmlspecialchars($detailedBill['customer']['category']) ?>)</p>
      <p><strong>Room Charges (<?= $detailedBill['days'] ?> day(s) × LKR <?= number_format($detailedBill['customer']['price_per_day'], 2) ?>):</strong> LKR <?= number_format($detailedBill['room_charge'], 2) ?></p>

      <h4 style="margin-top: 1rem; color: var(--accent-gold);">Meals Ordered</h4>
      <?php if (empty($detailedBill['meals'])): ?>
        <p style="color: var(--text-muted); font-size: 0.9rem;">No meals ordered.</p>
      <?php else: ?>
        <ul style="margin-left: 1.2rem; margin-bottom: 0.5rem;">
          <?php foreach ($detailedBill['meals'] as $m): ?>
            <li><?= htmlspecialchars($m['item_name']) ?> × <?= $m['quantity'] ?> — LKR <?= number_format($m['subtotal'], 2) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <h4 style="margin-top: 1rem; color: var(--accent-gold);">Liquors Ordered</h4>
      <?php if (empty($detailedBill['liquors'])): ?>
        <p style="color: var(--text-muted); font-size: 0.9rem;">No liquors ordered.</p>
      <?php else: ?>
        <ul style="margin-left: 1.2rem; margin-bottom: 0.5rem;">
          <?php foreach ($detailedBill['liquors'] as $l): ?>
            <li><?= htmlspecialchars($l['item_name']) ?> × <?= $l['quantity'] ?> — LKR <?= number_format($l['subtotal'], 2) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0;">
      <h3 style="text-align: right; color: var(--success);">Total Payable: LKR <?= number_format($detailedBill['total_amount'], 2) ?></h3>

      <!-- Create Final Bill Button -->
      <form action="../api/counter_actions.php" method="POST" style="margin-top: 1.2rem;" onsubmit="return confirm('Generate Final Bill and check out this customer? The room will become available.');">
        <input type="hidden" name="action" value="create_final_bill">
        <input type="hidden" name="customer_id" value="<?= $detailedBill['customer']['id'] ?>">
        <button type="submit" class="btn-primary">
          <i class="fa-solid fa-file-pdf"></i> Create Final Bill & Checkout
        </button>
      </form>
    </div>
  <?php endif; ?>

<?php elseif ($page === 'final_bill'): ?>
  <!-- 4. FINAL BILLS & PDF DOWNLOAD -->
  <?php
  $paidStmt = $pdo->query("
    SELECT b.*, c.full_name, c.nic_number, c.phone_number, c.check_in_date, c.check_out_datetime, r.room_number, r.category 
    FROM bills b 
    JOIN customers c ON b.customer_id = c.id 
    JOIN rooms r ON c.room_id = r.id 
    WHERE b.status = 'paid' 
    ORDER BY b.paid_at DESC
  ");
  $paidBills = $paidStmt->fetchAll();

  $selectedCustId = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : (!empty($paidBills) ? $paidBills[0]['customer_id'] : null);
  $selectedInvoice = null;
  if ($selectedCustId) {
      foreach ($paidBills as $pb) {
          if ($pb['customer_id'] == $selectedCustId) { $selectedInvoice = $pb; break; }
      }
  }
  ?>
  <div class="page-header">
    <h2 style="color: var(--accent-gold);"><i class="fa-solid fa-file-pdf"></i> Final Bills & Invoices</h2>
    <a href="counter.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
  </div>

  <?php if ($selectedInvoice): ?>
    <div style="text-align: center; margin-bottom: 1rem;">
      <button onclick="downloadPDF()" class="btn-primary" style="max-width: 260px;">
        <i class="fa-solid fa-download"></i> Download Final Bill PDF
      </button>
    </div>

    <!-- Printable PDF Area -->
    <div id="invoice-pdf" class="invoice-box">
      <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--accent-gold); padding-bottom: 1rem; margin-bottom: 1rem;">
        <div>
          <h2 style="color: var(--accent-gold); margin: 0;">AURA HOTEL & RESTAURANT</h2>
          <p style="font-size: 0.85rem; color: #9ca3af;">Official Final Invoice</p>
        </div>
        <div style="text-align: right;">
          <p><strong>Invoice #:</strong> INV-<?= str_pad($selectedInvoice['id'], 5, '0', STR_PAD_LEFT) ?></p>
          <p style="font-size: 0.85rem;">Date: <?= date('Y-m-d', strtotime($selectedInvoice['paid_at'])) ?></p>
        </div>
      </div>

      <div style="margin-bottom: 1.5rem; font-size: 0.95rem;">
        <p><strong>Customer Name:</strong> <?= htmlspecialchars($selectedInvoice['full_name']) ?></p>
        <p><strong>NIC / Phone:</strong> <?= htmlspecialchars($selectedInvoice['nic_number']) ?> | <?= htmlspecialchars($selectedInvoice['phone_number']) ?></p>
        <p><strong>Room:</strong> Room <?= htmlspecialchars($selectedInvoice['room_number']) ?> (<?= htmlspecialchars($selectedInvoice['category']) ?>)</p>
        <p><strong>Check-In:</strong> <?= htmlspecialchars($selectedInvoice['check_in_date']) ?> | <strong>Check-Out:</strong> <?= htmlspecialchars($selectedInvoice['check_out_datetime']) ?></p>
      </div>

      <table>
        <thead>
          <tr>
            <th>Description</th>
            <th style="text-align: right;">Amount (LKR)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Room Accommodation Charges</td>
            <td style="text-align: right;"><?= number_format($selectedInvoice['room_charge'], 2) ?></td>
          </tr>
          <tr>
            <td>Restaurant Meals Total</td>
            <td style="text-align: right;"><?= number_format($selectedInvoice['meals_charge'], 2) ?></td>
          </tr>
          <tr>
            <td>Bar & Liquors Total</td>
            <td style="text-align: right;"><?= number_format($selectedInvoice['liquors_charge'], 2) ?></td>
          </tr>
          <tr>
            <td style="font-size: 1.1rem; font-weight: bold; color: var(--accent-gold);">GRAND TOTAL</td>
            <td style="text-align: right; font-size: 1.1rem; font-weight: bold; color: var(--accent-gold);">LKR <?= number_format($selectedInvoice['total_amount'], 2) ?></td>
          </tr>
        </tbody>
      </table>

      <p style="text-align: center; margin-top: 2rem; font-size: 0.85rem; color: #9ca3af;">
        Thank you for staying with Aura Hotel & Restaurant!
      </p>
    </div>

    <script>
      function downloadPDF() {
        const element = document.getElementById('invoice-pdf');
        const opt = {
          margin:       0.4,
          filename:     'Aura_Final_Bill_<?= $selectedInvoice['customer_id'] ?>.pdf',
          image:        { type: 'jpeg', quality: 0.98 },
          html2canvas:  { scale: 2, backgroundColor: '#111827' },
          jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save();
      }
    </script>
  <?php endif; ?>

  <!-- History of All Paid Final Bills -->
  <div class="table-card" style="margin-top: 2rem;">
    <h3 style="color: var(--accent-gold); margin-bottom: 0.5rem;">Completed Final Bills</h3>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Invoice #</th>
            <th>Customer Name</th>
            <th>Room</th>
            <th>Total Paid</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($paidBills)): ?>
            <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No final bills generated yet.</td></tr>
          <?php else: ?>
            <?php foreach ($paidBills as $pb): ?>
              <tr>
                <td>INV-<?= str_pad($pb['id'], 5, '0', STR_PAD_LEFT) ?></td>
                <td><?= htmlspecialchars($pb['full_name']) ?></td>
                <td>Room <?= htmlspecialchars($pb['room_number']) ?></td>
                <td>LKR <?= number_format($pb['total_amount'], 2) ?></td>
                <td>
                  <a href="?page=final_bill&customer_id=<?= $pb['customer_id'] ?>" style="color: var(--accent-gold); text-decoration: none;">
                    <i class="fa-solid fa-eye"></i> View / PDF
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($page === 'rooms'): ?>
  <!-- 5. AVAILABLE ROOMS -->
  <?php $rooms = $pdo->query("SELECT * FROM rooms WHERE status = 'available' ORDER BY category, room_number")->fetchAll(); ?>
  <div class="page-header">
    <h2 style="color: var(--accent-gold);"><i class="fa-solid fa-bed"></i> Available Rooms</h2>
    <a href="counter.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="table-card">
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Room Number</th>
            <th>Category</th>
            <th>Price Per Day</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rooms as $r): ?>
            <tr>
              <td><strong>Room <?= htmlspecialchars($r['room_number']) ?></strong></td>
              <td><?= htmlspecialchars($r['category']) ?></td>
              <td>LKR <?= number_format($r['price_per_day'], 2) ?></td>
              <td><span class="badge-avail">Available</span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($page === 'meals'): ?>
  <!-- 6. AVAILABLE MEALS -->
  <?php $meals = $pdo->query("SELECT * FROM meals WHERE status = 'available' ORDER BY name")->fetchAll(); ?>
  <div class="page-header">
    <h2 style="color: var(--accent-gold);"><i class="fa-solid fa-utensils"></i> Available Meals</h2>
    <a href="counter.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="table-card">
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Meal Name</th>
            <th>Price</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($meals as $m): ?>
            <tr>
              <td><strong><?= htmlspecialchars($m['name']) ?></strong></td>
              <td>LKR <?= number_format($m['price'], 2) ?></td>
              <td><span class="badge-avail">Available</span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($page === 'liquors'): ?>
  <!-- 7. AVAILABLE LIQUORS -->
  <?php $liquors = $pdo->query("SELECT * FROM liquors WHERE status = 'available' ORDER BY name")->fetchAll(); ?>
  <div class="page-header">
    <h2 style="color: var(--accent-gold);"><i class="fa-solid fa-champagne-glasses"></i> Available Liquors</h2>
    <a href="counter.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="table-card">
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Liquor Name</th>
            <th>Price</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($liquors as $l): ?>
            <tr>
              <td><strong><?= htmlspecialchars($l['name']) ?></strong></td>
              <td>LKR <?= number_format($l['price'], 2) ?></td>
              <td><span class="badge-avail">Available</span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>