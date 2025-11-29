<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

<xsl:template match="/page">
<html>
<head>
    <title><xsl:value-of select="title"/></title>
</head>
<body>

<h2><xsl:value-of select="title"/></h2>

<form action="{form/action}" method="{form/method}">

    
    <label><xsl:value-of select="form/field[1]/label"/></label>
    <input 
        type="text" 
        name="{form/field[1]/name}" 
        required="required"
    /><br/><br/>

    
    <label><xsl:value-of select="form/field[2]/label"/></label>
    <input 
        type="email" 
        name="{form/field[2]/name}" 
        required="required"
    /><br/><br/>

    <label><xsl:value-of select="form/field[3]/label"/></label>
    <input 
        type="password" 
        name="{form/field[3]/name}" 
        required="required"
    /><br/><br/>

   
    <label><xsl:value-of select="form/field[4]/label"/></label>
    <input 
        type="password" 
        name="{form/field[4]/name}" 
        required="required"
    /><br/><br/>

    <button type="submit">
        <xsl:value-of select="form/submit"/>
    </button>

</form>

</body>
</html>
</xsl:template>

</xsl:stylesheet>
