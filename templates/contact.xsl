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


<form action="{content/form/action}" method="{content/form/method}">
    
    <label><xsl:value-of select="content/form/field[1]/label"/></label>
    <input type="text" name="{content/form/field[1]/name}" required="required"/><br/><br/>

    
    <label><xsl:value-of select="content/form/field[2]/label"/></label>
    <input type="email" name="{content/form/field[2]/name}" required="required"/><br/><br/>

    
    <label><xsl:value-of select="content/form/field[3]/label"/></label>
    <textarea name="{content/form/field[3]/name}" required="required"></textarea><br/><br/>

    <button type="submit">
        <xsl:value-of select="content/form/submit"/>
    </button>
</form>


<section class="coordonnees">
    <h3>Nos coordonnées</h3>
    <p>Téléphone : <xsl:value-of select="content/coordonnees/telephone"/></p>
    <p>Email : <xsl:value-of select="content/coordonnees/email"/></p>
    <p>Adresse : <xsl:value-of select="content/coordonnees/adresse"/></p>
</section>

</body>
</html>
</xsl:template>

</xsl:stylesheet>
