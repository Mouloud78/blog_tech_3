{{ include('layouts/header.php', { title: Edit }) }}

<div class="container_article">
  <h1>Modifier votre article :</h1>

  <form action="{{ base }}/articles" method="post" enctype="multipart/form-data" class="form__article">
    <input type="hidden" name="id" value="{{ article.id }}">

    {% if errors.title is defined %}
    <span class="error">{{ errors.title }}</span>
    {% endif %}
    <label for="title">
      Titre :
      <input type="text" name="title" value="{{ article.title }}" required>
    </label>
    {% if errors.content is defined %}
    <span class="error">{{ errors.content }}</span>
    {% endif %}
    <label for="content">
      Contenu :
    </label>
    <textarea name="content" required>{{ article.content }}</textarea>

    {% if article.image %}
    <p>Image actuelle :</p>
    <img src="{{ base }}/{{ article.image }}" alt="aperçu" style="max-width:150px; margin-bottom:15px;">
    {% endif %}

    {% if errors.image is defined %}
    <span class="error">{{ errors.image }}</span>
    {% endif %}
    <label for="image" style="margin-bottom: 15px;">
      Nouvelle image :
      <input type="file" name="image">
    </label>

    {% if errors.category_id is defined %}
    <span class="error">{{ errors.category_id }}</span>
    {% endif %}
    <select name="category_id" id="category_id" required style="margin-bottom: 15px; padding:8px;">
      <option value="">Catégorie</option>
      {% for cat in categories %}
      <option value="{{ cat.id }}" {% if article.category_id == cat.id %}selected{% endif %}>
        {{ cat.name }}
      </option>
      {% endfor %}
    </select>

    <input type="submit" value="Modifier l'article">
  </form>
</div>

{{ include('layouts/footer.php') }}