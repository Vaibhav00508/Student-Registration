
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <main class="page">

        <section class="form-card">
            <div class="brand-mark">SR</div>
            <p class="eyebrow">STUDENT PORTAL</p>
            <h1>Student Registration</h1>
            <p class="subtitle">Fill in your details to complete your application.</p>

            <form id="registrationForm" novalidate>

                <div class="form-grid">

                    <div class="field">
                        <label for="full_name">Full name <span>*</span></label>
                        <input type="text" id="full_name" name="full_name"
                               placeholder="Enter your full name"
                               required maxlength="80">
                    </div>

                    <div class="field">
                        <label for="email">Email address <span>*</span></label>
                        <input type="email" id="email" name="email"
                               placeholder="name@example.com"
                               required maxlength="120">
                    </div>

                    <div class="field">
                        <label for="phone">Phone number <span>*</span></label>
                        <input type="tel" id="phone" name="phone"
                               placeholder="10-digit mobile number"
                               required inputmode="numeric" maxlength="10">
                    </div>

                    <div class="field">
                        <label for="dob">Date of birth <span>*</span></label>
                        <input type="date" id="dob" name="dob" required>
                    </div>

                    <div class="field">
                        <label for="gender">Gender <span>*</span></label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="course">Course <span>*</span></label>
                        <select id="course" name="course" required>
                            <option value="">Select course</option>
                            <option value="B.E. Computer Science and Engineering">B.E. Computer Science and Engineering</option>
                            <option value="B.E. Information Science and Engineering">B.E. Information Science and Engineering</option>
                            <option value="B.E. Electronics and Communication">B.E. Electronics and Communication</option>
                            <option value="B.E. Mechanical Engineering">B.E. Mechanical Engineering</option>
                            <option value="BCA">BCA</option>
                            <option value="BBA">BBA</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="field full-width">
                        <label for="address">Address <span>*</span></label>
                        <textarea id="address" name="address" rows="3"
                                  placeholder="Enter your residential address"
                                  required maxlength="300"></textarea>
                    </div>

                </div>

                <p class="required-note">Fields marked * are required.</p>

                <div id="message" class="message" role="alert" aria-live="polite"></div>

                <button type="submit" id="submitBtn">
                    Submit application <span aria-hidden="true">→</span>
                </button>

            </form>
        </section>

        <!-- Registration result -->
        <section id="resultCard" class="result-card" hidden aria-live="polite">

            <div class="success-icon">✓</div>
            <p class="eyebrow">APPLICATION RECEIVED</p>
            <h2>Registration successful!</h2>
            <p class="subtitle">The information you submitted is displayed below.</p>

            <div id="submittedDetails" class="details-grid"></div>

            <div class="result-actions">
                <button type="button" class="secondary-btn" id="printRegistration">
                    Print Registration
                </button>

                <button type="button" class="secondary-btn" id="newRegistration">
                    Register another student
                </button>
            </div>

        </section>

        <footer>
            Student Registration Portal · Web Programming Assignment
            · <a href="registrations.php">View registrants (admin)</a>
        </footer>

    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="assets/script.js"></script>

</body>
</html>
