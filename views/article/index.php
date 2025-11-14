{{ include('layouts/header.php', { title: 'Articles' }) }}

<header class="header-gradient">
  <img class="blog" src="{{ asset }}img/blog.jpg" alt="image blog">
</header>

<div class="main-content">
  <aside class="sidebar">
    <h3>Catégories</h3>
    <ul class="category-list">
      <li><a href="{{ base }}/articles">Toutes les catégories</a></li>

      {% for cat in categories %}
      <li>
        <a href="{{ base }}/articles?categorie={{ cat.id }}">
          {{ cat.name }}
        </a>
      </li>
      {% endfor %}
    </ul>
  </aside>

  <section class="blog-grid">
    {% for article in articles %}
    <div class="card">
      <a href="{{ base }}/article/show?id={{ article.id }}" class="card-link">
        <img class="card-img" src="{{ article.image }}" alt="image article" style="height: 200px;">
        <div class="card-content">
          <h2 class="card-title">{{ article.title }}</h2>
          <p class="card-meta">

            {{ article.content|split(' ')|slice(0, 50)|join(' ') }}{% if article.content|split(' ')|length > 50 %}
            <a href="{{ base }}/article/show?id={{ article.id }}" style="text-decoration: none;">Lire la suite .... </a>{% endif %}
          </p>

          <p class="card-author">
            <small>Par : {{ article.auteur }}</small><br>
            <small>Le : {{ article.created_at }}</small>
          </p>
        </div>
      </a>

      {% if article.utilisateur_id == user.id or user.privilege_id == 1 %}
      <div class="article-actions" style="margin-bottom: 15px; margin-left:15px">
        <a href="{{ base }}/article/edit?id={{ article.id }}" class="btn-edit">✏️ Modifier</a>
        <form action="{{ base }}/article/delete" method="POST" style="display:inline;">
          <input type="hidden" name="id" value="{{ article.id }}">
          <button type="submit" class="btn-delete">🗑️ Supprimer</button>
        </form>
      </div>
      {% endif %}
    </div>
    {% endfor %}
  </section>
</div>

{{ include('layouts/footer.php') }}