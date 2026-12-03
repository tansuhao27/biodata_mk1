<!DOCTYPE html>
<html>
<head>
        <title>Student Biodata Form</title>
</head>
<body>
    <h2>Student Biodata Form</h2>

    <form action="proses.php" method="POST">

    <label>Student Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Matric Number:</label><br>
    <input type="text" name="matric" required><br><br>

    <label>Age:</label><br>
    <input type="text" name="age" required><br><br>

    <label>Birthday:</label><br>
    <input type="text" name="birthday" required><br><br>
    
    <label>Gender</label><br>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select><br><br>

    <label>Course:</label><br>
    <input type="text" name="course" required><br><br>

    <label>Phone number:</label><br>
    <input type="text" name="phone" required><br><br>

    <label>Address:</label><br>
    <textarea name="address" required></textarea><br><br>

    <button type="submit">Submit</button>

</body>
</html>
