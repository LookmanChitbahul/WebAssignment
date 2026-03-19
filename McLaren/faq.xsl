<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output method="html" indent="yes" encoding="UTF-8" />

    <xsl:template match="/">
        <div class="faq-title-cont">
            <h3>Frequently Asked Questions</h3>
            <p>Frequently Asked Questions about McLaren ownership and our exclusive dealership
        services.</p>
        </div>

        <div class="accordion-cont">
            <div class="accordion" id="faqAccordion">
                <xsl:apply-templates select="faq/category" />
            </div>
        </div>
    </xsl:template>
    <!-- this is Templates -->
    <!-- this is for the category -->
    <xsl:template match="category">
        <xsl:apply-templates select="question" />
    </xsl:template>

    <!-- this is for the question part-->
    <xsl:template match="question">
        <xsl:variable name="qid" select="@id" />
        <xsl:variable name="collapseId"
            select="concat('faq', translate($qid, 'q', ''))" />

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#{$collapseId}" aria-expanded="false"
                    aria-controls="{$collapseId}">
                    <xsl:value-of select="q/text()" />
                </button>
            </h2>
            <div id="{$collapseId}" class="accordion-collapse collapse"
                data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    <xsl:value-of select="a/text()" />
                </div>
            </div>
        </div>
    </xsl:template>

</xsl:stylesheet>