<?php require_once './includes/header.php'; ?>

<div class="container mt-4">
    <h1 style="color:red;">Testing....</h1>

    <form action="receive.php" method="POST" class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="col-12">
            <label class="form-label">Address</label>
            <!-- NOTE: name is Address (capital A) to match receive.php -->
            <input type="text" name="Address" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">City</label>
            <!-- name City (capital C) -->
            <input type="text" name="City" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Province</label>
            <!-- name Province (capital P) -->
            <select name="Province" class="form-select" required>
                <option value="" disabled selected>Choose...</option>
                <option>Ontario</option>
                <option>Alberta</option>
                <option>British Columbia</option>
                <option>Manitoba</option>
                <option>New Brunswick</option>
                <option>Newfoundland and Labrador</option>
                <option>Northwest Territories</option>
                <option>Nova Scotia</option>
                <option>Nunavut</option>
                <option>Prince Edward Island</option>
                <option>Quebec</option>
                <option>Saskatchewan</option>
                <option>Yukon</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Postal Code</label>
            <!-- name Postal_code (capital P) -->
            <input type="text" name="Postal_code" class="form-control" required>
        </div>

        <div class="col-12">
<!-- Submit Button -->
<div class="col-12">
    <button type="submit" class="btn btn-primary" 
            style="background:#5A3FFF; border:none; padding:10px 25px;">
        Submit
    </button>
</div>

<!-- FULL WIDTH BLUE BUTTON -->
<div class="col-12 mt-4">
    <a href="viewrecords.php" 
       class="btn btn-info w-100"
       style="background:#00C8F8; border:none; padding:12px 0; font-size:18px;">
        View Records
    </a>
</div>

<!-- TWO-COLOR BAR: Primary Key + Delete Button -->
<div class="col-12 mt-3 d-flex p-0">

    <!-- LEFT GREEN BAR -->
    <div style="background:#D5F4A3; width:30%; padding:12px; text-align:center; 
                font-weight:bold; border-radius:6px 0 0 6px;">
        Primary Key
    </div>

    <!-- RIGHT RED BUTTON -->
    <a href="viewrecords.php"
       style="background:#E53935; color:white; width:70%; padding:12px; 
              text-align:center; text-decoration:none; font-weight:bold;
              border-radius:0 6px 6px 0;">
        To delete a record, click this button
    </a>

</div>
