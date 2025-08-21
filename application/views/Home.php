<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Select Plan | TripBibo CRM</title>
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
    <div class="small text-white">Support: +91 9831099417</div>
  </div>
</nav>

<header class="py-4 border-bottom">
  <div class="container d-flex justify-content-between align-items-center">
    <h1 class="h4 mb-0">Choose Your Subscription</h1>
    <div class="stepper d-none d-md-flex align-items-center">
      <div class="step active"><span class="dot"></span><span>Plan</span></div>
      <div class="line"></div>
      <div class="step"><span class="dot"></span><span>Details</span></div>
      <div class="line"></div>
      <div class="step"><span class="dot"></span><span>Review & Pay</span></div>
    </div>
  </div>
</header>

<section class="py-5">
  <div class="container">
    <form action="<?php echo base_url();?>customer-details/" method="post" class="row g-4">
      <!-- CSRF token (CI3) -->
      <!-- <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>"> -->

      <div class="col-md-4">
        <div class="card card-shadow h-100">
          <div class="card-body">
            <h5 class="card-title">Basic</h5>
            <p class="small-muted">Manage Leads, Packages, Follow-ups, B2B Query, up to 5 Agents</p>
            <h3 class="mb-3">₹199 <span class="fs-6 text-muted">/month</span></h3>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="plan" id="plan199" value="basic_199" required>
              <label class="form-check-label" for="plan199">Select Basic</label>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-shadow h-100 border-2 border-warning">
          <div class="card-body">
            <div class="badge text-bg-warning text-dark mb-2">Best Value</div>
            <h5 class="card-title">Startup</h5>
            <p class="small-muted">All Basic + WhatsApp Notifications, Unlimited Agents, Invoicing, Support</p>
            <h3 class="mb-3">₹299 <span class="fs-6 text-muted">/month</span></h3>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="plan" id="plan299" value="startup_299" checked required>
              <label class="form-check-label" for="plan299">Select Startup</label>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-shadow h-100">
          <div class="card-body">
            <h5 class="card-title">Enterprise</h5>
            <p class="small-muted">All Startup + Call from CRM, Reports & Analysis, Account Manager</p>
            <h3 class="mb-3">₹499 <span class="fs-6 text-muted">/month</span></h3>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="plan" id="plan499" value="enterprise_499" required>
              <label class="form-check-label" for="plan499">Select Enterprise</label>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 d-flex justify-content-end">
        <button class="btn btn-primary-tt px-4" type="submit">Continue</button>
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
