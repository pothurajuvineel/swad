Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [System.IO.Compression.ZipFile]::OpenRead('d:\swad\SWAD_Holdings_Website_Content_v2-1.docx')
$xmlEntry = $zip.GetEntry('word/document.xml')
$stream = $xmlEntry.Open()
$reader = New-Object IO.StreamReader($stream)
$xmlText = $reader.ReadToEnd()
$reader.Close()
$stream.Close()
$zip.Dispose()

$xml = [xml]$xmlText
$ns = New-Object System.Xml.XmlNamespaceManager($xml.NameTable)
$ns.AddNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main')
$nodes = $xml.SelectNodes('//w:p', $ns)
foreach ($node in $nodes) {
    $text = $node.InnerText
    if (![string]::IsNullOrWhiteSpace($text)) {
        Write-Output $text
    }
}
