<?php ob_start(); ?>
<h1>Formulaire de tournée</h1>
<?php if (!empty($error)): ?><p style="color:#b00"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="/">
  <p><label>Début<br><input name="debut" type="datetime" required autofocus></label></p>
  <p><label>Fin<br><input name="fin" type="datetime" required autofocus></label></p>
  <p><label>Moto</label>
    <select name="moto" id="moto">
    <?php
        for ($i=0; $i < count($motos); $i++) { 
    ?>
        <option value="<?= $motos[$i]['id'] ?>"><?= $motos[$i]['matriculation'] ?></option>
    <?php
        }
    ?>
    </select>
  </p>

  <p><label>Livreur</label>
    <select name="livreur" id="livreur">
    <?php
        for ($i=0; $i < count($livreurs); $i++) { 
    ?>
        <option value="<?= $livreurs[$i]['id'] ?>"><?= $livreurs[$i]['nom'] ?></option>
    <?php
        }
    ?>
    </select>
  </p>
  <p><label>Dépot</label>
    <select name="depot" id="depot">
    <?php
        for ($i=0; $i < count($depots); $i++) { 
    ?>
        <option value="<?= $depots[$i]['id'] ?>"><?= $depots[$i]['nom'] ?></option>
    <?php
        }
    ?>
    </select>
  </p>
  <p><label>Zone</label>
    <select name="zone" id="zone">
    <?php
        for ($i=0; $i < count($zones); $i++) { 
    ?>
        <option value="<?= $zones[$i]['id'] ?>"><?= $zones[$i]['nom'] ?></option>
    <?php
        }
    ?>
    </select>
  </p>
  <p><label>Montant encaissé<br><input name="montant_encaisse" type="number" required></label></p>
  <p><label>Montant carburant<br><input name="montant_carburant" type="number" required></label></p>
  <button>Enregistrer</button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
