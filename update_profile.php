<?php
include('side_bar.php');
include 'includes/dbcon.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $profilePic = $_FILES['profilePic'];
    $userId = $_SESSION['auth_user']['user_id']; // Assuming user ID is stored in session

    // Handle profile picture upload
    if (!empty($profilePic['name']) && $profilePic['error'] == 0) {
        $targetDir = "images/profile/";
        $targetFile = $targetDir . basename($profilePic["name"]);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $check = getimagesize($profilePic["tmp_name"]);
        if ($check !== false) {
            $profilePicName = basename($profilePic["name"]); // Store in a variable
            if (move_uploaded_file($profilePic["tmp_name"], $targetFile)) {
                // Update profile image in database
                $query = "UPDATE users SET profile = ? WHERE id = ?";
                $stmt = $con->prepare($query);
                $stmt->bind_param("si", $profilePicName, $userId); // Use the variable
                $stmt->execute();
                $_SESSION['auth_user']['profile_image'] = $profilePicName; // Update session data
            } else {
                echo "<script>alert('Error uploading the file.');</script>";
            }
        } else {
            echo "<script>alert('Invalid image file.');</script>";
        }
    }

    // Update username in database
    $query = "UPDATE users SET name = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $username, $userId);
    if ($stmt->execute()) {
        $_SESSION['auth_user']['user_name'] = $username; // Update session data
        $_SESSION['message'] = 'Updated Successfully';

    } else {
        echo "<script>alert('Error updating profile: " . $stmt->error . "');</script>";
    }
}
?>

<body class="bg-light">
    <div class="container mt-5">
       <?php include('message.php'); ?>
        <div class="card mx-auto shadow" style="width: 400px; border-radius: 15px;">
            <div class="card-header bg-primary text-white text-center rounded-top">
                <h4><i class="fa fa-user-edit"></i> Update Profile</h4>
            </div>
            <div class="card-body text-center">
                <form method="POST" enctype="multipart/form-data">
                    <!-- Profile Picture Section -->
                    <div class="position-relative d-inline-block">
<img id="profileImage" src="images/profile/<?php echo isset($_SESSION["auth_user"]["profile_image"]) ? $_SESSION["auth_user"]["profile_image"] : 'default.png'; ?>" class="rounded-circle border border-primary p-1 img-fluid" alt="Profile Picture" style="width: 150px; height: 150px;">

                        <label class="position-absolute bottom-0 end-0 mb-2 me-2">
                            <button type="button" class="btn btn-dark btn-sm rounded-circle shadow" title="Change Profile Picture" onclick="document.getElementById('profilePic').click();">
                                <i class="fa fa-camera"></i>
                            </button>
                            <input type="file" id="profilePic" name="profilePic" accept="image/*" class="d-none">
                        </label>
                    </div>
                    
                    <!-- Username Input -->
                    <div class="mt-3">
                        <input type="text" name="username" id="username" class="form-control text-center" placeholder="Enter your name" value="<?php echo htmlspecialchars($_SESSION['auth_user']['user_name']); ?>" required>
                    </div>

                    <!-- Update Button -->
                    <button type="submit" class="btn btn-success mt-3 w-100">
                        <i class="fa fa-save"></i> Update
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("profilePic").addEventListener("change", function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById("profileImage").src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
