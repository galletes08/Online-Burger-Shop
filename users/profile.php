<?php include('partials-front/nav.php'); 

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user-login.php");
    exit;
}

$id = $_SESSION['user_id']; 

// Fetch user data
$query = "SELECT * FROM tbl_users WHERE id = ?"; 
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "Error fetching user data.";
    exit;
}
?>

<style>
/* Global Styles */
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f5efe6 0%, #e8d9c6 100%);
    min-height: 100vh;
}

.profile-content {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 100px 20px 40px;
}

.profile-container {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08), 0 4px 12px rgba(0, 0, 0, 0.04);
    width: 100%;
    max-width: 900px;
    padding: 0;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.profile-header {
    background: #333333;;
    color: #fff;
    padding: 40px 40px 20px;
    text-align: center;
}

.profile-header h1 {
    font-size: 28px;
    margin: 0 0 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.profile-header p {
    font-size: 16px;
    opacity: 0.9;
    margin: 0;
}

.profile-body {
    padding: 40px;
    display: flex;
    gap: 40px;
    align-items: flex-start;
}

.profile-image-section {
    flex: 1;
    text-align: center;
    position: relative;
}

.profile-image img {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 6px solid #fff;
    box-shadow: 0 8px 24px rgba(212, 163, 115, 0.3);
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}

.profile-image img:hover {
    transform: scale(1.05);
}

.upload-form {
    position: relative;
}

.upload-label {
    display: inline-block;
    padding: 10px 20px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    font-size: 14px;
    font-weight: 500;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.upload-label:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

.profile-image input[type="file"] {
    position: absolute;
    left: -9999px;
}

.upload-msg {
    margin-top: 10px;
    font-size: 14px;
    min-height: 20px;
}

.profile-details-section {
    flex: 2;
}

.profile-info {
    background: #f8f5f2;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    border: 1px solid rgba(212, 163, 115, 0.1);
}

.profile-info h2 {
    font-size: 22px;
    color: #333333;
    margin: 0 0 25px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.profile-info .info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.profile-info-item {
    display: flex;
    flex-direction: column;
}

.profile-info-item label {
    font-size: 14px;
    color: #333333;
    font-weight: 500;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.profile-info-item span {
    font-size: 16px;
    color: #444;
    font-weight: 500;
    padding: 8px 0;
    border-bottom: 1px solid rgba(212, 163, 115, 0.2);
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 24px;
    font-size: 15px;
    border-radius: 12px;
    cursor: pointer;
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    min-width: 140px;
}

.update-btn {
    background: #333333;
    color: white;
}

.update-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
    background: #000000ff;
}

.logout-btn:hover {
    transform: translateY(-2px);
    
    box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

.modal-content {
    background: #fff;
    border-radius: 20px;
    width: 90%;
    max-width: 400px;
    padding: 0;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }

    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header {
    background: #333333;;
    color: #fff;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 600;
}

.close {
    font-size: 28px;
    color: rgba(255, 255, 255, 0.8);
    cursor: pointer;
    transition: color 0.3s ease;
    line-height: 1;
}

.close:hover {
    color: #fff;
}

.modal-body {
    padding: 20px;
}

.modal-body label {
    display: block;
    margin: 15px 0 5px;
    font-weight: 600;
    color: #5a3825;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.modal-body input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e8d9c6;
    border-radius: 10px;
    font-size: 16px;
    transition: border-color 0.3s ease;
    box-sizing: border-box;
}

.modal-body input:focus {
    outline: none;
    border-color: #d4a373;
    box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.1);
}

.modal-body input::placeholder {
    color: #8b7355;
}

.save-btn {
    background: #333333;;
    color: #fff;
    width: 100%;
    padding: 14px;
    margin-top: 20px;
    font-size: 16px;
    font-weight: 600;
}

.save-btn:hover {
    transform: translateY(-1px);
    background-color: #000000ff;
    box-shadow: 0 8px 20px rgba(212, 163, 115, 0.3);
}

.msg {
    margin-top: 15px;
    padding: 10px;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    font-weight: 500;
}

.success-msg {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border: 1px solid rgba(40, 167, 69, 0.2);
}

.error-msg {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid rgba(220, 53, 69, 0.2);
}

/* Responsive */
@media (max-width:768px) {
    .profile-body {
        flex-direction: column;
        padding: 20px;
        gap: 30px;
    }

    .profile-info .info-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .action-buttons {
        flex-direction: column;
        align-items: center;
    }

    .btn {
        width: 100%;
        max-width: 250px;
    }

    .modal-body {
        padding: 20px;
    }

    .profile-header {
        padding: 30px 20px 15px;
    }

    .profile-info {
        padding: 20px;
    }
}

@media (max-width:480px) {
    .profile-image img {
        width: 120px;
        height: 120px;
    }

    .profile-header h1 {
        font-size: 24px;
    }
}
</style>

<section>
    <div class="profile-content">
        <div class="profile-container">
            <div class="profile-header">
                <h1>Your Account Details</h1>
                <p>Manage your profile details below</p>
            </div>

            <div class="profile-body">
                <div class="profile-image-section">
                    <div class="profile-image">
                        <img src="<?php echo !empty($user['profile_image']) ? '../uploads/'.$user['profile_image'] : '../images/user-logo.png'; ?>"
                            alt="User Profile" id="profile-pic">
                    </div>
                    <form id="uploadForm" class="upload-form" enctype="multipart/form-data">
                        <input type="file" name="profile_image" id="profile_image" accept="image/*">
                        <label for="profile_image" class="upload-label">Change Photo</label>
                    </form>
                    <p id="uploadMsg" class="upload-msg"></p>
                </div>

                <div class="profile-details-section">
                    <div class="profile-info">
                        <h2>Profile Information</h2>
                        <div class="info-grid" id="profile-info">
                            <div class="profile-info-item">
                                <label>Full Name</label>
                                <span
                                    id="display-fullname"><?php echo htmlspecialchars($user['full_name'] ?? 'Not set'); ?></span>
                            </div>
                            <div class="profile-info-item">
                                <label>Username</label>
                                <span id="display-username"><?php echo htmlspecialchars($user['username']); ?></span>
                            </div>
                            <div class="profile-info-item">
                                <label>Email</label>
                                <span id="display-email"><?php echo htmlspecialchars($user['email']); ?></span>
                            </div>
                            <div class="profile-info-item">
                                <label>Mobile Number</label>
                                <span
                                    id="display-mobile"><?php echo htmlspecialchars($user['mobile_number'] ?? 'Not set'); ?></span>
                            </div>
                            <div class="profile-info-item">
                                <label>Location</label>
                                <span
                                    id="display-location"><?php echo htmlspecialchars($user['location'] ?? 'Not set'); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn update-btn" id="openModal">Update Profile</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Update Modal -->
<div class="modal" id="updateModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Update Profile</h2>
            <span class="close" id="closeModal">&times;</span>
        </div>
        <div class="modal-body">
            <form id="updateForm">
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name"
                    value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>

                <label for="username">Username</label>
                <input type="text" name="username" id="username"
                    value="<?php echo htmlspecialchars($user['username']); ?>" required>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                    required>

                <label for="password">New Password</label>
                <input type="password" name="password" id="password" placeholder="Leave blank if unchanged">

                <label for="mobile_number">Mobile Number</label>
                <input type="tel" name="mobile_number" id="mobile_number"
                    value="<?php echo htmlspecialchars($user['mobile_number'] ?? ''); ?>">

                <label for="location">Location</label>
                <input type="text" name="location" id="location"
                    value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>">

                <button type="submit" class="btn save-btn">Save Changes</button>
                <p id="msg" class="msg"></p>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const modal = document.getElementById("updateModal");
const openBtn = document.getElementById("openModal");
const closeBtn = document.getElementById("closeModal");
const updateForm = document.getElementById("updateForm");
const msg = document.getElementById("msg");

openBtn.onclick = () => modal.style.display = "flex";
closeBtn.onclick = () => modal.style.display = "none";
window.onclick = (e) => {
    if (e.target === modal) modal.style.display = "none";
};

$("#updateForm").submit(function(e) {
    e.preventDefault();
    $("#msg").removeClass("success-msg error-msg").html("Updating...").addClass("success-msg");

    $.ajax({
        url: "update_profile.php",
        type: "POST",
        data: $(this).serialize(),
        success: function(response) {
            if (response.trim() === "success") {
                $("#msg").html("Profile updated successfully!").addClass("success-msg").removeClass(
                    "error-msg");
                setTimeout(() => location.reload(), 1500);
            } else {
                $("#msg").html("Error: " + response).addClass("error-msg").removeClass(
                    "success-msg");
            }
        },
        error: function() {
            $("#msg").html("AJAX request failed.").addClass("error-msg").removeClass("success-msg");
        }
    });
});

$("#profile_image").change(function() {
    var formData = new FormData($("#uploadForm")[0]);
    $("#uploadMsg").html("Uploading...").addClass("success-msg");

    $.ajax({
        url: "upload_profile.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            if (response.trim() === "success") {
                $("#uploadMsg").html("Profile picture updated!").addClass("success-msg");
                setTimeout(() => location.reload(), 1000);
            } else {
                $("#uploadMsg").html(response).addClass("error-msg");
            }
        },
        error: function() {
            $("#uploadMsg").html("Upload failed.").addClass("error-msg");
        }
    });
});
</script>

<?php include_once('partials-front/footer.php'); ?>