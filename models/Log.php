<?php

namespace App\Models;

class Log extends CRUD
{
  protected $table = 'logs';
  protected $primaryKey = 'id';
  protected $fillable = ['user_id', 'action', 'page', 'created_at', 'privilege_id', 'ip_address'];

  public function getLogs($userId, $action, $url)
  {
    if (empty($userId)) {
      throw new \Exception("L'ID de l'utilisateur n'est pas défini");
    }

    $userModel = new User();
    $user = $userModel->selectId($userId);
    $privilegeId = $user['privilege_id'] ?? null;
    $ipAddress = $this->getUserIP();



    $data = [
      'user_id' => $userId,
      'action' => $action,
      'page' => $url,
      'created_at' => date('Y-m-d H:i:s'),
      'privilege_id' => $privilegeId,
      'ip_address' => $ipAddress
    ];

    return $this->insert($data);
  }


  public function selectAllLogs()
  {

    $sql = "SELECT l.*, u.name AS user_name, u.privilege_id AS user_privilege
                FROM {$this->table} l
                JOIN utilisateur u ON l.user_id = u.id
                WHERE l.privilege_id != 1  
                ORDER BY l.created_at DESC";

    $stmt = $this->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
  }

  public function getUserIP()
  {

    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      $ip = $_SERVER['HTTP_CLIENT_IP'];
    } else {
      $ip = $_SERVER['REMOTE_ADDR'];
    }

    return $ip === '::1' ? '127.0.0.1' : $ip;
  }
}
