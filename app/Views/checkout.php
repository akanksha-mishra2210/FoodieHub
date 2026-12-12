<?php /** @var array $items */ /** @var float $subtotal */ /** @var float $fee */ /** @var float $total */ ?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<a href="<?= base_url('cart') ?>" class="btn btn-outline-secondary btn-sm mb-3">&larr; Back to cart</a>
<h3>Checkout</h3>

<div class="row">
  <div class="col-md-7 mb-3">
    <div class="card mb-3"><div class="card-body">
      <h5>Delivery details</h5>
      <input id="name" class="form-control mb-2" placeholder="Full name" value="<?= esc(session('name')) ?>">
      <input id="phone" class="form-control mb-2" placeholder="10-digit mobile number" maxlength="10">
      <textarea id="address" class="form-control" rows="3" placeholder="Full delivery address"></textarea>
    </div></div>

    <div class="card"><div class="card-body">
      <h5>Payment method</h5>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="pay_method" id="pm_online" value="online" checked>
        <label class="form-check-label" for="pm_online">Pay online (UPI / Card / Netbanking via Razorpay)</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="pay_method" id="pm_cod" value="cod">
        <label class="form-check-label" for="pm_cod">Cash on Delivery</label>
      </div>
    </div></div>
  </div>

  <div class="col-md-5">
    <div class="card"><div class="card-body">
      <h5>Order summary</h5>
      <?php foreach ($items as $i): ?>
        <div class="d-flex justify-content-between">
          <span><?= esc($i['name']) ?> × <?= $i['quantity'] ?></span>
          <span>₹<?= number_format($i['price'] * $i['quantity'], 2) ?></span>
        </div>
      <?php endforeach; ?>
      <hr>
      <div class="d-flex justify-content-between"><span>Subtotal</span><span>₹<?= number_format($subtotal, 2) ?></span></div>
      <div class="d-flex justify-content-between"><span>Delivery fee</span>
        <span><?= $fee > 0 ? '₹' . number_format($fee, 2) : '<span class="text-success fw-bold">FREE</span>' ?></span>
      </div>
      <div class="d-flex justify-content-between fw-bold mt-1"><span>Total</span><span>₹<?= number_format($total, 2) ?></span></div>
      <button id="payBtn" class="btn btn-danger w-100 mt-3"></button>
      <p class="text-muted small mt-2 mb-0">Demo project: online payments run in Razorpay test mode, so no real money is charged.</p>
    </div></div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var totalText = '₹<?= number_format($total, 2) ?>';

function method() { return $('input[name=pay_method]:checked').val(); }
function btnLabel() { return method() === 'cod' ? 'Place order (Cash on Delivery) ' + totalText : 'Pay ' + totalText; }
function resetBtn() { $('#payBtn').prop('disabled', false).text(btnLabel()); }

$('input[name=pay_method]').on('change', resetBtn);
resetBtn();

$('#payBtn').on('click', function () {
  var name = $('#name').val().trim(), phone = $('#phone').val().trim(), address = $('#address').val().trim();
  if (name.length < 3 || !/^[0-9]{10}$/.test(phone) || address.length < 10) {
    alert('Please enter your name, a 10-digit phone number and a full address.');
    return;
  }
  $('#payBtn').prop('disabled', true).text('Please wait...');

  // Cash on Delivery
  if (method() === 'cod') {
    $.ajax({
      url: '<?= base_url('checkout/cod') ?>', type: 'POST', dataType: 'json',
      data: csrfData({name: name, phone: phone, address: address}),
      success: function (res) {
        if (res.status === 'ok') { window.location = '<?= base_url('orders') ?>'; }
        else { alert(res.message); resetBtn(); }
      },
      error: function (xhr) { alert('Request failed (status ' + xhr.status + ')'); resetBtn(); }
    });
    return;
  }

  // Online payment with Razorpay
  $.ajax({
    url: '<?= base_url('checkout/create') ?>', type: 'POST', dataType: 'json',
    data: csrfData({name: name, phone: phone, address: address}),
    success: function (res) {
      if (res.status !== 'ok') { alert(res.message); resetBtn(); return; }

      var rzp = new Razorpay({
        key: res.key,
        amount: res.amount,
        currency: 'INR',
        name: 'FoodieHub',
        description: 'Food order #' + res.order_id,
        order_id: res.razorpay_order_id,
        prefill: {name: name, contact: phone},
        handler: function (r) {
          $.ajax({
            url: '<?= base_url('checkout/verify') ?>', type: 'POST', dataType: 'json',
            data: csrfData({
              order_id: res.order_id,
              razorpay_payment_id: r.razorpay_payment_id,
              razorpay_signature: r.razorpay_signature
            }),
            success: function (v) {
              if (v.status === 'ok') { window.location = '<?= base_url('orders') ?>'; }
              else { alert(v.message); resetBtn(); }
            },
            error: function () { alert('Could not verify the payment. Please contact support.'); resetBtn(); }
          });
        },
        modal: { ondismiss: resetBtn }
      });
      rzp.on('payment.failed', function (resp) { alert('Payment failed: ' + resp.error.description); resetBtn(); });
      rzp.open();
    },
    error: function (xhr) { alert('Request failed (status ' + xhr.status + ')'); resetBtn(); }
  });
});
</script>
<?= $this->endSection() ?>