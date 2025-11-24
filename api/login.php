
<?php
session_start();
include("connect.php");

$adhar = $_POST['adhar'];
$password = $_POST['password'];
$role = $_POST['role'];

$check = mysqli_query($connect, "SELECT * FROM user WHERE adhar ='$adhar' AND role= '$role'");

if (mysqli_num_rows($check) > 0) {
    $userdata = mysqli_fetch_array($check);
    $hash = $userdata['password'];

    if (password_verify($password, $hash)) {
        $groups = mysqli_query($connect, "SELECT * FROM user WHERE role=2");
        $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);
        $_SESSION['userdata'] = $userdata;
        $_SESSION['groupsdata'] = $groupsdata;

        echo '
            <script>
                window.location = "../routes/dashboard.php";
            </script>
        ';
    } else {
        echo '
            <script>
                alert("Incorrect password");
                window.location="../index.html";
            </script>
        ';
    }
} else {
    echo '
        <script>
            alert("User not found");
            window.location="../index.html";
        </script>
    ';
}
?>