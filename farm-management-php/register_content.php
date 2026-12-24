<div class="container mt-4">

    <h3 class="text-center bg-success text-white">
        <span>Register Farmers Details</span>
    </h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION["farmer_message"])): ?>
        <div class="alert alert-success">
            <?php
            echo htmlspecialchars($_SESSION["farmer_message"]);
            unset($_SESSION["farmer_message"]);
            ?>
        </div>
    <?php endif; ?>

    <br>

    <div class="row">
        <div class="col-md-4"></div>

        <div class="col-md-4">

            <form action="register.php" method="post" id="farmerForm">

                <div class="form-group">
                    <label for="farmername">Farmer Name</label>
                    <input type="text" class="form-control"
                           name="farmername" id="farmername" required>
                </div>
                <br>

                <div class="form-group">
                    <label for="adharnumber">Aadhaar Number</label>
                    <input type="text" class="form-control"
                           name="adharnumber" id="adharnumber"
                           maxlength="12" required>
                </div>
                <br>

                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" class="form-control"
                           name="age" id="age" min="18" max="100" required>
                </div>
                <br>

                <div class="form-group">
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="" selected disabled>Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                <br>

                <div class="form-group">
                    <label for="phonenumber">Phone Number</label>
                    <input type="text" class="form-control"
                           name="phonenumber" id="phonenumber"
                           maxlength="10" required>
                </div>
                <br>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea class="form-control"
                              name="address" id="address" required></textarea>
                </div>
                <br>

                <div class="form-group">
                    <select class="form-control" id="farmingtype"
                            name="farmingtype" required>
                        <option value="" selected disabled>Select Farming</option>

                        <?php foreach ($farmingTypes as $type): ?>
                            <option value="<?php echo htmlspecialchars($type); ?>">
                                <?php echo htmlspecialchars($type); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>
                <br>

                <button type="submit" class="btn btn-success btn-block">
                    Save Records
                </button>

            </form>

            <br><br>

        </div>

        <div class="col-md-4"></div>
    </div>
</div>

<script>
document.getElementById("farmerForm").addEventListener("submit", function(event) {

    let name = document.getElementById("farmername").value.trim();
    let aadhaar = document.getElementById("adharnumber").value.trim();
    let age = document.getElementById("age").value;
    let phone = document.getElementById("phonenumber").value.trim();
    let address = document.getElementById("address").value.trim();

    let gender = document.getElementById("gender").value;
    let farming = document.getElementById("farmingtype").value;

    if (!/^[A-Za-z ]+$/.test(name)) {
        alert("Please enter a valid farmer name.");
        event.preventDefault();
        return;
    }

    if (!/^[0-9]{12}$/.test(aadhaar)) {
        alert("Aadhaar number must contain exactly 12 digits.");
        event.preventDefault();
        return;
    }

    if (age === "" || Number(age) < 18 || Number(age) > 100) {
        alert("Age must be between 18 and 100.");
        event.preventDefault();
        return;
    }

    if (gender === "") {
        alert("Please select gender.");
        event.preventDefault();
        return;
    }

    if (!/^[0-9]{10}$/.test(phone)) {
        alert("Phone number must contain exactly 10 digits.");
        event.preventDefault();
        return;
    }

    if (address.length < 5) {
        alert("Please enter a valid address.");
        event.preventDefault();
        return;
    }

    if (farming === "") {
        alert("Please select farming type.");
        event.preventDefault();
        return;
    }

});
</script>
