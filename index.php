<?php
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $address = $_POST['address'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Online Registration Form</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>

body {
    font-family: Arial;
    background-color: #f2f2f2;
    margin: 0;
}

.container {
    width: 450px;
    margin: 40px auto;
    background-color: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
}

h2 {
    text-align: center;
    color: #2c3e50;
}

label {
    display: block;
    margin-top: 12px;
}

input, select, textarea {
    width: 100%;
    padding: 9px;
    margin-top: 5px;
    box-sizing: border-box;
    border: 1px solid gray;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background-color: #2c3e50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #34495e;
}

.result {
    width: 450px;
    margin: 20px auto;
    padding: 25px;
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
}

.result p {
    padding: 8px;
    background-color: #f2f2f2;
}

</style>

<script>

$(document).ready(function() {

    $("#registrationForm").submit(function() {

        if($("#name").val() == "" ||
           $("#email").val() == "" ||
           $("#phone").val() == "" ||
           $("#address").val() == "") {

            alert("Please fill all the fields");
            return false;
        }

        return true;

    });

});

</script>

</head>

<body>

<div class="container">

<h2>Online Registration Form</h2>

<form id="registrationForm" method="POST">

<label>Name:</label>
<input type="text" name="name" id="name" required>

<label>Email:</label>
<input type="email" name="email" id="email" required>

<label>Phone:</label>
<input type="text" name="phone" id="phone" required>

<label>Gender:</label>
<select name="gender" required>
    <option value="">Select Gender</option>
    <option>Male</option>
    <option>Female</option>
</select>

<label>Course:</label>
<select name="course" required>
    <option value="">Select Course</option>
    <option>Computer Science</option>
    <option>Information Science</option>
    <option>Electronics</option>
    <option>Mechanical</option>
    <option>Civil</option>
</select>

<label>Address:</label>
<textarea name="address" id="address" rows="3" required></textarea>

<button type="submit" name="submit">Submit</button>

</form>

</div>

<?php

if(isset($_POST['submit'])) {

?>

<div class="result">

<h2>Registration Successful!</h2>

<p><b>Name:</b> <?php echo htmlspecialchars($name); ?></p>

<p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>

<p><b>Phone:</b> <?php echo htmlspecialchars($phone); ?></p>

<p><b>Gender:</b> <?php echo htmlspecialchars($gender); ?></p>

<p><b>Course:</b> <?php echo htmlspecialchars($course); ?></p>

<p><b>Address:</b> <?php echo htmlspecialchars($address); ?></p>

</div>

<?php
}
?>

</body>
</html>