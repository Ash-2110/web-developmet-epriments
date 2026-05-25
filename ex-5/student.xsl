<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet version="1.0"
xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

<xsl:template match="/">

<html>
<body>

<h2>Student Information</h2>

Name : <xsl:value-of select="student/name"/><br/>
Roll No : <xsl:value-of select="student/rollno"/><br/>
Branch : <xsl:value-of select="student/branch"/><br/>
Email : <xsl:value-of select="student/email"/>

</body>
</html>

</xsl:template>

</xsl:stylesheet>