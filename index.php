<?php
require_once './includes/header.php';
?>



<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-10">
      
<form method="post" action="receive.php" class="row g-3">
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" class="form-control" id="inputEmail4" name="email" required>
  </div>
  
  <div class="col-12">
    <label for="inputAddress" class="form-label">Address</label>
    <input type="text" class="form-control" id="inputAddress" name="address" required>
  </div>
  
  <div class="col-md-6">
    <label for="inputCity" class="form-label">City</label>
    <input type="text" class="form-control" id="inputCity" name="city" required>
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label">Province</label>
     <select id="inputState" class="form-select" name="province" required>
     <option selected disabled > Choose... </option>
     <option>Alberta</option>
     <option>British Columbia</option>
     <option>Manitoba</option>
     <option>New Brunswick</option>
     <option>Newfoundland and Labrador</option>
     <option>Nova Scotia</option>
     <option>Ontario</option>
     <option>Prince Edward Island</option>
     <option>Quebec</option>
     <option>Saskatchewan</option>
     <option>Northwest Territories</option>
     <option>Nunavut</option>
     <option>Yukon</option>
    </select>
  </div>
  <div class="col-md-2">
    <label for="inputZip" class="form-label">Postal Code</label>
    <input type="text" class="form-control" id="inputZip" name="postal_code"required>
  </div>
  
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Submit</button>
  </div>
</form>
<div class="container">
  <div class="row justify-content-center mt-5">
<div class="col-12 text-center">
<a href="viewrecords.php" class="btn btn-info w-100">View Record</a>
    </div>
  </div>
</div>
<div class="mt-3 d-flex">
        <div class="col-3 text-center fw-bold p-2" style="background-color:lightgreen; border-top-left-radius:8px; border-bottom-left-radius:8px;">
          Primary Key
        </div>
        <a href="delete.php" class="col-9 text-white fw-bold text-center p-2 text-decoration-none" style="background-color:red; border-top-right-radius:8px; border-bottom-right-radius:8px;">
          To delete a record, click this button
        </a>
      </div>

        </div>
    </div>
</div>

<?php
require_once './includes/footer.php';
?>