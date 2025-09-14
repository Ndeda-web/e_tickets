<?php
include("conf/config.php");

$event_id = $_GET['id'] ?? null;
if(!$event_id) die("Invalid event ID.");

// Fetch event details
$stmt = $mysqli->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$event) die("Event not found.");

// Fetch tickets
$tickets = [];
$stmt = $mysqli->prepare("
    SELECT id, type, price, discount_percent, quantity, sold, 
           (quantity - sold) AS balance 
    FROM event_tickets 
    WHERE event_id=? AND deleted_at IS NULL
");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
while($row = $result->fetch_assoc()){
    // Apply discount
    $discount = ($row['discount_percent'] > 0) 
        ? round($row['price'] * (1 - $row['discount_percent'] / 100), 2) 
        : $row['price'];
    $row['final_price'] = $discount;
    $tickets[] = $row;
}
$stmt->close();

if (empty($tickets)) {
    echo "<p style='text-align:center; color:red; font-weight:bold;'>No tickets available for this event.</p>";
    exit();
}

// Banner path
$bannerPath = !empty($event['banner']) ? "admin/" . $event['banner'] : "client/files/default_event.jpg";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= htmlspecialchars($event['title']) ?> | E-Tickets</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<style>
body { background:#f8f9fa; }
.event-row { display:flex; flex-wrap:wrap; gap:2rem; margin:2rem 0; }
.event-banner { flex:1 1 300px; max-width:450px; border-radius:12px; object-fit:cover; width:100%; height:auto; }
.event-content { flex:2 1 500px; }
.ticket-card { border:1px solid #eee; border-radius:10px; padding:1rem; margin-bottom:1rem; background:#fff; display:flex; justify-content:space-between; align-items:center; }
.ticket-card.soldout { opacity:0.5; pointer-events:none; }
.summary-card { border-radius:10px; background:#fff; padding:1.5rem; box-shadow:0 3px 10px rgba(0,0,0,0.1); margin-top:1rem; }
.btn-counter { width:35px; height:35px; border-radius:5px; }

/* Payment Modal */
.custom-modal .modal-content { border-radius:10px; padding:2rem; }
.modal-lg { max-width:800px; }
.payment-methods { display:flex; flex-direction:column; gap:1rem; }
.payment-option { border:1px solid #ccc; padding:0.8rem 1rem; border-radius:8px; display:flex; align-items:center; justify-content:space-between; cursor:pointer; }
.payment-option.active { border-color:#198754; background:#e9f7ef; }
.check-icon { color:#198754; font-size:1rem; }
.terms-text p { margin-bottom:0.4rem; }
input.form-control { border-radius:8px; }
#completePaymentBtn { background-color:#ffc107; color:black; border:none; }
#completePaymentBtn:disabled { opacity:0.6; }
.text-error { font-size:0.85rem; color:red; display:none; }
</style>
</head>
<body>

<div class="container my-5">
  <div class="event-row">
    <!-- Banner -->
    <img src="<?= htmlspecialchars($bannerPath) ?>" alt="Event Banner" class="event-banner"/>

    <!-- Content -->
    <div class="event-content">
      <h2><?= htmlspecialchars($event['title']) ?></h2>
      <p><strong><?= date("d M Y", strtotime($event['event_date'])) ?></strong> • <?= htmlspecialchars($event['location']) ?></p>
      <?php if(!empty($event['organized_by'])): ?>
        <p><em>Organized by: <?= htmlspecialchars($event['organized_by']) ?></em></p>
      <?php endif; ?>
      <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>

      <hr>
      <h4>Tickets</h4>
      <form id="ticketForm">
        <?php foreach($tickets as $t): ?>
          <div class="ticket-card <?= $t['balance'] <= 0 ? 'soldout' : '' ?>" 
              data-price="<?= $t['final_price'] ?>" 
              data-original="<?= $t['price'] ?>"
              data-discount="<?= $t['discount_percent'] ?>"
              data-balance="<?= $t['balance'] ?>">
            <div>
              <h6><?= htmlspecialchars($t['type']) ?></h6>
              <small>
                <?php if($t['discount_percent'] > 0): ?>
                  <span class="text-decoration-line-through text-muted">KES <?= number_format($t['price'],2) ?></span>
                  <span class="text-success">KES <?= number_format($t['final_price'],2) ?> (<?= $t['discount_percent'] ?>% off)</span>
                <?php else: ?>
                  KES <?= number_format($t['price'],2) ?>
                <?php endif; ?>
              </small><br>
              <?php if($t['balance']<=0): ?><span class="text-danger">Sold Out</span><?php endif; ?>
            </div>
            <div class="d-flex align-items-center">
              <button type="button" class="btn btn-outline-secondary btn-counter minus">-</button>
              <input type="text" class="form-control text-center mx-2 qty-input" name="<?= $t['id'] ?>" value="0" readonly style="width:50px;">
              <button type="button" class="btn btn-outline-primary btn-counter plus">+</button>
            </div>
          </div>
        <?php endforeach; ?>
      </form>

      <div class="summary-card">
        <h5>Summary</h5>
        <p>Tickets: <span id="totalTickets">0</span></p>
        <p>Total: KES <span id="grandTotal">0</span></p>
        <button type="button" class="btn btn-warning w-100 mt-2" id="purchaseBtn">Purchase Tickets</button>
      </div>
    </div>
  </div>
</div>


<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered custom-modal">
    <div class="modal-content">
      <div class="modal-body">
        <div class="row">
          
          <!-- LEFT: Order Summary -->
          <div class="col-md-5 border-end">
            <div class="p-3 bg-light rounded">
              <h6 class="text-uppercase text-muted mb-3">Order Summary</h6>
              <h5 class="fw-bold mb-3"><?= htmlspecialchars($event['title']) ?></h5>
              <p class="small text-muted mb-4">
                <?= date("d M Y", strtotime($event['event_date'])) ?> • 
                <?= htmlspecialchars($event['location']) ?>
              </p>

              <div id="ticketSummary"></div>
              <hr>
              <div class="d-flex justify-content-between">
                <span>Processing Fee</span>
                 <strong id="processingFee">KES 0</strong>
              </div>
              <div class="d-flex justify-content-between">
                 <span id="discountLabel">Discount</span>
                   <strong id="discountAmount">KES 0</strong>
              </div>

              <hr>
              <div class="d-flex justify-content-between text-success">
                <span class="fw-bold">TOTAL</span>
                <h4 class="fw-bold">KES <span id="checkoutTotal">0</span></h4>
              </div>
            </div>
          </div>

          <!-- RIGHT: Payment -->
          <div class="col-md-7 ps-4">
            <h5 class="mb-3">Pay with</h5>

            <div class="payment-methods mb-4">
              <div class="payment-option active">
                <span>MPESA</span><span class="check-icon">✔️</span>
              </div>
              <div class="payment-option text-muted">
                <span>VISA / Mastercard</span>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Phone number*</label>
              <input type="text" class="form-control" id="phoneInput" placeholder="2547xxxxxxxx">
              <div class="text-error" id="phoneError">Enter a valid phone number (10-13 digits).</div>
            </div>

            <div class="mb-3">
              <label class="form-label">Email*</label>
              <input type="email" class="form-control" id="emailInput" placeholder="james@example.com">
            </div>

            <div class="terms-text mb-2 small">
              <p>🎟 Ticket(s) cannot be cancelled or refunded after purchase.</p>
              <p>🔄 Change of ticket is not allowed.</p>
              <p>📹 By purchasing, you consent to being recorded for promotional & archival purposes.</p>
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="termsCheck">
              <label class="form-check-label small" for="termsCheck">
                I agree to the Terms and Conditions and Privacy Policy.
              </label>
            </div>

            <div class="d-flex justify-content-between">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button class="btn btn-warning" id="completePaymentBtn">Complete Payment</button>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function updateSummary(){
  let total = 0;
  let ticketsCount = 0;
  document.querySelectorAll('.qty-input').forEach(input => {
    const qty = parseInt(input.value || 0);
    if(qty > 0){
      const price = parseFloat(input.closest('.ticket-card').dataset.price);
      total += qty * price;
      ticketsCount += qty;
    }
  });
  document.getElementById('totalTickets').textContent = ticketsCount;
  document.getElementById('grandTotal').textContent = total.toFixed(0);
}

function updateButtons() {
  document.querySelectorAll('.ticket-card').forEach(card => {
    const balance = parseInt(card.dataset.balance);
    const input = card.querySelector('.qty-input');
    const plusBtn = card.querySelector('.plus');
    const minusBtn = card.querySelector('.minus');
    let currentVal = parseInt(input.value || 0);

    plusBtn.disabled = currentVal >= balance;
    minusBtn.disabled = currentVal <= 0;
  });
}

// Plus button handler
document.querySelectorAll('.plus').forEach(btn => btn.addEventListener('click', () => {
  const card = btn.closest('.ticket-card');
  const input = card.querySelector('.qty-input');
  const balance = parseInt(card.dataset.balance);
  let currentVal = parseInt(input.value || 0);

  if(currentVal < balance) {
    input.value = currentVal + 1;
    updateSummary();
    updateButtons();
  } else {
    Swal.fire('Limit reached', 'No more tickets available for this type.', 'info');
  }
}));

// Minus button handler
document.querySelectorAll('.minus').forEach(btn => btn.addEventListener('click', () => {
  const input = btn.closest('.ticket-card').querySelector('.qty-input');
  let currentVal = parseInt(input.value || 0);
  if(currentVal > 0) {
    input.value = currentVal - 1;
    updateSummary();
    updateButtons();
  }
}));

updateButtons();

document.getElementById('purchaseBtn').addEventListener('click', () => {
  const tickets = {};
  let summaryHTML = '';
  let subtotal = 0, discountTotal = 0, grandTotal = 0;

  document.querySelectorAll('.qty-input').forEach(input => {
    const qty = parseInt(input.value || 0);
    if (qty > 0) {
      const card = input.closest('.ticket-card');
      const label = card.querySelector('h6').textContent;
      const original = parseFloat(card.dataset.original);
      const price = parseFloat(card.dataset.price); // final price after discount
      const subtotalItem = qty * original;
      const totalItem = qty * price;

      subtotal += subtotalItem;
      discountTotal += (subtotalItem - totalItem);
      grandTotal += totalItem;

      summaryHTML += `<p>${qty} x ${label} 
        <span class="float-end">
          KES ${totalItem.toFixed(0)}
        </span><br>
        <small class="text-muted">Saved KES ${(subtotalItem - totalItem).toFixed(0)}</small>
      </p>`;
      tickets[input.name] = qty;
    }
  });

  if (Object.keys(tickets).length === 0) return alert('Select at least one ticket');

  window.selectedTickets = tickets;
  document.getElementById('ticketSummary').innerHTML = summaryHTML;

  // Update discount + totals in modal
  // Processing Fee (optional: set to % or fixed)
let processingFee = 0; 
document.getElementById('processingFee').textContent = 'KES ' + processingFee.toFixed(0);

// Discount row
document.getElementById('discountLabel').textContent = 'Discount (' + 
  (subtotal > 0 ? Math.round((discountTotal / subtotal) * 100) : 0) + '%)';
document.getElementById('discountAmount').textContent = 'KES ' + discountTotal.toFixed(0);

// Checkout total
document.getElementById('checkoutTotal').textContent = grandTotal.toFixed(0);


  new bootstrap.Modal(document.getElementById('paymentModal')).show();
});


document.getElementById('completePaymentBtn').addEventListener('click', async () => {
  const phone = document.getElementById('phoneInput').value.trim().replace(/\D/g, '');
  const email = document.getElementById('emailInput').value.trim();
  const tickets = window.selectedTickets || {};
  const amount = parseInt(document.getElementById('checkoutTotal').textContent || 0);

  const phoneError = document.getElementById('phoneError');
  if (!/^\d{10,13}$/.test(phone)) {
    phoneError.style.display = 'block';
    return;
  } else phoneError.style.display = 'none';

  if (!document.getElementById('termsCheck').checked) {
    return alert('Please agree to the terms and conditions.');
  }

  const external_reference = 'INV-' + Date.now() + '-' + Math.floor(Math.random() * 10000);

  const payload = {
    phone_number: phone,
    amount: amount,
    provider: 'm-pesa',
    external_reference: external_reference,
    customer_name: email || 'E-Ticket User',
    callback_url: 'https://e-tickets.3dollarweb.co.ke/payment_callback.php',
    event_id: <?= json_encode($event_id) ?>,
    tickets: tickets
  };

  const btn = document.getElementById('completePaymentBtn');
  btn.disabled = true;
  btn.textContent = 'Processing...';

  try {
    const res = await fetch('stk_push.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    btn.disabled = false;
    btn.textContent = 'Complete Payment';

    if (data.success) {
      Swal.fire({
        title: 'Waiting for payment confirmation...',
        didOpen: () => Swal.showLoading(),
        allowOutsideClick: false,
        allowEscapeKey: false
      });

      let attempts = 0;
      const maxAttempts = 40;

      const pollPaymentStatus = (externalRef) => {
        fetch(`payment_status.php?external_reference=${externalRef}`)
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              const status = data.status.toLowerCase();
              if (status === 'completed') {
                Swal.fire({
                  icon:'success',
                  title:'Payment Successful',
                  text:'Your payment was received and tickets will be sent to your email.'
                }).then(()=> location.reload());
              } else if (status === 'failed' || status === 'cancelled') {
                Swal.fire({icon:'error', title:'Payment Failed', text:'Payment failed or was cancelled. Please try again.'});
              } else {
                attempts++;
                if (attempts < maxAttempts) setTimeout(()=> pollPaymentStatus(externalRef), 3000);
                else Swal.fire({icon:'warning', title:'Timeout', text:'Payment confirmation is taking longer than expected. Please check your payment status later.'});
              }
            } else Swal.fire('Error', data.message || 'Unable to get payment status.', 'error');
          })
          .catch(()=>{
            attempts++;
            if (attempts < maxAttempts) setTimeout(()=> pollPaymentStatus(externalRef), 3000);
            else Swal.fire('Error','Network error while checking payment status.','error');
          });
      };
      pollPaymentStatus(external_reference);
    } else Swal.fire('Error', data.message || 'Failed to initiate payment.', 'error');
  } catch (e) {
    btn.disabled = false;
    btn.textContent = 'Complete Payment';
    Swal.fire('Error', 'Network error during payment request.', 'error');
  }
});
</script>



<?php include("footer.php"); ?>

</body>
</html>

</body>
</html>
