<?php defined('BASEPATH') OR exit('No direct script access allowed');?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>404 - Page Not Found | TripBibo CRM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="https://www.tripbibocrm.in/assets/images/favicon.png" type="image/x-icon" />
  <link rel="apple-touch-icon" href="https://www.tripbibocrm.in/assets/images/apple-touch-icon.png">
  <link rel="shortcut icon" href="https://www.tripbibocrm.in/assets/images/favicon.png" type="image/x-icon">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      color: #03314b;
    }
    .error-container {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      flex-direction: column;
    }
    .error-code {
      font-size: 120px;
      font-weight: 800;
      color: #cc3b09;
    }
    .error-text {
      font-size: 24px;
      margin-bottom: 30px;
    }
    .btn-custom {
      background-color: #cc3b09;
      color: #fff;
      border: none;
    }
    .btn-custom:hover {
      background-color: #a33007;
    }
  </style>
</head>
<body>

  <div class="container error-container">
    <div class="error-code">404</div>
    <div class="error-text">Oops! The page you're looking for doesn't exist.</div>
    <a href="https://www.tripbibocrm.in/" class="btn btn-custom px-4 py-2" title="Go Back Home">Go Back Home</a>
  </div>

</body>
</html>
