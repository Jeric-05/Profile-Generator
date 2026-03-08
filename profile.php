<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$languages = ["PHP", "JavaScript", "Python", "Java", "C++", "Ruby", "C#", "Go"];
$submitted = false;
$data = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = [
        'fullname' => htmlspecialchars(trim($_POST['fullname'])),
        'age' => htmlspecialchars(trim($_POST['age'])),
        'course' => htmlspecialchars(trim($_POST['course'])),
        'favorite' => htmlspecialchars($_POST['favorite']),
        'bio' => htmlspecialchars(trim($_POST['bio']))
    ];
    $submitted = true;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Profile Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card card-large">
        <h2>Student Profile Generator</h2>
        
        <form method="POST" onsubmit="return validateForm()">
            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" required>
            
            <label for="age">Age:</label>
            <input type="number" id="age" name="age" min="1" max="120" required>
            
            <label for="course">Course:</label>
            <input type="text" id="course" name="course" required>
            
            <label for="favorite">Favorite Programming Language:</label>
            <select id="favorite" name="favorite">
                <?php foreach ($languages as $lang): ?>
                    <option value="<?= $lang ?>"><?= $lang ?></option>
                <?php endforeach; ?>
            </select>
            
            <label for="bio">Short Bio:</label>
            <textarea id="bio" name="bio" rows="4" required></textarea>
            
            <button type="submit">Generate Profile</button>
        </form>
        
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        
        <?php if ($submitted): ?>
            <hr>
            <div class="profile-display">
                <h3>Generated Profile</h3>
                <p><strong>Name:</strong> <?= $data['fullname'] ?></p>
                <p><strong>Age:</strong> <?= $data['age'] ?></p>
                <p><strong>Course:</strong> <?= $data['course'] ?></p>
                <p><strong>Favorite Language:</strong> <?= $data['favorite'] ?></p>
                <p><strong>Bio:</strong> <?= nl2br($data['bio']) ?></p>
                
                <p class="<?= $data['age'] < 18 ? 'minor' : 'adult' ?>">
                    <strong>Status:</strong> <?= $data['age'] < 18 ? 'Minor Student' : 'Adult Student' ?>
                </p>
                
                <p>
                    <strong>Message:</strong> 
                    <?= $data['favorite'] == "PHP" ? 'Great! You are ready for OOP in PHP!' : 'You will soon learn OOP using PHP!' ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
    function validateForm() {
        const fields = ['fullname', 'age', 'course', 'bio'];
        for (let id of fields) {
            if (!document.getElementById(id).value.trim()) {
                alert('Please fill in all required fields.');
                return false;
            }
        }
        return true;
    }
    </script>
    
    <footer>
        <p>Student Profile Generator</p>
    </footer>
</body>
</html>