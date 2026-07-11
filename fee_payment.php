<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student()) {
    redirect('index.php');
}

// Get outstanding fees
$stmt = $pdo->prepare("
    SELECT f.* 
    FROM fees f
    WHERE f.student_id = ? AND f.status = 'unpaid'
    ORDER BY f.due_date ASC
");
$stmt->execute([$_SESSION['user_id']]);
$outstanding_fees = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total amount due
$total_due = 0;
foreach ($outstanding_fees as $fee) {
    $total_due += $fee['amount'];
}

// Get payment methods
$payment_methods = $pdo->query("SELECT * FROM payment_methods WHERE is_active = TRUE")->fetchAll();

// Process payment if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        $selected_fees = $_POST['fee_ids'] ?? [];
        $payment_method = $_POST['payment_method'];
        $amount_paid = (float)$_POST['amount'];
        
        // Validate selected fees
        $valid_fee_ids = array_column($outstanding_fees, 'id');
        $selected_fees = array_intersect($selected_fees, $valid_fee_ids);
        
        if (empty($selected_fees)) {
            throw new Exception("No valid fees selected for payment");
        }
        
        // Calculate total for selected fees
        $selected_total = 0;
        foreach ($outstanding_fees as $fee) {
            if (in_array($fee['id'], $selected_fees)) {
                $selected_total += $fee['amount'];
            }
        }
        
        // Validate payment amount
        if ($amount_paid < $selected_total) {
            throw new Exception("Payment amount is less than the selected fees total");
        }
        
        // Create transaction record
        $reference = 'PAY-' . strtoupper(uniqid());
        $stmt = $pdo->prepare("
            INSERT INTO payment_transactions 
            (student_id, payment_method_id, amount, status, reference_number, fee_ids)
            VALUES (?, ?, ?, 'pending', ?, ?)
        ");
        $stmt->execute([
            $_SESSION['user_id'],
            $payment_method,
            $amount_paid,
            $reference,
            implode(',', $selected_fees)
        ]);
        
        // Process payment based on method
        switch ($payment_method) {
            case 1: // Credit Card
            case 2: // Online Banking
                // Redirect to payment gateway (simulated here)
                $_SESSION['payment_reference'] = $reference;
                redirect('payment_processing.php');
                break;
                
            case 3: // Bank Transfer
                // Handle receipt upload
                if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = 'uploads/receipts/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $file_ext = pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION);
                    $filename = $reference . '.' . $file_ext;
                    $filepath = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['receipt']['tmp_name'], $filepath)) {
                        // Save receipt record
                        $stmt = $pdo->prepare("
                            INSERT INTO payment_receipts 
                            (transaction_id, file_path)
                            VALUES (?, ?)
                        ");
                        $stmt->execute([$pdo->lastInsertId(), $filepath]);
                    } else {
                        throw new Exception("Failed to upload receipt");
                    }
                } else {
                    throw new Exception("Receipt upload required for bank transfer");
                }
                break;
                
            case 4: // Cash
                // For cash payments, status remains pending until verified by admin
                break;
        }
        
        $pdo->commit();
        $_SESSION['success'] = "Payment initiated successfully. Reference: $reference";
        redirect('payment_history.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Payment failed: " . $e->getMessage();
        redirect('fee_payment.php');
    }
}
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Fee Payment</h2>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="row">
            <!-- Outstanding Fees -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Outstanding Fees</h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($outstanding_fees)): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                You have no outstanding fees!
                            </div>
                        <?php else: ?>
                            <form id="payment-form" method="POST" enctype="multipart/form-data">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Select</th>
                                                <th>Description</th>
                                                <th>Semester</th>
                                                <th>Due Date</th>
                                                <th>Amount (RM)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($outstanding_fees as $fee): ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="fee_ids[]" 
                                                           value="<?= $fee['id'] ?>" checked
                                                           class="fee-checkbox" 
                                                           data-amount="<?= $fee['amount'] ?>">
                                                </td>
                                                <td><?= $fee['description'] ?></td>
                                                <td><?= $fee['semester'] ?></td>
                                                <td><?= date('d M Y', strtotime($fee['due_date'])) ?></td>
                                                <td class="text-end"><?= number_format($fee['amount'], 2) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <tr class="table-primary fw-bold">
                                                <td colspan="4" class="text-end">Total Selected:</td>
                                                <td class="text-end" id="selected-total">RM 0.00</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Payment Options -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Make Payment</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($outstanding_fees)): ?>
                            <div class="mb-3">
                                <label class="form-label">Amount to Pay (RM)</label>
                                <input type="number" class="form-control" id="amount" name="amount" 
                                       value="<?= $total_due ?>" min="0" step="0.01" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select class="form-select" id="payment-method" name="payment_method" required>
                                    <option value="">Select method</option>
                                    <?php foreach ($payment_methods as $method): ?>
                                    <option value="<?= $method['id'] ?>"><?= $method['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3" id="receipt-upload" style="display: none;">
                                <label class="form-label">Upload Payment Receipt</label>
                                <input type="file" class="form-control" name="receipt" accept=".jpg,.jpeg,.png,.pdf">
                                <small class="text-muted">For bank transfer verification</small>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-credit-card me-2"></i> Pay Now
                            </button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                No outstanding fees to pay at this time.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Payment History</h4>
                    </div>
                    <div class="card-body">
                        <a href="payment_history.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-history me-2"></i> View Payment History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate selected total
    const checkboxes = document.querySelectorAll('.fee-checkbox');
    const amountInput = document.getElementById('amount');
    const selectedTotal = document.getElementById('selected-total');
    
    function calculateTotal() {
        let total = 0;
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                total += parseFloat(checkbox.dataset.amount);
            }
        });
        selectedTotal.textContent = 'RM ' + total.toFixed(2);
        amountInput.value = total.toFixed(2);
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', calculateTotal);
    });
    
    calculateTotal();
    
    // Show/hide receipt upload based on payment method
    const paymentMethod = document.getElementById('payment-method');
    const receiptUpload = document.getElementById('receipt-upload');
    
    paymentMethod.addEventListener('change', function() {
        receiptUpload.style.display = this.value === '3' ? 'block' : 'none';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>