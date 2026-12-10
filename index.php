
<?php
$submitted = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $city = trim($_POST["city"] ?? "");

    $qualifications = ["PUC", "Diploma", "UG", "PG"];
    $departments = ["Computer Science", "Information Science", "Electronics", "Mechanical", "Civil"];

    if (
        strlen($name) >= 3 &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        preg_match('/^[0-9]{10}$/', $mobile) &&
        DateTime::createFromFormat('Y-m-d', $dob) &&
        in_array($gender, ["Male", "Female", "Other"], true) &&
        in_array($qualification, $qualifications, true) &&
        in_array($department, $departments, true) &&
        $city !== ""
    ) {
        $submitted = true;
    } else {
        $error = "Please enter valid details in all fields.";
    }
}

function safe($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Admission Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e9eff5;
            padding: 35px 15px;
        }

        .form-box {
            max-width: 650px;
            margin: auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 25px rgba(0,0,0,0.12);
        }

        .header {
            background: #173b57;
            color: white;
            text-align: center;
            padding: 30px 15px;
        }

        .header h1 {
            margin-bottom: 10px;
            font-size: 27px;
        }

        .header p {
            color: #d5e4ee;
        }

        .form-content {
            padding: 30px;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .field {
            flex: 1;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #173b57;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5df;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #1783b8;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #1783b8;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 17px;
            cursor: pointer;
        }

        button:hover {
            background: #12648d;
        }

        .success {
            text-align: center;
            color: #16834a;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .details {
            background: #f3f7fa;
            padding: 20px;
            border-radius: 10px;
        }

        .details p {
            padding: 12px;
            border-bottom: 1px solid #dce4eb;
            color: #333;
        }

        .back {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #173b57;
            color: white;
            padding: 13px;
            margin-top: 20px;
            border-radius: 7px;
        }

        .error {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        @media(max-width: 550px) {
            .row {
                flex-direction: column;
                gap: 0;
            }

            .form-content {
                padding: 20px;
            }
        }
    </style>

    <script>
        $(document).ready(function() {

            $("#admissionForm").submit(function(event) {

                let name = $("#name").val().trim();
                let mobile = $("#mobile").val().trim();
                let email = $("#email").val().trim();

                if (name.length < 3) {
                    alert("Please enter a valid name");
                    event.preventDefault();
                    return;
                }

                if (!/^[0-9]{10}$/.test(mobile)) {
                    alert("Mobile number must contain 10 digits");
                    event.preventDefault();
                    return;
                }

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    alert("Please enter a valid email");
                    event.preventDefault();
                    return;
                }

            });

        });
    </script>
</head>

<body>

<div class="form-box">

    <div class="header">
        <h1>Student Admission Portal</h1>
        <p>Online College Admission Application</p>
    </div>

    <div class="form-content">

    <?php if ($submitted) { ?>

        <h2 class="success">Application Submitted Successfully!</h2>

        <div class="details">

            <p><b>Student Name:</b> <?php echo safe($name); ?></p>

            <p><b>Email:</b> <?php echo safe($email); ?></p>

            <p><b>Mobile Number:</b> <?php echo safe($mobile); ?></p>

            <p><b>Date of Birth:</b> <?php echo safe($dob); ?></p>

            <p><b>Gender:</b> <?php echo safe($gender); ?></p>

            <p><b>Qualification:</b> <?php echo safe($qualification); ?></p>

            <p><b>Department:</b> <?php echo safe($department); ?></p>

            <p><b>City:</b> <?php echo safe($city); ?></p>

        </div>

        <a href="admission.php" class="back">New Application</a>

    <?php } else { ?>

        <h2 style="color:#173b57; margin-bottom:20px;">
            Application Form
        </h2>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo safe($error); ?></p>
        <?php } ?>

        <form method="POST" id="admissionForm">

            <div class="field">
                <label>Student Name</label>
                <input type="text" name="name" id="name"
                       placeholder="Enter student name" required>
            </div>

            <div class="row">

                <div class="field">
                    <label>Email Address</label>
                    <input type="email" name="email" id="email"
                           placeholder="Enter email" required>
                </div>

                <div class="field">
                    <label>Mobile Number</label>
                    <input type="tel" name="mobile" id="mobile"
                           placeholder="10 digit number"
                           pattern="[0-9]{10}" required>
                </div>

            </div>

            <div class="row">

                <div class="field">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" required>
                </div>

                <div class="field">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Choose Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

            </div>

            <div class="field">
                <label>Previous Qualification</label>
                <select name="qualification" required>
                    <option value="">Select Qualification</option>
                    <option value="PUC">PUC</option>
                    <option value="Diploma">Diploma</option>
                    <option value="UG">Undergraduate</option>
                    <option value="PG">Postgraduate</option>
                </select>
            </div>

            <div class="field">
                <label>Select Department</label>
                <select name="department" required>
                    <option value="">Select Department</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Information Science">Information Science</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Mechanical">Mechanical</option>
                    <option value="Civil">Civil</option>
                </select>
            </div>

            <div class="field">
                <label>City</label>
                <input type="text" name="city"
                       placeholder="Enter your city" required>
            </div>

            <button type="submit">Submit Application</button>

        </form>

    <?php } ?>

    </div>
</div>

</body>
</html>
