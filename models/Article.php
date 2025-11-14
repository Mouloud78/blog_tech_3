<?php

namespace App\Models;

use App\Models\CRUD;
use PDO;


class Article extends CRUD
{
  protected $table = 'article';
  protected $primaryKey = 'id';
  protected $fillable = ['title', 'content', 'image', 'utilisateur_id', 'category_id', 'created_at', 'updated_at'];


  public function selectAuthor($order = 'ASC')
  {

    $allowedOrders = ['ASC', 'DESC'];
    $order = strtoupper($order);
    if (!in_array($order, $allowedOrders)) {
      $order = 'ASC';
    }

    $sql = "
      SELECT article.*, utilisateur.name AS auteur
      FROM article
      JOIN utilisateur ON article.utilisateur_id = utilisateur.id
      ORDER BY article.title $order
    ";

    $stmt = $this->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function deleteArticle($value)
  {
    $sql = "DELETE FROM $this->table WHERE $this->primaryKey = :id";
    $stmt = $this->prepare($sql);
    $stmt->bindValue(":id", $value, \PDO::PARAM_INT);
    $stmt->execute();


    return $stmt->rowCount() > 0;
  }

  public function selectByCategory($categoryId)
  {
    $sql = "SELECT a.*, u.name AS auteur, c.name AS categorie
            FROM {$this->table} a
            JOIN utilisateur u ON a.utilisateur_id = u.id
            JOIN categories c ON a.category_id = c.id
            WHERE a.category_id = :categoryId
            ORDER BY a.created_at DESC";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':categoryId', $categoryId, \PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
  }

  public function selectIdArticle($id)
  {
    $sql = "SELECT article.*, utilisateur.name AS auteur
            FROM article
            JOIN utilisateur ON article.utilisateur_id = utilisateur.id
            WHERE article.id = :id";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':id', $id, \PDO::PARAM_INT);


    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
      error_log("Article non trouvé avec ID: " . $id);
    }

    return $result;
  }
}
