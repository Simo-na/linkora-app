<?php
declare(strict_types=1);
require_once __DIR__ . '/finance.php';
?>
<?php if (isset($request) && is_array($request)): $requestPayment = payment_for_request((int) $request['id']); ?>
    <?php if (($request['status'] ?? '') === 'accepted' && !$requestPayment): ?>
        <section class="content-card confirmation-card">
            <h2>Payment required before work begins</h2>
            <p>Pay Linkora securely. The funds will be held until you confirm the completed service.</p>
            <a class="button" href="<?= e(url('customer/payment.php?id=' . (int) $request['id'])) ?>"><i class="fa-solid fa-lock"></i> Pay <?= money((int) round((float) $request['price'])) ?></a>
        </section>
    <?php elseif ($requestPayment): ?>
        <section class="content-card confirmation-card">
            <h2>Payment: <?= e(ucwords(str_replace('_', ' ', $requestPayment['status']))) ?></h2>
            <p><?= money((int) $requestPayment['amount']) ?> via <?= e(str_replace('_', ' ', $requestPayment['method'])) ?>. Your payment remains with Linkora until completion is confirmed.</p>
        </section>
    <?php endif; ?>
<?php endif; ?>
<?php if (isset($request) && is_array($request) && ($request['status'] ?? '') === 'awaiting_customer_confirmation'): ?>
    <section class="content-card confirmation-card">
        <h2>Confirm the completed work</h2>
        <p>The provider says this work is complete. Review the result before confirming it as finished.</p>
        <form method="post" action="<?= e(url('actions/confirm_request.php')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
            <button class="button" type="submit"><i class="fa-solid fa-check"></i> Confirm completed work</button>
        </form>
    </section>
<?php endif; ?>
    </section>
</div>
