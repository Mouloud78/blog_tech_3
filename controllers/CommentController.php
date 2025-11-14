<?php

namespace App\Controllers;

use App\Models\Comments;
use App\Models\Log;
use App\Providers\Auth;
use App\Providers\View;

class CommentController
{
  private function logAction($action, $url = '')
  {
    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
      $logModel = new Log();
      $logModel->getLogs($userId, $action, $url);
    }
  }


  public function store($postData = [])
  {
    Auth::session();

    if (!isset($postData['commentaire'], $postData['article_id'])) {
      return View::render('error', ['msg' => 'Données de commentaire invalides.']);
    }

    $commentaire = trim($postData['commentaire']);
    $article_id = (int) $postData['article_id'];

    if (empty($commentaire)) {
      return View::render('error', ['msg' => 'Le commentaire ne peut pas être vide.']);
    }

    $commentModel = new Comments();
    $inserted = $commentModel->insertComment([
      'content' => $commentaire,
      'utilisateur_id' => $_SESSION['id'],
      'article_id' => $article_id,
      'created_at' => date('Y-m-d H:i:s')
    ]);

    if ($inserted) {
      $this->logAction('Ajout d\'un commentaire', '/article/show?id=' . $article_id);
      header("Location: " . BASE . "/article/show?id=" . $article_id);
      exit;
    } else {
      return View::render('error', ['msg' => 'Erreur lors de l\'ajout du commentaire.']);
    }
  }


  public function listByArticle($articleId)
  {
    $commentModel = new Comments();
    return $commentModel->selectByArticle($articleId);
  }
}
