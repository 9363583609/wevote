<?php
session_start();
include('connect.php');

// Check if the user is authenticated
if (!isset($_SESSION['id'])) {
    echo '<script>
        alert("You need to login first.");
        window.location = "../";
    </script>';
    exit();
}

// Validate and sanitize POST inputs
$votes = isset($_POST['groupvotes']) ? (int)$_POST['groupvotes'] : 0;
$totalvotes = $votes + 1;

$gid = isset($_POST['groupid']) ? (int)$_POST['groupid'] : 0;
$uid = (int)$_SESSION['id'];

// Prepare and execute the query to update votes
$updateVotesQuery = "UPDATE `userdata` SET votes = ? WHERE id = ?";
if ($stmt = $con->prepare($updateVotesQuery)) {
    $stmt->bind_param("ii", $totalvotes, $gid);
    $updatevotes = $stmt->execute();
    $stmt->close();
} else {
    echo '<script>
        alert("Failed to prepare vote update statement.");
        window.location = "../partials/dashboard.php";
    </script>';
    exit();
}

// Prepare and execute the query to update status
$updateStatusQuery = "UPDATE `userdata` SET status = 1 WHERE id = ?";
if ($stmt = $con->prepare($updateStatusQuery)) {
    $stmt->bind_param("i", $uid);
    $updatestatus = $stmt->execute();
    $stmt->close();
} else {
    echo '<script>
        alert("Failed to prepare status update statement.");
        window.location = "../partials/dashboard.php";
    </script>';
    exit();
}

if ($updatevotes && $updatestatus) {
    // Fetch updated groups
    $getGroupsQuery = "SELECT username, photo, votes, id FROM `userdata` WHERE standard = 'group'";
    $result = $con->query($getGroupsQuery);
    
    if ($result) {
        $groups = $result->fetch_all(MYSQLI_ASSOC);
        $_SESSION['groups'] = $groups;
        $_SESSION['status'] = 1;
        
        echo '<script>
            alert("Voting successful");
            window.location = "../partials/dashboard.php";
        </script>';
    } else {
        echo '<script>
            alert("Failed to fetch updated groups.");
            window.location = "../partials/dashboard.php";
        </script>';
    }
} else {
    echo '<script>
        alert("Technical error.");
        window.location = "../partials/dashboard.php";
    </script>';
}

// Close the connection
$con->close();
?>
