<?php include('partials/menu.php'); ?>

<!-- Load SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="wrapper">
        <h1 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800; padding: 5px;">Manage Users</h1>
        <br><br>

        <table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>

            <?php
                // Get all users from database
                $sql = "SELECT * FROM tbl_users ORDER BY id DESC";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);

                $sn = 1;

                if($count > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $username = htmlspecialchars($row['username']);
                        $email = htmlspecialchars($row['email']);
                    
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?>.</td>
                            <td><?php echo $username; ?></td>
                            <td><?php echo $email; ?></td>
                 
                            <td>
                                <!-- Delete Button with SweetAlert -->
                                <a href="#" 
                                   class="btn-danger delete-user" 
                                   data-id="<?php echo $id; ?>" 
                                   data-username="<?php echo $username; ?>">
                                   Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' class='error'>No users found.</td></tr>";
                }
            ?>
        </table>
    </div>
</div>

<!-- SweetAlert Delete Confirmation Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-user');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const userId = this.getAttribute('data-id');
            const username = this.getAttribute('data-username');

            Swal.fire({
                title: `Delete ${username}?`,
                text: "This user account will be permanently removed.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                background: '#fff8f0',
                color: '#3e2723'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete-user.php?id=' + userId;
                }
            });
        });
    });
});
</script>
