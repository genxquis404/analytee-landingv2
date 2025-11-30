$files = @('blog/index.php', 'dashboard/blog/index.php', 'blog-post.php')
foreach ($f in $files) {
    $content = Get-Content $f -Raw
    Write-Host "====== $f ======"
    Write-Host $content.Substring(0, [Math]::Min(4000, $content.Length))
    if ($content.Length -gt 4000) { Write-Host "`n... [TRUNCATED - Total: $($content.Length) chars]" }
    Write-Host ""
}
