<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="{{ asset }}css/styles.css">
  <title>{{ title ?? 'TechBlog' }}</title>
</head>

<body>
  <nav>
    <ul>
      <li>
        <a href="{{BASE}}/articles" class="logo">
          <img style="width: 60px; margin-right:10px; object-fit:cover; border-radius:50%;"
            src="{{ asset }}img/logo.jpg">
        </a>
      </li>
    </ul>

    <ul>
      <li><a href="{{BASE}}/articles">Accueil</a></li>
      <li><a href="{{BASE}}/article/create">Article</a></li>

      {% if not guest %}
      <!-- Lien pour se déconnecter -->
      <li><a href="{{base}}/logout">Logout</a></li>

      <!-- Affichage du nom de l'utilisateur connecté -->
      <li style="color:chartreuse; margin-right:20px; text-align:right;">
        <p>Bonjour : <span style="font-size:18px; font-weight: 600; color:white;text-transform:uppercase; ">{{ session.name }}</span></p>
      </li>

      {% if user.privilege_id == 1 %}
      <!-- Lien vers le dashboard pour les administrateurs -->
      <li><a href="{{ base }}/dashboard" class="admin-dashboard">Dashboard</a></li>

      {% endif %}

      {% else %}
      <!-- Si l'utilisateur est un invité -->
      <li><a href="{{ base }}/login">Se connecter</a></li>
      <li><a style="color:white; text-decoration:none;" href="{{base }}/user/create">S'inscrire</a></li>
      {% endif %}

    </ul>
  </nav>

</body>

</html>