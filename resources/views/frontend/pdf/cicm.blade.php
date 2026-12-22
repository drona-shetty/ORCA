<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    <style>
        @page { margin: 24mm 19mm 22mm; }
        body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 10.5pt; line-height: 1.65; }
        .brand { color: #e31f24; font-size: 11pt; font-weight: bold; letter-spacing: 2px; border-bottom: 2px solid #e31f24; padding-bottom: 8px; margin-bottom: 24px; }
        h1 { font-size: 23pt; line-height: 1.2; margin: 0 0 12px; color: #111; }
        .subtitle { color: #555; font-size: 12pt; margin: 0 0 16px; }
        .meta { color: #777; font-size: 9pt; border-bottom: 1px solid #ddd; padding-bottom: 14px; margin-bottom: 22px; }
        .introduction { font-size: 11pt; font-weight: bold; color: #444; margin-bottom: 20px; }
        .article-content { overflow-wrap: break-word; }
        .article-content p { margin: 0 0 12px; text-align: justify; }
        .article-content h2, .article-content h3, .article-content h4 { color: #111; line-height: 1.3; margin: 20px 0 9px; }
        .article-content h2 { font-size: 16pt; }
        .article-content h3 { font-size: 13pt; }
        .article-content img { max-width: 100%; height: auto; }
        .article-content table { width: 100%; border-collapse: collapse; margin: 14px 0; }
        .article-content th, .article-content td { border: 1px solid #ccc; padding: 6px; }
        .article-content blockquote { border-left: 3px solid #e31f24; margin: 14px 0; padding: 4px 12px; color: #555; }
        a { color: #b51b20; text-decoration: none; }
        .footer { position: fixed; bottom: -13mm; left: 0; right: 0; border-top: 1px solid #ddd; padding-top: 6px; color: #888; font-size: 8pt; text-align: center; }
    </style>
</head>
<body>
    <div class="brand">ORCA | CONVERSATIONS IN CHINESE MEDIA</div>
    <h1>{{ $article->title }}</h1>
    @if ($article->subtitle)
        <p class="subtitle">{{ $article->subtitle }}</p>
    @endif
    <div class="meta">
        {{ optional($article->created_at)->format('F j, Y') }}
        @if ($article->authors->isNotEmpty())
            &nbsp; | &nbsp; {{ $article->authors->pluck('name')->implode(', ') }}
        @endif
    </div>
    @if ($article->introduction)
        <div class="introduction">{{ $article->introduction }}</div>
    @endif
    <div class="article-content">{!! $article->content !!}</div>
    <div class="footer">Organisation for Research on China and Asia (ORCA) &nbsp; | &nbsp; orcasia.org</div>
</body>
</html>
