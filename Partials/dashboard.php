<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: ../');
    exit();
}

// Check if session data is set
$data = isset($_SESSION['data']) ? $_SESSION['data'] : null;
$status = isset($_SESSION['status']) && $_SESSION['status'] == 1 ? 
    '<b class="status-voted">VOTED</b>' : 
    '<b class="status-not-voted">NOT VOTED</b>';

$groups = isset($_SESSION['groups']) ? $_SESSION['groups'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WE VOTE</title>
    <style>
    /* Global Styles */
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f5f5f5;
        color: #333;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 20px auto;
    }

    .nav-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .nav-bar .btn {
        padding: 10px 20px;
        font-size: 14px;
        text-decoration: none;
        color: #fff;
        background-color: #5D8BF4; /* Blue color */
        border-radius: 25px;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease, border 0.3s ease;
    }

    .nav-bar .btn:hover {
        background-color: #4a75d0; /* Darker blue on hover */
        transform: translateY(-2px);
        border: 1px solid rgba(0, 0, 0, 0.2); /* Light black border on hover */
    }

    /* Title Animation (Color changing animation) */
    .title {
        text-align: center;
        font-size: 3rem;
        color: #2C3E50;
        margin-bottom: 40px;
        font-weight: 600;
        animation: colorChange 4s infinite, fadeIn 2s ease-out;
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(-30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes colorChange {
        0% {
            color: #5D8BF4; /* Blue */
        }
        25% {
            color: #E74C3C; /* Red */
        }
        50% {
            color: #27AE60; /* Green */
        }
        75% {
            color: #F39C12; /* Yellow */
        }
        100% {
            color: #5D8BF4; /* Blue */
        }
    }

    /* Main Content */
    .main-content {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }

    .groups {
        flex: 2;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .group-card {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border 0.3s ease;
    }

    .group-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(0, 0, 0, 0.2); /* Light black border on hover */
    }

    .group-image {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
        border: 3px solid #5D8BF4;
    }

    .group-name {
        font-size: 1.4rem;
        margin-bottom: 10px;
        color: #2C3E50;
        font-weight: 500;
    }

    .group-votes {
        font-size: 1rem;
        color: #7f8c8d;
        margin-bottom: 20px;
    }

    .vote-form {
        width: 100%;
    }

    .btn-vote,
    .btn-voted {
        padding: 10px 20px;
        font-size: 14px;
        text-decoration: none;
        color: #fff;
        border-radius: 25px;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease, border 0.3s ease;
        width: 100%;
    }

    .btn-vote {
        background-color: #5D8BF4; /* Blue color */
    }

    .btn-vote:hover {
        background-color: #4a75d0;
        border: 1px solid rgba(0, 0, 0, 0.2);
    }

    .btn-voted {
        background-color: #95a5a6;
        cursor: not-allowed;
    }

    .btn-voted:hover {
        background-color: #95a5a6;
        border: 1px solid rgba(0, 0, 0, 0.2);
    }

    .no-groups {
        text-align: center;
        font-size: 1.2rem;
        color: #888;
        grid-column: 1 / -1;
    }

    /* User Profile */
    .user-profile {
        flex: 1;
        max-width: 350px;
        background-color: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .profile-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
        border: 3px solid #5D8BF4;
    }

    .profile-name {
        font-size: 1.6rem;
        margin-bottom: 10px;
        color: #2C3E50;
        font-weight: 500;
    }

    .profile-card p {
        font-size: 1rem;
        color: #7f8c8d;
        margin-bottom: 10px;
    }

    /* Status */
    .status-voted {
        color: #27ae60;
        font-weight: 600;
    }

    .status-not-voted {
        color: #e74c3c;
        font-weight: 600;
    }

    /* Media Query for Mobile Responsiveness */
    @media (max-width: 768px) {
        .main-content {
            flex-direction: column;
        }

        .user-profile {
            max-width: 100%;
        }

        .groups {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <a href="../" class="btn">BACK</a>
            <a href="logout.php" class="btn">LOGOUT</a>
        </div>
        <h1 class="title">WE VOTE</h1>

        <div class="main-content">
            <div class="groups">
                <?php if (!empty($groups)): ?>
                    <?php foreach ($groups as $group): ?>
                        <div class="group-card">
                            <img src="../uploads/<?php echo htmlspecialchars($group['photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="Group image" class="group-image">
                            <h2 class="group-name"><?php echo htmlspecialchars($group['username'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <p class="group-votes">Votes: <?php echo htmlspecialchars($group['votes'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <form action="../actions/voting.php" method="post" class="vote-form">
                                <input type="hidden" name="groupvotes" value="<?php echo htmlspecialchars($group['votes'], ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="groupid" value="<?php echo htmlspecialchars($group['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php if (isset($_SESSION['status']) && $_SESSION['status'] == 1): ?>
                                    <button class="btn-voted" type="button" disabled>Voted</button>
                                <?php else: ?>
                                    <button class="btn-vote" type="submit">Vote</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-groups">
                        <p>No groups to display</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="user-profile">
                <?php if ($data): ?>
                    <div class="profile-card">
                        <img src="../uploads/<?php echo htmlspecialchars($group['photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="Group image" class="group-image">
                            <h2 class="group-name"><?php echo htmlspecialchars($group['username'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <p class="group-votes">Votes: <?php echo htmlspecialchars($group['votes'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
