<?php
// faq_loader.php - Load, validate (XSD), and transform (XSL) FAQ XML

function loadFAQ($validate = true)
{
    $xmlFile = __DIR__ . '/faq.xml';
    $xsdFile = __DIR__ . '/faq.xsd';
    $xslFile = __DIR__ . '/faq.xsl';

    libxml_use_internal_errors(true);

    // Load XML document
    $xmlDoc = new DOMDocument();
    $xmlDoc->preserveWhiteSpace = false;
    $xmlDoc->formatOutput = true;

    if (!$xmlDoc->load($xmlFile)) {
        $errors = libxml_get_errors();
        libxml_clear_errors();
        return ['success' => false, 'message' => 'Failed to load FAQ XML: ' . (!empty($errors) ? trim($errors[0]->message) : 'unknown error')];
    }
    //error? fixed?
    // Validate against XSD schema
    if ($validate) {
        if (!$xmlDoc->schemaValidate($xsdFile)) {
            $errors = libxml_get_errors();
            libxml_clear_errors();
            $errMsg = !empty($errors) ? trim($errors[0]->message) : 'Unknown validation error';
            return ['success' => false, 'message' => 'FAQ XML validation failed: ' . $errMsg];
        }
    }

    libxml_clear_errors();

    // Load XSL stylesheet
    $xslDoc = new DOMDocument();
    if (!$xslDoc->load($xslFile)) {
        return ['success' => false, 'message' => 'Failed to load FAQ XSL stylesheet'];
    }

    // Apply XSLT transformation
    $proc = new XSLTProcessor();
    $proc->importStylesheet($xslDoc);

    $html = $proc->transformToXML($xmlDoc);

    if ($html === false) {
        return ['success' => false, 'message' => 'XSLT transformation failed'];
    }

    return ['success' => true, 'html' => $html];
}
//more error on the ajax-fixed
// Handle AJAX request
if (isset($_GET['ajax']) && $_GET['ajax'] == 'load_faq') {
    header('Content-Type: application/json');
    $result = loadFAQ(true);
    echo json_encode($result);
    exit;
}
?>