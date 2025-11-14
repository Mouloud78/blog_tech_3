<?php

namespace App\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use App\Models\User;
use App\Models\Log;
use App\Models\Comments;
use App\Providers\Auth;
use App\Providers\View;
use App\Providers\Validator;

class ArticleController
{

  private function logAction($action, $url = '')
  {
    $userId = $_SESSION['id'] ?? null;
    if ($userId) {
      $logModel = new Log();
      $logModel->getLogs($userId, $action, $url);
    }
  }

  public function index($params = [])
  {
    $article = new Article();
    $categorie = new Categorie();

    $utilisateur_id = $_SESSION['id'];

    $this->logAction('Consultation de la liste des articles', '/articles');


    if (!empty($params['categorie'])) {
      $select = $article->selectByCategory($params['categorie']);
    } else {
      $select = $article->selectAuthor();
    }

    $selectCat = $categorie->selectCategorie();

    if ($select) {

      View::render('article/index', [
        'title' => 'Articles',
        'articles' => $select,
        'categories' => $selectCat,
        'user' => $_SESSION ?? null,
        'guest' => !isset($_SESSION['id'])
      ]);
    } else {
      View::render('error', ['msg' => 'Page introuvable (404)']);
    }
  }

  public function create()
  {
    Auth::session();
    $categorie = new Categorie();
    $utilisateur_id = $_SESSION['id'];
    $selectCat = $categorie->selectCategorie('name');

    $this->logAction('Ouverture de la page de création d\'article', '/article/create');

    return View::render("article/create", ["categories" => $selectCat]);
  }

  public function store($postData = [], $fileData = [])
  {
    $utilisateur_id = $_SESSION['id'];

    if (empty($postData['category_id'])) {

      $categorie = new Categorie();
      $selectCat = $categorie->selectCategorie('name');

      return View::render("article/create", [
        "categories" => $selectCat,
        "error" => "Veuillez sélectionner une catégorie.",
        "article" => $postData
      ]);
    }
    $imagePath = null;
    if (isset($fileData['image']) && $fileData['image']['error'] === UPLOAD_ERR_OK) {
      // chemin physique
      $uploadDir = trim(UPLOAD, '/') . '/';

      if (!file_exists($uploadDir)) mkdir($uploadDir, 0755, true);

      // Nom du fichier
      $imageName = uniqid() . '_' . basename($fileData['image']['name']);

      // Déplacer le fichier
      if (move_uploaded_file($fileData['image']['tmp_name'], $uploadDir . $imageName)) {
        // Chemin pour la BDD 
        $imagePath = trim(UPLOAD, '/') . '/' . $imageName;
      } else {
        // Gestion d'erreur 
        $imagePath = null;
      }
    }



    $data = [
      'title' => $postData['title'] ?? '',
      'content' => $postData['content'] ?? '',
      'image' => $imagePath,
      'utilisateur_id' => $utilisateur_id,
      'category_id' => $postData['category_id'] ?? null,
      'created_at' => date('Y-m-d H:i:s')
    ];


    $validator = new Validator();
    $validator->field('title', $data['title'])->min(8)->max(40)->lettreEtChiffre();
    $validator->field('content', $data['content'])->required();
    $validator->field('category_id', $data['category_id'], 'Categorie')->required();

    if (!$validator->isSuccess()) {
      $errors = $validator->getErrors();

      $categorie = new Categorie();
      $selectCat = $categorie->selectCategorie('name');

      return View::render("article/create", [
        "categories" => $selectCat,
        "errors" => $errors,
        "article" => $data
      ]);
    }
    $article = new Article();
    $insert = $article->insert($data);

    if ($insert) {
      $this->logAction('Création d\'article', '/article/create');

      header("Location: " . BASE . "/articles?message=Article ajouté avec succès");
      exit;
    } else {
      $categorie = new Categorie();
      $selectCat = $categorie->selectCategorie('name');
      return View::render("article/create", [
        "categories" => $selectCat,
        "error" => "Erreur lors de l'insertion dans la base de données.",
        "article" => $data
      ]);
    }
  }

