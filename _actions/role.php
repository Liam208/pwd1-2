<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTables;
use Helpers\HTTP;

$id = $_GET['id'];
$role = $_GET['role'];

$table = new UsersTables(new MySQL);
$table->updateRole($id, $role);

HTTP::redirect("/admin.php");
