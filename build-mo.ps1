# build-mo.ps1
#
# Μεταγλωττίζει τα αρχεία .po του πρόσθετου σε δυαδικά .mo (GNU MO format),
# χωρίς να χρειάζεται εξωτερικό εργαλείο (gettext/msgfmt) - μόνο PowerShell.
# Εκτέλεση: powershell -File build-mo.ps1 (ή: pwsh -File build-mo.ps1 σε Linux)
#
# Όλες οι διαδρομές βασίζονται στο $PSScriptRoot (τον φάκελο του script).

param(
	[switch]$NoPause
)

$ErrorActionPreference = 'Stop'

function ConvertFrom-PoString {
	param([string[]]$Lines)

	$result = New-Object System.Text.StringBuilder
	foreach ($line in $Lines) {
		$line = $line.Trim()
		if ($line -eq '' -or $line -eq '""') { continue }
		# Αφαιρούμε τα εξωτερικά εισαγωγικά
		$line = $line.Substring(1, $line.Length - 2)
		# Unescape: \n \t \" \\ (με τη σειρά που δεν μπερδεύει τα backslashes)
		$line = $line -replace '\\n', "`n" -replace '\\t', "`t" -replace '\\"', '"' -replace '\\\\', '\'
		[void]$result.Append($line)
	}
	return $result.ToString()
}

function Build-MoFile {
	param(
		[string]$PoPath,
		[string]$MoPath
	)

	$lines = Get-Content -Path $PoPath -Encoding UTF8
	$entries = [ordered]@{}

	$i = 0
	while ($i -lt $lines.Count) {
		$line = $lines[$i]

		if ($line -match '^msgid\s+"') {
			$idLines = @($line -replace '^msgid\s+', '')
			$i++
			while ($i -lt $lines.Count -and $lines[$i] -match '^\s*"') {
				$idLines += $lines[$i]
				$i++
			}

			if ($i -lt $lines.Count -and $lines[$i] -match '^msgstr\s+"') {
				$strLines = @($lines[$i] -replace '^msgstr\s+', '')
				$i++
				while ($i -lt $lines.Count -and $lines[$i] -match '^\s*"') {
					$strLines += $lines[$i]
					$i++
				}

				$id  = ConvertFrom-PoString -Lines $idLines
				$str = ConvertFrom-PoString -Lines $strLines

				if ($id -ne '') {
					$entries[$id] = $str
				}
			}
			continue
		}

		$i++
	}

	$utf8 = New-Object System.Text.UTF8Encoding($false)
	$num  = $entries.Count

	# Byte offset όπου ξεκινούν τα ίδια τα strings (μετά τα δύο πίνακες offsets)
	$stringsStart = 28 + (8 * $num) + (8 * $num)

	$origTable  = New-Object System.IO.MemoryStream
	$transTable = New-Object System.IO.MemoryStream
	$stringsBuf = New-Object System.IO.MemoryStream

	$pos = $stringsStart
	foreach ($key in $entries.Keys) {
		$bytes = $utf8.GetBytes($key)
		$origTable.Write([BitConverter]::GetBytes([uint32]$bytes.Length), 0, 4)
		$origTable.Write([BitConverter]::GetBytes([uint32]$pos), 0, 4)
		$stringsBuf.Write($bytes, 0, $bytes.Length)
		$stringsBuf.WriteByte(0)
		$pos += $bytes.Length + 1
	}
	foreach ($key in $entries.Keys) {
		$bytes = $utf8.GetBytes([string]$entries[$key])
		$transTable.Write([BitConverter]::GetBytes([uint32]$bytes.Length), 0, 4)
		$transTable.Write([BitConverter]::GetBytes([uint32]$pos), 0, 4)
		$stringsBuf.Write($bytes, 0, $bytes.Length)
		$stringsBuf.WriteByte(0)
		$pos += $bytes.Length + 1
	}

	$header = New-Object System.IO.MemoryStream
	$header.Write([BitConverter]::GetBytes([Convert]::ToUInt32('950412de', 16)), 0, 4) # magic
	$header.Write([BitConverter]::GetBytes([uint32]0), 0, 4)          # revision
	$header.Write([BitConverter]::GetBytes([uint32]$num), 0, 4)       # num strings
	$header.Write([BitConverter]::GetBytes([uint32]28), 0, 4)         # offset original table
	$header.Write([BitConverter]::GetBytes([uint32](28 + 8 * $num)), 0, 4) # offset translated table
	$header.Write([BitConverter]::GetBytes([uint32]0), 0, 4)          # hash table size
	$header.Write([BitConverter]::GetBytes([uint32]0), 0, 4)          # hash table offset

	$out = New-Object System.IO.FileStream($MoPath, [System.IO.FileMode]::Create)
	$out.Write($header.ToArray(), 0, $header.Length)
	$out.Write($origTable.ToArray(), 0, $origTable.Length)
	$out.Write($transTable.ToArray(), 0, $transTable.Length)
	$out.Write($stringsBuf.ToArray(), 0, $stringsBuf.Length)
	$out.Close()

	Write-Host "OK: $num strings -> $MoPath"
}

$root = $PSScriptRoot
$languagesDir = Join-Path $root 'languages'

try {
	Get-ChildItem -Path $languagesDir -Filter '*.po' | ForEach-Object {
		$moPath = Join-Path $languagesDir ($_.BaseName + '.mo')
		Build-MoFile -PoPath $_.FullName -MoPath $moPath
	}
}
catch {
	Write-Error $_
	if (-not $NoPause) { Read-Host 'Πατήστε Enter για έξοδο' }
	exit 1
}

if (-not $NoPause) { Read-Host 'Ολοκληρώθηκε. Πατήστε Enter για έξοδο' }
