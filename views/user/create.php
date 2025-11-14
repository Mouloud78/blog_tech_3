{{ include('layouts/header.php', { title: 'Créer un utilisateur' }) }}

<div class="container_user">
  {% if errors is defined %}
  <div class="error">
    <ul>
      {% for error in errors %}
      <li>{{ error }}</li>
      {% endfor %}
    </ul>
  </div>
  {% endif %}

  <h1>Créer votre compte :</h1>

  <form action="{{ base }}/user/create" method="post" class="form__user">
    {% if errors.name is defined %}
    <span class="error">{{ errors.name }}</span>
    {% endif %}
    <label for="name">
      Nom :
      <input type="text" name="name" id="name" required>
    </label>

    {% if errors.email is defined %}
    <span class="error">{{ errors.email }}</span>
    {% endif %}
    <label for="email">
      Email :
      <input type="email" name="email" id="email" required>
    </label>

    {% if errors.password is defined %}
    <span class="error">{{ errors.password }}</span>
    {% endif %}
    <label for="password">
      Mot de passe :
      <input type="password" name="password" id="password" required>
    </label>

    {% if errors.privilege_id is defined %}
    <span class="error">{{ errors.privilege_id }}</span>
    {% endif %}
    <label>Privilege
      <select name="privilege_id">
        <option value="">Select privilege</option>
        {% for privilege in privileges %}
        <option value="{{ privilege.id }}" {% if privilege.id== user.privilege_id %} selected {% endif %}>{{ privilege.privilege }}</option>
        {% endfor %}
      </select>
    </label>

    <input type="submit" value="Créer le compte">
  </form>
</div>

{{ include('layouts/footer.php') }}