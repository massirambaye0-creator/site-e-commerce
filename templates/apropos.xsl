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

            <section class="valeurs">
                <h3>Nos valeurs</h3>
                <ul>
                    <xsl:for-each select="content/valeurs/valeur">
                        <li>
                            <strong><xsl:value-of select="titre"/>:</strong>
                            <xsl:value-of select="description"/>
                        </li>
                    </xsl:for-each>
                </ul>
            </section>

        </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
