<?php

namespace App\Models;

use App\Models\CRUD;

class User extends CRUD
{
  protected $table = 'utilisateur';
  protected $primaryKey = 'id';
  protected $fillable = ['name', 'email', 'password', 'privilege_id', 'role', 'created_at'];


  public function hashPassword($password, $cost = 10)
  {
    $options = [
      'cost' => $cost
    ];

    return password_hash($password, PASSWORD_BCRYPT, $options);
  }


  public function checkUser($username, $password)
  {

    $user = $this->unique('email', $username);
    if ($user) {

      if (password_verify($password, $user['password'])) {
        session_regenerate_id();

        $_SESSION['id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['privilege_id'] = $user['privilege_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']); // Empreinte de session

        return true;
      } else {
        return false;
      }
    } else {
      return false;
    }
  }

  public static function isAuthenticated()
  {
    if (isset($_SESSION['fingerPrint']) && $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']) && isset($_SESSION['id'])) {
      return true;
    }
    return false;
  }


  public static function hasPrivilege($requiredPrivilegeId)
  {

    if (self::isAuthenticated() && isset($_SESSION['privilege_id']) && $_SESSION['privilege_id'] == $requiredPrivilegeId) {
      return true;
    }
    return false;
  }


  public static function logout()
  {
    session_unset();
    session_destroy();
    header('Location: /login');
    exit;
  }
}
