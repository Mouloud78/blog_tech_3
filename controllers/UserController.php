<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Privilege;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class UserController
{
  public function index()
  {

    $user = new User;
    $selectUser = $user->select();

    return View::render('user/index', [
      'title' => 'Liste des utilisateurs',
      'users' => $selectUser
    ]);
  }

  public function create()
  {

    $privilege = new Privilege;
    $privileges = $privilege->select('privilege');


    return View::render('user/create', [
      'title' => 'Créer un utilisateur',
      'base'  => BASE,
      'privileges' => $privileges
    ]);
  }

  public function store($postData = [])
  {

    $validator = new Validator();
    $validator->field('name', $postData['name'])->min(2)->max(50)->required();
    $validator->field('email', $postData['email'])
      ->email()
      ->unique('User')
      ->max(45);

    $validator->field('password', $postData['password'])->min(6)->max(40)->required();
    $validator->field('privilege_id', $postData['privilege_id'])->required()->int();
    $validator->field('role', $postData['role'] ?? '');

    if (!$validator->isSuccess()) {
      $errors = $validator->getErrors();
      return View::render('user/create', [
        'title' => 'Créer un utilisateur',
        'errors' => $errors,
        'user' => $postData
      ]);
    }

    $user = new User();
    $hashedPassword = $user->hashPassword($postData['password']);

    $data = [
      'name' => $postData['name'],
      'email' => $postData['email'],
      'password' => $hashedPassword,
      'privilege_id' => $postData['privilege_id'],
      'created_at' => date('Y-m-d H:i:s')
    ];

    $insert = $user->insert($data);
    if ($insert) {
      header('Location: ' . BASE . '/login');
      exit;
    } else {
      return View::render('user/create', [
        'title' => 'Créer un utilisateur',
        'error' => "Erreur lors de l'insertion dans la base de données.",
        'user' => $postData
      ]);
    }
  }
}
