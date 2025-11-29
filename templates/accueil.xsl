<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:output method="html" encoding="UTF-8" indent="yes"/>

    <xsl:template match="/page">
        <html lang="fr">
        <head>
            <meta charset="UTF-8"/>
            <title><xsl:value-of select="title" /></title>
            <link rel="stylesheet" href="assets/css/style.css"/>
        </head>

        <body>

            <header>
                <div class="logo">
                    <img src="assets/image/logo.png" alt="Logo Teranga Chic"/>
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

            <!-- SECTION HERO -->
            <section class="hero">
                <h1><xsl:value-of select="presentation/h1"/></h1>
                <p><xsl:value-of select="presentation/texte"/></p>
            </section>

            <!-- PRODUITS VEDETTES -->
            <section class="vedettes">
                <h2>Produits Vedettes</h2>
                <div class="grid">
                    <xsl:for-each select="produits_vedettes/produit">
                        <div class="produit">
                            <img src="{image}" alt="{nom}" class="produit-img"/>
                            <h3><xsl:value-of select="nom"/></h3>
                            <div class="card-bottom">
                            <p class="prix"><xsl:value-of select="prix"/> FCFA</p>
                            <a href="index.php?page=produits" class="btn">Voir plus</a>
                        </div>
                </div>
                    </xsl:for-each>
                </div>
            </section>

            <footer>
                <p>© 2025 Teranga Chic — Tous droits réservés.</p>
            </footer>

        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
