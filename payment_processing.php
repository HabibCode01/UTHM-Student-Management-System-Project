<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student() || !isset($_SESSION['payment_reference'])) {
    redirect('index.php');
}

// Simulate payment processing
$reference = $_SESSION['payment_reference'];
$success = rand(0, 1); // Randomly succeed or fail for demo

try {
    $pdo->beginTransaction();
    
    // Update transaction status
    $stmt = $pdo->prepare("
        UPDATE payment_transactions 
        SET status = ?, transaction_date = NOW()
        WHERE reference_number = ?
    ");
    $stmt->execute([$success ? 'completed' : 'failed', $reference]);
    
    // If successful, mark fees as paid
    if ($success) {
        // Get fee IDs from transaction
        $stmt = $pdo->prepare("SELECT fee_ids FROM payment_transactions WHERE reference_number = ?");
        $stmt->execute([$reference]);
        $fee_ids = explode(',', $stmt->fetchColumn());
        
        // Update fees status
        $placeholders = implode(',', array_fill(0, count($fee_ids), '?'));
        $stmt = $pdo->prepare("
            UPDATE fees 
            SET status = 'paid' 
            WHERE id IN ($placeholders)
        ");
        $stmt->execute($fee_ids);
    }
    
    $pdo->commit();
    
    if ($success) {
        $_SESSION['success'] = "Payment completed successfully!";
    } else {
        $_SESSION['error'] = "Payment processing failed. Please try again.";
    }
    
    unset($_SESSION['payment_reference']);
    redirect('payment_history.php');
    
} catch (PDOException $e) {
    $pdo->rollBack();
    $_SESSION['error'] = "Payment processing error: " . $e->getMessage();
    redirect('fee_payment.php');
}
?>

<section class="py-5">
    <div class="container">
        <div class="card text-center">
            <div class="card-header bg-primary text-white">
                <h4>Processing Payment</h4>
            </div>
            <div class="card-body">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 class="card-title">Please wait while we process your payment</h5>
                <p class="card-text">Reference: <?= $reference ?></p>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    This is a simulation. In a real system, you would be redirected to a payment gateway.
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Simulate payment processing delay
setTimeout(function() {
    window.location.href = 'payment_processing.php?confirm=1';
}, 3000);
</script>

<?php require_once 'includes/footer.php'; ?>