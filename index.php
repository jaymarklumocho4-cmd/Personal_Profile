<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Form Page</title>
    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container">
    <div class="row my-4 justify-content-center">
        <div class="col-md-8 shadow p-4 rounded bg-light">  
            <h1 class="text-center mb-4">Profile Form Page</h1>

            <form action="profile.php" method="post" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label for="Fname" class="form-label">Full Name:</label>
                    <input type="text" id="Fname" name="full_name" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Age:</label>
                    <input type="number" id="age" name="_Age" class="form-control">
                </div>
            
                <div class="mb-3">
                    <label for="course" class="form-label">Course/Program:</label>
                    <input type="text" id="course" name="_course" class="form-control">
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" id="email" name="email" class="form-control">
                </div>
                 
                <div class="mb-3">
                    <label class="form-label d-block">Gender:</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="male" name="gender" value="male">
                        <label class="form-check-label" for="male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="female" name="gender" value="female">
                        <label class="form-check-label" for="female">Female</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hobbies:</label><br>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="option1" name="hobbies[]" value="Sleep">
                        <label class="form-check-label" for="option1">Sleep</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="option2" name="hobbies[]" value="Music">
                        <label class="form-check-label" for="option2">Music</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="option3" name="hobbies[]" value="Gaming">
                        <label class="form-check-label" for="option3">Playing Online Game/s</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="option4" name="hobbies[]" value="Basketball">
                        <label class="form-check-label" for="option4">Basketball</label>
                    </div>
                     <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="option4" name="hobbies[]" value="Travel">
                        <label class="form-check-label" for="option4">Travel</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Biography:</label>
                    <textarea id="message" name="message" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-4">
                    <label for="fileToUpload" class="form-label">Select image to upload:</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" class="form-control" accept="image/png, image/jpeg" />
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                </div>

            </form>
        </div>
    </div>
</div>
</body>
</html>
