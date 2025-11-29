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
    <p><xsl:value-of select="content/message"/></p>
    <a href="{content/link/url}"><xsl:value-of select="content/link/texte"/></a>
</body>
</html>
</xsl:template>

</xsl:stylesheet>
