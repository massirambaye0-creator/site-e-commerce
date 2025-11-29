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

            <h2><xsl:value-of select="title"/></h2>
            <p><xsl:value-of select="content/texte"/></p>

            <table class="panier-table" border="1" cellpadding="10">
                <tr>
                    <th>Image</th>
                    <th>Produit</th>
                    <th>Prix Unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>

                <xsl:for-each select="content/articles/article">
                    <tr>
                        <td>
                            <img src="{image}" alt="{nom}" width="80"/>
                        </td>
                        <td><xsl:value-of select="nom"/></td>
                        <td><xsl:value-of select="prix"/> CFA</td>
                        <td>
                            <form action="actions/update_cart.php" method="POST">
                                <input type="hidden" name="id" value="{id}" />
                                <input type="number" name="quantite" value="{quantite}" min="1" required="required"/>
                                <button type="submit">Modifier</button>
                            </form>
                        </td>
                        <td>
                            <xsl:value-of select="prix * quantite"/> FCFA
                        </td>
                        <td>
                            <form action="actions/remove_from_cart.php" method="POST">
                                <input type="hidden" name="id" value="{id}" />
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                </xsl:for-each>

                <tr>
                    <td colspan="4" style="text-align:right;"><strong>Total :</strong></td>
                    <td colspan="2">
                        <xsl:value-of select="content/total"/> FCFA
                    </td>
                </tr>
            </table>

            <br/>
            <form action="actions/checkout.php" method="POST">
                <button type="submit">Passer la commande</button>
            </form>

        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
