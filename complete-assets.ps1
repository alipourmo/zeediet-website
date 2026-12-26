$ErrorActionPreference = 'Stop'
$manifest = Get-Content (Join-Path $PSScriptRoot 'content/manifest.json') -Raw | ConvertFrom-Json
$known = @{}
foreach ($p in $manifest.images.psobject.Properties) { $known[$p.Name] = $p.Value }
$failures = @()
$index = 0
foreach ($file in Get-ChildItem (Join-Path $PSScriptRoot 'content') -Filter '*.html') {
    $html = Get-Content $file.FullName -Raw
    foreach ($match in [regex]::Matches($html, 'https?://zeediet\.ir/wp-content/uploads/[^\s"''<>(),;]+?\.(?:jpg|jpeg|png|webp|gif|svg)(?=[\s"''<>(),?]|$)', 'IgnoreCase')) {
        $url = $match.Value
        if ($known.ContainsKey($url)) { continue }
        $index++
        $name = 'extra-{0:D4}{1}' -f $index, [IO.Path]::GetExtension(([uri]$url).AbsolutePath)
        try {
            Invoke-WebRequest -UseBasicParsing -Uri $url -TimeoutSec 20 -OutFile (Join-Path $PSScriptRoot "public/assets/$name")
            $known[$url] = $name
        } catch { $failures += $url; $known[$url] = $null }
    }
}
@{images=$known; failed=$failures} | ConvertTo-Json -Depth 5 | Set-Content (Join-Path $PSScriptRoot 'content/image-inventory.json') -Encoding UTF8
