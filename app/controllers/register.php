<?php
if (!REGISTRATION_ENABLED) {
    echo "<div class='alert alert-warning' role='alert'>Account creation is disabled at this time.</div>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtain and filter the inputs
    $username = filter_var($_POST['username']);
    $password = filter_var($_POST['password']);
    $passwordRepeat = filter_var($_POST['passwordRepeat']);

    if (defined('EMAIL_ENABLED') && EMAIL_ENABLED) {
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        if (strlen($email) > 255) {
            echo "<div class='alert alert-danger' role='alert'>Email must be at most 255 characters.</div>";
            return;
        }
    } else {
        $email = "";
    }

    // Validate min/max lengths
    if (strlen($username) < USERNAME_MIN_LENGTH || strlen($username) > USERNAME_MAX_LENGTH) {
      echo "<div class='alert alert-danger' role='alert'>Username must be between ".USERNAME_MIN_LENGTH." and ".USERNAME_MAX_LENGTH." characters.</div>";
      return;
    }
    if (strlen($password) < PASSWORD_MIN_LENGTH || strlen($password) > PASSWORD_MAX_LENGTH) {
      echo "<div class='alert alert-danger' role='alert'>Password must be between ".PASSWORD_MIN_LENGTH." and ".PASSWORD_MAX_LENGTH." characters.</div>";
      return;
    }

    if (!preg_match('/^[A-Za-z0-9]+$/', $username)) {
      echo "<div class='alert alert-danger' role='alert'>The username can only have letters and digits.</div>";
      return;
    }

    // Get the salt and verifier
    list($salt, $verifier) = SRP6::getRegistrationData(strtoupper($username), $password);

    // Convert the username and email to uppercase
    $username = strtoupper($username);
    $email = strtoupper($email);

    if (Auth::checkUsername($username) || Auth::checkPendingUsername($username)) {
      echo "<div class='alert alert-danger' role='alert'> The entered username already exists. </div>";
      return;
    }

    if (EMAIL_ENABLED && Auth::checkEmail($email)) {
      echo "<div class='alert alert-danger' role='alert'> The entered email is already in use. </div>";
      return;
    }

    if ($password !== $passwordRepeat) {
      echo "<div class='alert alert-danger' role='alert'> Passwords do not match. </div>";
      return;
    }

    // Temucraft: the account is made once an admin approves it in Discord (#accounts-review)
    if (Auth::RequestAccount($username, $salt, $verifier, $_SERVER['REMOTE_ADDR'] ?? '')){
      echo "<div class='alert alert-success' role='alert'> Request for <b>" . htmlspecialchars($username) . "</b> sent. You can log in once it is approved. </div>";
      return;
    }
}