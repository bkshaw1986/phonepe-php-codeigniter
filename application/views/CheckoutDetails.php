<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Review & Pay | TripBibo CRM</title>
  <link rel="icon" href="<?php echo base_url();?>assets/images/favicon.png" type="image/x-icon" />
  <link rel="apple-touch-icon" href="<?php echo base_url();?>assets/images/apple-touch-icon.png" />
  <link rel="shortcut icon" href="<?php echo base_url();?>assets/images/favicon.png" type="image/x-icon" />
  <meta property="og:image" content="<?php echo base_url();?>assets/images/og-images/home.jpg" />
  <meta property="og:image:secure_url" content="<?php echo base_url();?>assets/images/og-images/home.jpg" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/css/style.css" />
</head>
<body>
<nav class="navbar navbar-expand-lg bg-secondary-tt navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo base_url();?>">TripBibo CRM</a>
  </div>
</nav>

<header class="py-4 border-bottom">
  <div class="container d-flex justify-content-between align-items-center">
    <h1 class="h4 mb-0">Review & Pay</h1>
    <div class="stepper d-none d-md-flex align-items-center">
      <div class="step active"><span class="dot"></span><span>Plan</span></div>
      <div class="line"></div>
      <div class="step active"><span class="dot"></span><span>Details</span></div>
      <div class="line"></div>
      <div class="step active"><span class="dot"></span><span>Review & Pay</span></div>
    </div>
  </div>
</header>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card card-shadow mb-3">
          <div class="card-body">
            <h5 class="mb-3">Order</h5>
            <div class="d-flex justify-content-between">
              <div>
                <div class="fw-semibold">Startup Plan (Monthly)</div>
                <div class="small-muted">Includes WhatsApp notifications, unlimited agents, invoicing</div>
              </div>
              <div class="fw-bold">₹299.00</div>
            </div>
            <hr>
            <div class="d-flex justify-content-between small">
              <span>Service Fees</span><span>₹10.00</span>
            </div>
            <div class="d-flex justify-content-between">
              <span class="fw-bold">Total</span><span class="fw-bold">₹309.00</span>
            </div>
          </div>
        </div>

        <div class="card card-shadow">
          <div class="card-body">
            <h5 class="mb-3">Pay with</h5>
            <form action="<?php echo base_url();?>payment-initiate/" method="post">
              <!-- CSRF token -->
              <!-- hidden order fields: order_id, amount, merchant params -->
              <button type="submit" class="btn btn-primary-tt btn-lg w-100" name="btnPayNow" value="Pay Now">
                Pay Now
              </button>
            </form>
            <p class="small-muted mt-2">
              You will be redirected to payment gateway to complete your payment securely. After payment, you’ll be brought back to TripBibo.
            </p>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card card-shadow">
          <div class="card-body">
            <h6 class="mb-2">Billing To</h6>
            <div class="small">
              <div><strong>YatraCafeBiz Solutions</strong></div>
              <div>bkshaw1986backup@gmail.com · +91 9836141142</div>
              <div>Kolkata, IN</div>
            </div>
            <hr>
            <div class="small-muted">Order ID: TB-ORD-2025-000123</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<footer class="py-4 bg-light">
  <div class="container small text-center">© TripBibo 2016–2025</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
