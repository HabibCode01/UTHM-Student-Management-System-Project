<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student()) {
    redirect('index.php');
}

// Get payment history
$stmt = $pdo->prepare("
    SELECT pt.*, pm.name AS payment_method
    FROM payment_transactions pt
    JOIN payment_methods pm ON pt.payment_method_id = pm.id
    WHERE pt.student_id = ?
    ORDER BY pt.transaction_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get receipts if available
foreach ($payments as &$payment) {
    $stmt = $pdo->prepare("SELECT file_path FROM payment_receipts WHERE transaction_id = ?");
    $stmt->execute([$payment['id']]);
    $payment['receipt'] = $stmt->fetchColumn();
}
unset($payment);
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Payment History</h2>
            <a href="fee_payment.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Make New Payment
            </a>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Your Transactions</h4>
            </div>
            <div class="card-body">
                <?php if (empty($payments)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        You haven't made any payments yet.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Reference</th>
                                    <th>Method</th>
                                    <th>Amount (RM)</th>
                                    <th>Status</th>
                                    <th>Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?= date('d M Y H:i', strtotime($payment['transaction_date'])) ?></td>
                                    <td><?= $payment['reference_number'] ?></td>
                                    <td><?= $payment['payment_method'] ?></td>
                                    <td class="text-end"><?= number_format($payment['amount'], 2) ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $payment['status'] === 'completed' ? 'success' : 
                                            ($payment['status'] === 'failed' ? 'danger' : 'warning')
                                        ?>">
                                            <?= ucfirst($payment['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($payment['receipt']): ?>
                                            <a href="<?= $payment['receipt'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">None</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>