<?php
require 'partials/header.php';
Debug($pageTitle)
?>
<h2><?= $pageTitle ?></h2>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum voluptatibus laborum eos aut reiciendis repudiandae veritatis dignissimos tempora quisquam eveniet!</p>
<?php if ($nom && $titre && $message): ?>
    <h3>Votre message</h3>
    <p><strong>Nom:</strong><?= $nom ?></p>
    <p><strong>Titre:</strong><?= $titre ?></p>
    <p><strong>Message:</strong><?= $message ?></p>
<?php endif ?>
<form action="" method="post">
    <label for="nom">Nom</label>
    <input type="text" name="nom" id="nom" value="<?= $nom ? $nom : "" ?>" required>
    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre" value="<?= $titre ? $titre : "" ?>" required>
    <label for="message">Message</label>
    <textarea name="message" id="message" required><?= $message ? $message : "" ?></textarea>
    <button type="submit">Envoyer!</button>
</form>
<table>
    <th>
        <tr>
            <th>
                Nom
            </th>
            <th>
                Titre
            </th>
            <th>
                Message
            </th>
        </tr>
    </th>

    <?php foreach ($result as $value): ?>
        <tr>
            <td><?= $value["nom"] ?></td>
            <td><?= $value["titre"] ?></td>
            <td><?= $value["message"] ?></td>
            <td><a href="/contact/?id=<?= $value["id"]?>">DELETE</a></td>
        </tr>
    <?php endforeach ?>
</table>
<?php
require "partials/footer.php";
?>