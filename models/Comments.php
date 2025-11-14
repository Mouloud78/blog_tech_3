<?php

namespace App\Models;

class Comments extends CRUD
{
  protected $table = 'comments';

  public function selectByArticle($articleId)
  {
    $sql = "SELECT c.*, u.name 
                FROM {$this->table} c
                JOIN utilisateur u ON c.utilisateur_id = u.id
                WHERE c.article_id = ? 
                ORDER BY c.created_at DESC";

    $stmt = $this->prepare($sql);
    $stmt->execute([$articleId]);

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
  }

  public function insertComment($data)
  {
    $sql = "INSERT INTO {$this->table} (content, utilisateur_id, article_id, created_at) 
          VALUES (:content, :utilisateur_id, :article_id, :created_at)";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':content', $data['content']);
    $stmt->bindValue(':utilisateur_id', $data['utilisateur_id']);
    $stmt->bindValue(':article_id', $data['article_id']);
    $stmt->bindValue(':created_at', $data['created_at']);

    $result = $stmt->execute();

    if (!$result) {

      $errorInfo = $stmt->errorInfo();
      echo "Erreur SQL : " . $errorInfo[2];
    }

    return $result;
  }
}
