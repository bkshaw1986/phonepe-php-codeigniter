<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Details | TripBibo CRM</title>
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
    <h1 class="h4 mb-0">Customer Details</h1>
    <div class="stepper d-none d-md-flex align-items-center">
      <div class="step active"><span class="dot"></span><span>Plan</span></div>
      <div class="line"></div>
      <div class="step active"><span class="dot"></span><span>Details</span></div>
      <div class="line"></div>
      <div class="step"><span class="dot"></span><span>Review & Pay</span></div>
    </div>
  </div>
</header>

<section class="py-5">
  <div class="container">
    <form action="<?php echo base_url();?>checkout-details/" method="post" class="row g-4">
      <!-- CSRF token -->

      <div class="col-lg-8">
        <div class="card card-shadow">
          <div class="card-body">
            <h5 class="mb-3">Billing Information</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="Mohit Suri" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Agency Name</label>
                <input type="text" name="agency_name" class="form-control" value="YatraCafeBiz Solutions" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="bkshaw1986backup@gmail.com" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile</label>
                <input type="tel" name="mobile" pattern="[0-9]{10}" class="form-control" value="9836141142" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">GSTIN (Optional)</label>
                <input type="text" name="gstin" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="Kolkata" required>
              </div>
              <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" required>6/2H Cossipore Road</textarea>
              </div>
              <div class="col-12 form-check">
                <input class="form-check-input" type="checkbox" id="agree" required>
                <label class="form-check-label" for="agree">
                  I agree to the <a href="/terms" target="_blank">Terms & Conditions</a>.
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Order Summary -->
      <div class="col-lg-4">
        <div class="card card-shadow">
          <div class="card-body">
            <h5 class="mb-3">Order Summary</h5>
            <div class="d-flex justify-content-between">
              <span>Plan</span><strong class="text-end">Startup (Monthly)</strong>
            </div>
            <div class="d-flex justify-content-between">
              <span>Subtotal</span><strong>₹299.00</strong>
            </div>
            <div class="d-flex justify-content-between">
              <span>Service Fees</span><strong>₹10.00</strong>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <span class="fw-bold">Total</span><strong class="fw-bold">₹309.00</strong>
            </div>
            <button class="btn btn-primary-tt w-100 mt-3" type="submit">Continue to Review</button>
            <p class="small-muted mt-2">You’ll review & pay on the next step.</p>
          </div>
        </div>
      </div>

    </form>
  </div>
</section>

<footer class="py-4 bg-light">
  <div class="container small text-center">© TripBibo 2016–2025</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
