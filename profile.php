<?php

$fullname = $_POST['full_name'];
$age = $_POST['_Age'];
$course = $_POST['_course'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$bio = $_POST['message'];
$hobbies = $_POST['hobbies'];

$filename = $_FILES['fileToUpload']['name'];
$tempname = $_FILES['fileToUpload']['tmp_name'];

$dir = "markL/";
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$folder = $dir . $filename;
if (!empty($tempname)) {
    move_uploaded_file($tempname, $folder);
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .profile-card {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #007bff;
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }
        .info-group {
            text-align: left;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
        }
        .info-group strong {
            color: #007bff;
            width: 100px;
            display: inline-block;
        }
        .bio-section {
            text-align: left;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .tag {
            background: #e1f0ff;
            color: #007bff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.9em;
            margin-right: 5px;
        }
         .back-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="profile-card">
    <img src="<?php echo $folder; ?>" alt="Profile Picture" class="profile-img">
    
    <h1>User Profile</h1>

    <div class="info-group">
        <strong>Full Name:</strong> <?php echo $fullname; ?>
    </div>

    <div class="info-group">
        <strong>Age:</strong> <?php echo $age; ?>
    </div>

    <div class="info-group">
        <strong>Course:</strong> <?php echo $course; ?>
    </div>

    <div class="info-group">
        <strong>Email:</strong> <?php echo $email; ?>
    </div>

    <div class="info-group">
        <strong>Gender:</strong> <?php echo $gender; ?>
    </div>

    <div class="info-group">
        <strong>Hobbies:</strong>
        <?php 
        if (!empty($hobbies)) {
            foreach($hobbies as $h) {
                echo '<span class="tag">' . htmlspecialchars($h) . '</span>';
            }
        } else {
            echo "None selected";
        }
        ?>
    </div>

    <div class="bio-section">
        <strong>Biography:</strong>
        <p style="margin-top: 10px; line-height: 1.5; color: #555;">
            <?php echo nl2br($bio); ?>
        </p>
    </div>
       <a href="index.php" class="back-btn">Go Back to Form</a>
</div>

</body>
</html>

