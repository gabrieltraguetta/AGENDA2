<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Editar contato</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="edit">
      <input type="hidden" name="id" value="<?= $contact['id'] ?>">
      <div class="form-group">
        <label for="name">Nome do contato:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Digite o nome" value="<?= $contact['name'] ?>" required>
      </div>
      <div class="form-group">
        <label for="Alimentos">alimento:</label>
        <input type="text" class="form-control" id="Alimento" name="alimento" placeholder="Digite o alimento" value="<?= $contact['alimento'] ?>" required>
      </div>
      <div class="form-group">
        <label for="observations">Carro:</label>
        <textarea type="text" class="form-control" id="detalhes" name="detalhes" placeholder="detalhes do alimento" rows="3"><?= $contact['detalhes'] ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
