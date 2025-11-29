<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:output method="html" encoding="UTF-8" indent="yes"/>

    <xsl:template match="/produits">
        <html lang="fr">
        <head>
            <meta charset="UTF-8"/>
            <title>Catalogue Produits - Terangua Chic</title>
            <link rel="stylesheet" href="assets/css/style.css"/>
        </head>

        <body>

           
            <header>
                <div class="logo">
                    <img src="assets/image/logo.png" alt="Logo"/>
                </div>

                <nav>
                    <a href="index.php?page=accueil">Accueil</a>
                    <a href="index.php?page=produits">Produits</a>
                    <a href="index.php?page=apropos">À propos</a>
                    <a href="index.php?page=contact">Contact</a>
                    <a href="index.php?page=panier">🛒Panier</a>
                    <a href="index.php?page=connexion">Connexion</a> 
                </nav>
            </header>

            <main>
                <h1>Nos produits</h1>

                <div class="grid">
                    <xsl:for-each select="produit">
                        <div class="card">
                            <img>
                                <xsl:attribute name="src">
                                    <xsl:value-of select="image"/>
                                </xsl:attribute>
                                <xsl:attribute name="alt">
                                    <xsl:value-of select="nom"/>
                                </xsl:attribute>
                            </img>
                            <h2><xsl:value-of select="nom"/></h2>
                            <p><xsl:value-of select="description"/></p>
                            
                            <!-- Formulaire ajout au panier -->
                            <div class="card-bottom">
                            <p class="price"><xsl:value-of select="prix"/> FCFA</p>
                            <form method="post" action="actions/add_to_cart.php">
                           <input type="hidden" name="product_id" value="{id}"/>
                            <button type="submit">🛒 ajouter panier</button>
  </form>
</div>
                        </div>
                    </xsl:for-each>
                </div>
            </main>

          
            <footer>
                <p>© 2025 Taranga Chic — Tous droits réservés.</p>
            </footer>

        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
