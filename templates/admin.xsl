<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

<xsl:template match="/page">
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <title><xsl:value-of select="title"/></title>
    <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>

<h2>Administration</h2>


<h3>Ajouter un produit</h3>
<form action="{content/ajouter_produit/action}" method="{content/ajouter_produit/method}" enctype="multipart/form-data">
    <label><xsl:value-of select="content/ajouter_produit/field[1]/label"/></label>
    <input type="text" name="{content/ajouter_produit/field[1]/name}" required="required"/><br/><br/>

    <label><xsl:value-of select="content/ajouter_produit/field[2]/label"/></label>
    <input type="number" name="{content/ajouter_produit/field[2]/name}" step="0.01" required="required"/><br/><br/>

    <label><xsl:value-of select="content/ajouter_produit/field[3]/label"/></label>
    <textarea name="{content/ajouter_produit/field[3]/name}" required="required"></textarea><br/><br/>

    <label><xsl:value-of select="content/ajouter_produit/field[4]/label"/></label>
    <input type="file" name="{content/ajouter_produit/field[4]/name}" required="required"/><br/><br/>

    <button type="submit">
        <xsl:value-of select="content/ajouter_produit/submit"/>
    </button>
</form>

<h3>Produits existants</h3>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prix</th>
        <th>Image</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    <xsl:for-each select="content/produits/produit">
        <tr>
            <td><xsl:value-of select="id"/></td>
            <td><xsl:value-of select="nom"/></td>
            <td><xsl:value-of select="prix"/></td>
            <td><img src="assets/images/{image}" width="50"/></td>
            <td><xsl:value-of select="description"/></td>
            <td>
                <a href="actions/update_product.php?id={id}">Modifier</a> |
                <a href="actions/delete_product.php?id={id}" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
            </td>
        </tr>
    </xsl:for-each>
</table>
<h3>Commandes</h3>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Utilisateur</th>
        <th>Adresse</th>
        <th>Statut</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    <xsl:for-each select="content/commandes/commande">
        <tr>
            <td><xsl:value-of select="id"/></td>
            <td><xsl:value-of select="user_id"/></td>
            <td><xsl:value-of select="adresse"/></td>
            <td><xsl:value-of select="statut"/></td>
            <td><xsl:value-of select="created_at"/></td>
            <td>
                <a href="actions/update_order.php?id={id}&statut=Validée">Valider</a> |
                <a href="actions/update_order.php?id={id}&statut=Annulée">Annuler</a>
            </td>
        </tr>
    </xsl:for-each>
</table>

</body>
</html>
</xsl:template>

</xsl:stylesheet>
