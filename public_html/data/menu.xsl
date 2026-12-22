<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
 <xsl:output method="html" encoding="UTF-8" omit-xml-declaration="yes"/>
 <xsl:param name="current"/>
 <xsl:template match="/menu">
  <nav class="site-nav d-flex" aria-label="Основное меню">
   <xsl:for-each select="item">
    <a href="{@href}"><xsl:if test="@page=$current"><xsl:attribute name="aria-current">page</xsl:attribute></xsl:if><xsl:value-of select="."/></a>
   </xsl:for-each>
  </nav>
 </xsl:template>
</xsl:stylesheet>
