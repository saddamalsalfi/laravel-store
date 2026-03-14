$files = Get-ChildItem -Path "g:\SwiftEx\swiftshop\alashabshop\resources\views" -Filter "*.blade.php" -Recurse

$count = 0
foreach ($file in $files) {
    $content = Get-Content -Path $file.FullName -Raw
    
    # Simple string replacement: replace route('name', '') with route('name', 1)
    # This uses a simple regex that avoids special character issues
    $newContent = $content -replace "route\(('([^']+)'),\s*''\)", "route(`$1, 1)"
    
    if ($newContent -ne $content) {
        Set-Content -Path $file.FullName -Value $newContent -NoNewline
        Write-Host "Fixed: $($file.Name)"
        $count++
    }
}
Write-Host "Total files fixed: $count"
