<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:template match="/page">
        <html lang="fr">
            <head>
                <meta charset="UTF-8" />
                <title>
                    <xsl:value-of select="titre" /> - Teranga Chic
                </title>

                <link rel="stylesheet" href="assets/css/style.css" />
            </head>

            <body>

               
                <header>
                    <div class="container header-flex">
                        <a href="index.php">
                            <img src="assets/image/logo.png" alt="Logo" class="logo"/>
                        </a>
                        <nav>
                            <ul>
                                <li><a href="index.php?page=accueil">Accueil</a></li>
                                <li><a href="index.php?page=produits">Produits</a></li>
                                <li><a href="index.php?page=apropos">À propos</a></li>
                                <li><a href="index.php?page=contact">Contact</a></li>

                                
                                <xsl:choose>
                                    <xsl:when test="session='1'">
                                        <li><a href="index.php?page=panier">🛒Panier</a></li>
                                        <li><a href="actions/logout.php">Déconnexion</a></li>
                                    </xsl:when>
                                    <xsl:otherwise>
                                        <li><a href="index.php?page=connexion" class="btn-connexion">Connexion</a></li>
                                    </xsl:otherwise>
                                </xsl:choose>

                            </ul>
                        </nav>
                    </div>
                </header>

                <main>
                    <xsl:apply-templates select="content/*" />
                </main>

                <footer>
                    <p>© 2025 Teranga Chic - Tous droits réservés.</p>
                </footer>

            </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
