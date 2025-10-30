<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Pesquisa</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="create">
      <div class="form-group">
        <label for="name">Nome Completo:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Digite o nome" required>
      </div>
      <div class="form-group">
        <label for="phone">Alimentos:</label>
        <input type="text" class="form-control" id="alimentos" name="comidas" placeholder="Digite o seu alimento favorito" required>
      </div>
      <div class="form-group">
        <label for="detalhes">detalhes:</label>
        <textarea type="text" class="form-control" id="observations" name="detalhes" placeholder="Insira os detalhes" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
