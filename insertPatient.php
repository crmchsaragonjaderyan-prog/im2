

<!-- Fullscreen Modal -->
<div class="modal fade" id="addPatients" tabindex="-1" aria-labelledby="addPatientsLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      
      <div class="modal-header bg-primary text-white">
        <h1 class="modal-title fs-4" id="addPatientsLabel">Add New Patient</h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <!-- Action points to backend/patient_code.php -->
      <form id="addPatientForm" action="backend/patient_code.php" method="POST" class="d-flex flex-column h-100">
        <div class="modal-body bg-light flex-grow-1">
          <div class="container py-4">
            <div class="row g-4">
              
              <!-- First Name -->
              <div class="col-md-6">
                <label for="first_name" class="form-label fw-bold">First Name</label>
                <input type="text" class="form-control form-control-lg" id="first_name" name="first_name" placeholder="John" required>
              </div>

              <!-- Last Name -->
              <div class="col-md-6">
                <label for="last_name" class="form-label fw-bold">Last Name</label>
                <input type="text" class="form-control form-control-lg" id="last_name" name="last_name" placeholder="Doe" required>
              </div>

              <!-- Gender -->
              <div class="col-md-6">
                <label for="gender" class="form-label fw-bold">Gender</label>
                <select class="form-select form-select-lg" id="gender" name="gender" required>
                  <option value="" selected disabled>Select gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <!-- Age -->
              <div class="col-md-6">
                <label for="age" class="form-label fw-bold">Age</label>
                <input type="number" class="form-control form-control-lg" id="age" name="age" placeholder="25" min="0" required>
              </div>

              <!-- Email -->
              <div class="col-12">
                <label for="email" class="form-label fw-bold">Email Address</label>
                <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="patient@example.com" required>
              </div>

              <!-- Address -->
              <div class="col-12">
                <label for="user_address" class="form-label fw-bold">Address</label>
                <textarea class="form-control form-control-lg" id="user_address" name="user_address" rows="3" placeholder="Street, City, State..." required></textarea>
              </div>

            </div>
          </div>
        </div>

        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="add_patient" class="btn btn-primary btn-lg px-4">Save Patient</button>
        </div>
      </form>

    </div>
  </div>
</div>