<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:output method="html" encoding="UTF-8" indent="yes"/>

    <xsl:template match="/connexion">
        <html lang="fr">
        <head>
            <meta charset="UTF-8"/>
            <title><xsl:value-of select="titre"/></title>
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
                    <a class="active" href="index.php?page=connexion">Connexion</a>  
                </nav>
            </header>

            <main class="form-container">
                <h1><xsl:value-of select="titre"/></h1>
                <p><xsl:value-of select="description"/></p>

                <!-- FORMULAIRE DE CONNEXION -->
                <form method="post" action="actions/login.php">

                    <label>Email :</label>
                    <input type="email" name="email">
                        <xsl:attribute name="required">required</xsl:attribute>
                    </input>

                    <label>Mot de passe :</label>
                    <input type="password" name="password">
                        <xsl:attribute name="required">required</xsl:attribute>
                    </input>

                    <button type="submit">Se connecter</button>

                </form>

                <p class="link">
                    Pas encore de compte ?
                    <a href="index.php?page=inscription">Créer un compte</a>
                </p>
            </main>

            <footer>
                <p>© 2025 Teranga Chic — Tous droits réservés.</p>
            </footer>

        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
