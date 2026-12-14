<?php
    include_once 'models/db.php';
    include_once 'model/user.php';

    // create the user object
    $u = new User($conn, $_POST['email'], $_POST['password']);

    // authenticate them:
    $u->authenticate();

    if ($u->is_logged_in()) {

        // set SESSION (and cookie) here
        session_start();
        $_SESSION['user'] = serialize($u);

        header("Location: index.php");
    } else {
        echo "Could not log in with these credentials";
    }
?>