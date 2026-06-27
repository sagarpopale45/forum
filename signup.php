<!-- <div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signupModalLabel">Signup to weDiscuss Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">

                </button>
            </div>
            <form action="_handleSignup.php" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="exampleInputEmail1" class="my-2">Username</label>
                        <input type="text" class="form-control" id="signupUser" name="signupUser"
                            aria-describedby="emailHelp">
                    </div>
                    <div class="form-group" style="margin-top: 20px;">
                        <label for="exampleInputPassword1" class="my-2">Password</label>
                        <input type="password" class="form-control" id="signupPassword" name="signupPassword">
                    </div>
                    <div class="form-group" style="margin-top: 20px;">
                        <label for="exampleInputPassword1" class="my-2">Confirm Password</label>
                        <input type="password" class="form-control" id="signupcPassword" name="signupcPassword">
                    </div>

                    <button type="submit" class="btn btn-dark" style="margin-top: 20px;">Signup</button>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <p>Already Have an Account? <a
                            class="text-primary text-decoration-none .hover-text-decoration-underline" type="button"
                            data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></p>
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div> -->

<div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signupModalLabel">Signup to weDiscuss Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <!-- Added an id and an onsubmit trigger to the form -->
            <form id="igSignupForm" action="_handleSignup.php" method="post" onsubmit="return validateIgPassword()">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="signupUser" class="my-2">Username</label>
                        <input type="text" class="form-control" id="signupUser" name="signupUser"
                            aria-describedby="emailHelp" required>
                    </div>
                    <div class="form-group" style="margin-top: 20px;">
                        <label for="signupPassword" class="my-2">Password</label>
                        <input type="password" class="form-control" id="signupPassword" name="signupPassword" required>
                        <small class="text-muted d-block mt-1">Must be at least 6 characters and include a mix of letters, numbers, and symbols.</small>
                    </div>
                    <div class="form-group" style="margin-top: 20px;">
                        <label for="signupcPassword" class="my-2">Confirm Password</label>
                        <input type="password" class="form-control" id="signupcPassword" name="signupcPassword" required>
                    </div>

                    <!-- An error message block that shows up if they break Instagram's rules -->
                    <div id="passwordErrorMsg" class="alert alert-danger d-none" style="margin-top: 20px; font-size: 14px;"></div>

                    <button type="submit" class="btn btn-dark" style="margin-top: 20px;">Signup</button>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <p>Already Have an Account? <a
                            class="text-primary text-decoration-none .hover-text-decoration-underline" type="button"
                            data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></p>
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function validateIgPassword() {
    var password = document.getElementById('signupPassword').value;
    var cPassword = document.getElementById('signupcPassword').value;
    var errorDiv = document.getElementById('passwordErrorMsg');

    // Reset error message state
    errorDiv.classList.add('d-none');
    errorDiv.textContent = '';

    // Rule 1: Instagram requires at least 6 characters
    if (password.length < 6) {
        errorDiv.textContent = "Your password must be at least 6 characters long.";
        errorDiv.classList.remove('d-none');
        return false;
    }

    // Rule 2: Instagram complexity check (mix of letters, numbers, or punctuation)
    // This regular expression ensures it isn't JUST letters or JUST numbers
    var codeCheck = /^(?=.*[a-zA-Z])(?=.*\d|.*[!@#$%^&*(),.?":{}|<>]).+$/;
    if (!codeCheck.test(password)) {
        errorDiv.textContent = "Please choose a stronger password. Try a mix of letters, numbers, and symbols.";
        errorDiv.classList.remove('d-none');
        return false;
    }

    // Rule 3: Passwords must match
    if (password !== cPassword) {
        errorDiv.textContent = "Passwords do not match. Please try again.";
        errorDiv.classList.remove('d-none');
        return false;
    }

    return true; // Everything is good, submit the form!
}
</script>