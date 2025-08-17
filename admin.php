<?php
    include("vendor/autoload.php");
    
    use Libs\Database\MySQL;
    use Libs\Database\UsersTables;
    use Helpers\Auth;

    $auth = Auth::check();
    $table = new UsersTables(new MySQL);
    $users = $table->all()
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar bg-primary navbar-dark navbar-expand">
        <div class="container">
            <a href="#" class="navbar-brand">Admin</a>
        </div>

        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="profile.php" class="nav-link">Logout</a>
            </li>
        </ul>
    </nav>
    <div class="container mt-4">
        <table class="table table-bordered table-striped">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
            </tr>
            <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= $user->name ?></td>
                    <td><?= $user->email ?></td>
                    <td><?= $user->phone ?></td>
                    <td>
                        <?php if ($user->role_id == 3): ?>
                            <span class="badge bg-success">
                                <?= $user->role ?>
                            </span>
                        <?php elseif ($user->role_id == 2): ?>
                            <span class="badge bg-primary">
                                <?= $user->role ?>
                            </span>
                        <?php else: ?>
                            <span class="badge bg-secondary">
                                <?= $user->role ?>
                            </span>
                        <?php endif ?>
                    </td>

                    <td>
                        <div class="btn-group dropdown">
                            <a href="#" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                Role
                            </a>
                            <div class="dropdown-menu dropdown-menu-dark">
                                <a href="_actions/role.php?id=<? $user->id ?>&role=1" class="dropdown-item">User</a>
                                <a href="_actions/role.php?id=<? $user->id ?>&role=2" class="dropdown-item">Manger</a>
                                <a href="_actions/role.php?id=<? $user->id ?>&role=3" class="dropdown-item">Admin</a>
                            </div>
                        </div>
                        
                            <?php if($user->suspended): ?>
                                <a href="_actions/unsuspend.php?id=<?= $user->id ?>" class="btn btn-warning btn-sm">Unban</a>
                            <?php else: ?>
                                <a href="_actions/suspend.php?id=<?= $user->id ?>" class="btn btn-outline-warning btn-sm">Ban</a>
                            <?php endif ?>
                            <a href="_actions/delete.php?id=<?= $user->id ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                        
                    </td>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
    <script src="js/bootstrap.bundle.min.js" defer></script>
</body>
</html>