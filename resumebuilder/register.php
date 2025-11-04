<?php
$title = "Register | Resume Builder";
require './assets/includes/header.php';
$fn->nonAuthPage();
?>
<div class="d-flex align-items-center" style="height:100vh">
    <div class="w-100">
        <main class="form-signin w-100 m-auto bg-white shadow rounded">
            <form method="post" action="actions/register.action.php" id="registerForm">
                <div class="d-flex gap-2 justify-content-center">
                    <img class="mb-4" src="./assets/images/logo.png" alt="" height="70">
                    <div>
                        <h1 class="h3 fw-normal my-1"><b>Resume</b> Builder</h1>
                        <p class="m-0">Create your new account</p>
                    </div>
                </div>

                <div class="form-floating">
                    <input type="text" class="form-control" name="full_name" id="floatingName" placeholder="" required>
                    <label for="floatingInput"><i class="bi bi-person"></i> Full Name</label>
                </div>

                <div class="form-floating">
                    <input type="email" class="form-control" name="email_id" id="floatingEmail"
                        placeholder="name@example.com" required>
                    <label for="floatingEmail">
                        <i class="bi bi-envelope"></i> Email Address
                    </label>
                    <div id="emailError" class="text-danger" style="display: none; font-size: 0.9em;">
                        Please enter a valid email address with an appropriate domain (e.g., gmail.com).
                    </div>
                </div>

                <div class="form-floating">
                    <input type="password" class="form-control" name="password" id="floatingPassword"
                        placeholder="Password" required>
                    <label for="floatingPassword"><i class="bi bi-key"></i> Password</label>
                </div>

                <button class="btn btn-primary w-100 py-2" type="submit"><i class="bi bi-person-plus-fill"></i> Register
                </button>
                <div class="d-flex justify-content-between my-3">
                    <a href="forgot-password.php" class="text-decoration-none">Forgot Password ?</a>
                    <a href="login.php" class="text-decoration-none">Login</a>
                </div>
            </form>
        </main>
    </div>
</div>

<?php
require './assets/includes/footer.php';
?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const emailInput = document.getElementById("floatingEmail");
    const emailError = document.getElementById("emailError");
    const form = document.getElementById("registerForm");

    form.addEventListener("submit", function(e) {
        const emailValue = emailInput.value.trim();
        const domainPattern =
            /@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com)$/; // Modify the domains you want to allow

        // Custom validation for the domain part of the email
        if (!domainPattern.test(emailValue)) {
            e.preventDefault(); // Prevent form submission
            emailError.style.display = "block"; // Show error message
        } else {
            emailError.style.display = "none"; // Hide error message
        }
    });

    // Real-time validation feedback for email
    emailInput.addEventListener("input", function() {
        const emailValue = emailInput.value.trim();
        const domainPattern = /@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com)$/;

        if (domainPattern.test(emailValue)) {
            emailError.style.display = "none"; // Hide error if valid domain
        }
    });
});
</script>