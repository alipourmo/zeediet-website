param([int]$MaxPages = 250)
$ErrorActionPreference = 'Stop'
$root = 'https://zeediet.ir/'
$archive = Join-Path $PSScriptRoot 'content'
$assets = Join-Path $PSScriptRoot 'public/assets'
New-Item -ItemType Directory -Force $archive,$assets | Out-Null
$queue = New-Object 'System.Collections.Generic.Queue[string]'
$seen = @{}
$images = @{}
$records = @()
$queue.Enqueue($root)
try {
    [xml]$map = (Invoke-WebRequest -UseBasicParsing -Uri ($root + 'wp-sitemap.xml') -TimeoutSec 30).Content
    foreach ($entry in $map.sitemapindex.sitemap) {
        [xml]$sub = (Invoke-WebRequest -UseBasicParsing -Uri $entry.loc -TimeoutSec 30).Content
        foreach ($url in $sub.urlset.url) { if ($url.loc) { $queue.Enqueue([string]$url.loc) } }
    }
} catch { Write-Warning "Sitemap unavailable: $_" }
while ($queue.Count -gt 0 -and $seen.Count -lt $MaxPages) {
    $url = $queue.Dequeue()
    try { $uri = [uri]$url } catch { continue }
    if ($uri.Host -notin @('zeediet.ir','www.zeediet.ir') -or $uri.Query -or $seen.ContainsKey($url)) { continue }
    if ($uri.AbsolutePath -match '\.(jpg|jpeg|png|gif|webp|pdf|zip|xml|css|js)$|/wp-admin|/wp-json|/feed/?$|/wp-content/') { continue }
    $seen[$url] = $true
    try {
        $response = Invoke-WebRequest -UseBasicParsing -Uri $url -TimeoutSec 30
        $html = $response.Content
        $id = '{0:D4}' -f $seen.Count
        [IO.File]::WriteAllText((Join-Path $archive ($id + '.html')), $html, [Text.Encoding]::UTF8)
        $title = [Net.WebUtility]::HtmlDecode(([regex]::Match($html,'(?is)<title[^>]*>(.*?)</title>').Groups[1].Value)).Trim()
        $clean = [regex]::Replace($html,'(?is)<(script|style|noscript)\b[^>]*>.*?</\1>',' ')
        $clean = [regex]::Replace($clean,'(?i)</(p|div|h[1-6]|li|section)>',"`n")
        $plain = [Net.WebUtility]::HtmlDecode(([regex]::Replace($clean,'<[^>]+>',' ')))
        $plain = [regex]::Replace($plain,'[^\S\r\n]+',' ')
        [IO.File]::WriteAllText((Join-Path $archive ($id + '.txt')), $plain, [Text.Encoding]::UTF8)
        $pageImages = @()
        foreach ($m in [regex]::Matches($html,'(?i)(?:src|data-src|data-lazy-src|href|content)\s*=\s*["'']([^"'']+\.(?:jpg|jpeg|png|webp|gif|svg)(?:\?[^"'']*)?)["'']')) {
            try {
                $img = [uri]::new($uri, [Net.WebUtility]::HtmlDecode($m.Groups[1].Value)).AbsoluteUri
                if (-not $images.ContainsKey($img)) {
                    $ext = [IO.Path]::GetExtension(([uri]$img).AbsolutePath)
                    $name = 'image-{0:D4}{1}' -f ($images.Count + 1), $ext
                    Invoke-WebRequest -UseBasicParsing -Uri $img -OutFile (Join-Path $assets $name) -TimeoutSec 25
                    $images[$img] = $name
                }
                $pageImages += $images[$img]
            } catch { Write-Warning "Image failed: $img" }
        }
        foreach ($m in [regex]::Matches($html,'(?i)href\s*=\s*["'']([^"''#]+)["'']')) {
            try {
                $link = [uri]::new($uri,[Net.WebUtility]::HtmlDecode($m.Groups[1].Value)).AbsoluteUri.Split('#')[0]
                if (-not $seen.ContainsKey($link)) { $queue.Enqueue($link) }
            } catch {}
        }
        $records += @{ id=$id; url=$url; title=$title; images=@($pageImages | Select-Object -Unique) }
        Write-Output "Archived $id $url"
    } catch { Write-Warning "Page failed: $url" }
}
@{ pages=$records; images=$images; attempted=$seen.Count; remaining=$queue.Count } | ConvertTo-Json -Depth 8 | Set-Content (Join-Path $archive 'manifest.json') -Encoding UTF8