  public function show($params = [])
  {
    if (!isset($_SESSION['id'])) {
      return View::render('error', ['msg' => 'Vous devez être connecté pour accéder à cette page']);
    }

    $articleModel = new Article();
    $userModel = new User();
    $commentController = new CommentController();

    $article = $articleModel->selectId($params['id']);
    if (!$article) {
      return View::render('error', ['msg' => 'Article introuvable']);
    }

    $this->logAction('Consultation d\'article', '/article/show?id=' . $article['id']);

    $authorData = $userModel->selectId($article['utilisateur_id']);
    $author = $authorData['name'] ?? 'Inconnu';

    // Récupération des commentaires via CommentController
    $comments = $commentController->listByArticle($article['id']);

    return View::render('article/show', [
      'article' => $article,
      'author' => $author,
      'comments' => $comments,
      'user' => $_SESSION ?? null,
      'guest' => !isset($_SESSION['id'])
    ]);
  }


  public function edit($data = [])
  {
    if (isset($data['id']) && $data['id'] != null) {
      $article = new Article;
      $selectId = $article->selectId($data['id']);
      if ($selectId) {
        $categorie = new Categorie;
        $select = $categorie->select('name');

        return View::render("article/edit", ['article' => $selectId, 'categories' => $select]);
      } else {
        return View::render('error', ['msg' => 'Article not found!']);
      }
    } else {
      return View::render('error', ['msg' => '404 page not found!']);
    }
  }

  public function update($postData = [], $fileData = [])
  {
    $article = new Article();


    if (empty($postData['id'])) {
      die("ID de l'article manquant");
    }


    $existingArticle = $article->selectId($postData['id']);
    if (!$existingArticle) {
      die("Article introuvable");
    }


    $imagePath = $existingArticle['image'];
    if (isset($fileData['image']) && $fileData['image']['error'] === UPLOAD_ERR_OK) {
      $uploadDir = trim(UPLOAD, '/') . '/';
      if (!file_exists($uploadDir)) mkdir($uploadDir, 0755, true);

      $imageName = uniqid() . '_' . basename($fileData['image']['name']);
      if (move_uploaded_file($fileData['image']['tmp_name'], $uploadDir . $imageName)) {
        $imagePath = trim(UPLOAD, '/') . '/' . $imageName;
      }
    }


    $data = [
      'title' => $postData['title'] ?? $existingArticle['title'],
      'content' => $postData['content'] ?? $existingArticle['content'],
      'image' => $imagePath,
      'category_id' => $postData['category_id'] ?? $existingArticle['category_id'],
      'updated_at' => date('Y-m-d H:i:s')
    ];


    $validator = new Validator();
    $validator->field('title', $data['title'])->min(8)->max(250);
    $validator->field('content', $data['content'])->required();
    $validator->field('category_id', $data['category_id'], 'Categorie')->required();

    if (!$validator->isSuccess()) {
      $errors = $validator->getErrors();
      $categorie = new Categorie();
      $selectCat = $categorie->selectCategorie('name');

      return View::render("article/edit", [
        "categories" => $selectCat,
        "errors" => $errors,
        "article" => array_merge($existingArticle, $data)
      ]);
    }


    $update = $article->update($data, $postData['id']);

    if ($update) {
      $this->logAction('Mise à jour d\'article', '/article/edit?id=' . $postData['id']);

      header("Location: " . BASE . "/articles?message=Article modifié avec succès");
      exit;
    } else {
      $categorie = new Categorie();
      $selectCat = $categorie->selectCategorie('name');
      return View::render("article/edit", [
        "categories" => $selectCat,
        "error" => "Erreur lors de la mise à jour de l'article.",
        "article" => array_merge($existingArticle, $data)
      ]);
    }
  }


  public function delete($data)
  {
    $article = new Article;
    $delete = $article->deleteArticle($data['id']);
    if ($delete) {
      return View::redirect('articles');
    } else {
      return View::render('error', ['msg' => 'Impossible de supprimer l’article.']);
    }
  }
}
