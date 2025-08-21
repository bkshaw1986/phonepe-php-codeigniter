<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Redirecting to Payment Gateway | TripBibo CRM</title>
  <link rel="icon" href="<?php echo base_url();?>assets/images/favicon.png" type="image/x-icon" />
  <link rel="apple-touch-icon" href="<?php echo base_url();?>assets/images/apple-touch-icon.png" />
  <link rel="shortcut icon" href="<?php echo base_url();?>assets/images/favicon.png" type="image/x-icon" />
  <meta property="og:image" content="<?php echo base_url();?>assets/images/og-images/home.jpg" />
  <meta property="og:image:secure_url" content="<?php echo base_url();?>assets/images/og-images/home.jpg" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/css/style.css" />
</head>
<body class="d-flex align-items-center" style="min-height:100vh;">
  <div class="container text-center">
    <div class="spinner-border text-primary-tt mb-3" role="status" style="width:3rem;height:3rem;"></div>
    <h1 class="h4">Redirecting to Payment Gateway</h1>
    <p class="small-muted">Please wait while we redirect you to our secure payment partner..</p>
    <form id="autoSubmit" action="https://api.phonepe.com/apis/hermes/pg/v1/pay" method="post">
      <!-- hidden params you generated server-side -->
      <!-- <input type="hidden" name="request" value="..."> -->
      <!-- <input type="hidden" name="checksum" value="..."> -->
      <noscript>
        <button class="btn btn-primary-tt mt-3" type="submit">Continue</button>
      </noscript>
    </form>
  </div>
  <script>
    // document.getElementById('autoSubmit').submit();
  </script>
</body>
</html>
