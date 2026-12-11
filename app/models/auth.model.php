<?php

class Auth extends Database
{
  public static function checkUsername($username)
  {
    try {
      $stmt = self::connect()->prepare("SELECT username FROM account WHERE username = :username");
      $stmt->bindParam(':username', $username);
      $stmt->execute();

      return (bool) $stmt->fetch();

    } catch (PDOException $e) {
      self::error("db_error", $e->getCode(), $e->getMessage());
    }
  }

  public static function checkEmail($email)
  {
    try {
      $stmt = self::connect()->prepare("SELECT email FROM account WHERE email = :email");
      $stmt->bindParam(':email', $email);
      $stmt->execute();

      return (bool) $stmt->fetch();

    } catch (PDOException $e) {
      self::error("db_error", $e->getCode(), $e->getMessage());
    }
  }

  // Temucraft: a name already waiting for approval counts as taken
  public static function checkPendingUsername($username)
  {
    try {
      $stmt = self::connect()->prepare("SELECT 1 FROM temucraft_account_requests WHERE status = 'pending' AND kind = 'wow' AND name = :username");
      $stmt->bindParam(':username', $username);
      $stmt->execute();

      return (bool) $stmt->fetch();

    } catch (PDOException $e) {
      self::error("db_error", $e->getCode(), $e->getMessage());
    }
  }

  // Temucraft: a request for approval in Discord instead of the account itself
  public static function RequestAccount($username, $salt, $verifier, $ip)
  {
    try {
      $stmt = self::connect()->prepare("INSERT INTO temucraft_account_requests (kind, source, name, salt, verifier, ip) VALUES ('wow', 'website', :username, :salt, :verifier, :ip)");
      $stmt->bindParam(':username', $username);
      $stmt->bindParam(':salt', $salt);
      $stmt->bindParam(':verifier', $verifier);
      $stmt->bindParam(':ip', $ip);
      $stmt->execute();

      return true;
    } catch (PDOException $e) {
      self::error("db_error", $e->getCode(), $e->getMessage());
    }
  }

  public static function Register($username, $email, $salt, $verifier)
  {
    try {
      $stmt = self::connect()->prepare("INSERT INTO account (username, email, salt, verifier) VALUES (:username, :email, :salt, :verifier)");
      $stmt->bindParam(':username', $username);
      $stmt->bindParam(':email', $email);
      $stmt->bindParam(':salt', $salt);
      $stmt->bindParam(':verifier', $verifier);
      $stmt->execute();

      return true;
    } catch (PDOException $e) {
      self::error("db_error", $e->getCode(), $e->getMessage());
    }
  }
}

?>