<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="home.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-danger bg-danger">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="home.php"><h2>BLOOD BANK</h2></a>

        <!-- Navbar toggler for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Collapsible content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto"></ul> <!-- Empty for spacing -->

            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-white" href="home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="admin_loginPage.php">Admin</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="donor_loginPage.php">Donor</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="patient_loginPage.php">Patient</a></li>
            </ul>
        </div>
    </div>
</nav>



<div class="container-fluid mt-3">
            <div class="row g-4">
                <div class="col-md-3 col-lg-3 col-12"> 
                    <a href="admin_loginPage.php" class="text-decoration-none text-dark">
                        <div class="card p-3">
                            <h2><strong>Admin</strong></h2>
                            <span class="text-muted"></span>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-3 col-lg-3 col-12">
                    <a href="donor_loginPage.php" class="text-decoration-none text-dark">
                        <div class="card p-3">
                            <h2><strong>Donor</strong></h2>
                            <span class="text-muted"></span>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 col-lg-3 col-12">
                    <a href="patient_loginPage.php" class="text-decoration-none text-dark">
                        <div class="card p-3">
                            <h2><strong>Patient</strong></h2>
                            <span class="text-muted"></span>
                        </div>
                    </a>
                </div>
                
            </div>
        </div>
    </div>

    
    <div class="container-fluid">
    <div class="row main-row">
      
      <!-- Left Section -->
      <div class="col-md-6 left-section">
        <div class="content-wrapper">
          <p>After donating blood, the body works to replenish the blood loss. This stimulates the production of new blood cells and in turn, helps in maintaining good health.</p>
          <button onclick="window.location='donor_loginPage.php'" class="donate-btn">
            Donate Now
          </button>
        </div>
      </div>

      <!-- Right Section -->
      <div class="col-md-6 right-section">
        <h2 class="text-center">Compatible Blood Type Donation</h2>
        <table class="table table-bordered text-center mt-3">
          <thead>
            <tr>
              <th>Blood Type</th>
              <th>Donate Blood To</th>
            </tr>
          </thead>
          <tbody>
            <tr><td><strong>A+</strong></td><td>A+ AB+</td></tr>
            <tr><td><strong>O+</strong></td><td>O+ A+ B+ AB+</td></tr>
            <tr><td><strong>B+</strong></td><td>B+ AB+</td></tr>
            <tr><td><strong>AB+</strong></td><td>AB+</td></tr>
            <tr><td><strong>A-</strong></td><td>A+ A- AB+ AB-</td></tr>
            <tr><td><strong>O-</strong></td><td>Everyone</td></tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


