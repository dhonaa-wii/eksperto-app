<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $resume['name'] }} - Resume</title>
    <style>
        @page { margin: 12mm 22mm 20mm 19mm; }
        body { font: 10.5pt/1.3 "DejaVu Serif", serif; color: #171717; overflow-wrap: break-word; }
        header { padding: 5pt 0 9pt; border-bottom: 1.5pt solid #222; }
        h2, h3, p { margin: 0; }
        .resume-name { font-size: 20pt; line-height: 1.2; font-weight: bold; text-transform: uppercase; }
        .resume-personal p { display: inline-block; width: 48%; vertical-align: top; }
        .resume-signature { margin: 22pt 0 0 auto; width: 40%; text-align: center; page-break-inside: avoid; }
        .resume-signature strong { border-bottom: 1px solid #222; text-transform: uppercase; }
        .resume-photo { float: right; max-height: 62pt; max-width: 60pt; margin-left: 12pt; }
        .resume-school { margin-top: 4pt; }
        .resume-school strong { text-transform: uppercase; }
        .resume-field ul { margin: 0 0 4pt; padding-left: 16pt; }
        h3 { margin: 10pt 0 3pt; border-bottom: .5pt solid #888; font-size: 11pt; text-transform: uppercase; page-break-after: avoid; }
    </style>
</head>
<body>@include('jobseeker.resume-document')</body>
</html>
