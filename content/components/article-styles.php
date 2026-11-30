<style>
        /* Reading Progress Bar */
        #readingProgressBar {
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #6f42c1, #007bff);
            width: 0%;
            z-index: 99999;
            transition: width 0.1s ease-out;
        }

        /* Sub-bar Navigation */
        .article-subbar {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 10px 0;
            font-size: 0.9rem;
        }
        .article-subbar .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
            font-size: 0.88rem;
        }

        /* Hero Article Header */
        .article-header {
            padding: 2.5rem 0 1.5rem;
        }
        .article-title {
            font-weight: 700;
            line-height: 1.35;
            color: #212529;
            margin-bottom: 1.2rem;
        }
        .article-meta-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px;
            color: #6c757d;
            font-size: 0.92rem;
            margin-bottom: 1.5rem;
        }
        .article-meta-bar img.author-avatar-sm {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }

        /* Featured Image */
        .featured-image-container {
            margin: 1.5rem 0 2rem;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            background: #f1f5f9;
            text-align: center;
        }
        .featured-image-container img {
            width: 100%;
            max-height: 520px;
            object-fit: cover;
            display: block;
        }

        /* Table of Contents */
        .toc-box {
            background: #fdfdfe;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #6f42c1;
            border-radius: 8px;
            padding: 18px 22px;
            margin: 2rem 0;
        }
        .toc-box .toc-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .toc-box ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }
        .toc-box li {
            margin-bottom: 8px;
            padding-left: 14px;
            position: relative;
        }
        .toc-box li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #6f42c1;
            font-weight: bold;
        }
        .toc-box li.toc-h3 {
            padding-left: 28px;
            font-size: 0.92rem;
        }
        .toc-box li.toc-h3::before {
            content: "–";
            left: 14px;
        }
        .toc-box a {
            color: #475569;
            text-decoration: none;
            transition: color 0.15s;
        }
        .toc-box a:hover {
            color: #6f42c1;
            text-decoration: underline;
        }

        /* Article Body Typography */
        .article-body {
            font-size: 1.08rem;
            line-height: 1.85;
            color: #2d3748;
        }
        .article-body h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a202c;
            margin-top: 2.2rem;
            margin-bottom: 1rem;
            padding-bottom: 8px;
            border-bottom: 2px solid #edf2f7;
            scroll-margin-top: 100px;
        }
        .article-body h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-top: 1.8rem;
            margin-bottom: 0.8rem;
            scroll-margin-top: 100px;
        }
        .article-body p {
            margin-bottom: 1.3rem;
        }
        .article-body img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1.5rem auto;
            display: block;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .article-body blockquote {
            border-left: 4px solid #6f42c1;
            padding: 12px 20px;
            margin: 1.5rem 0;
            background: #f8fafc;
            font-style: italic;
            color: #4a5568;
            border-radius: 0 8px 8px 0;
        }
        .article-body ul, .article-body ol {
            margin-bottom: 1.3rem;
            padding-left: 25px;
        }
        .article-body li {
            margin-bottom: 0.5rem;
        }
        .article-body table {
            width: 100%;
            margin: 1.5rem 0;
            border-collapse: collapse;
            font-size: 0.95rem;
        }
        .article-body table th, .article-body table td {
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
        }
        .article-body table th {
            background-color: #f1f5f9;
            font-weight: 600;
        }

        /* Social Share Buttons */
        .social-share-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-share {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            color: #fff !important;
            transition: opacity 0.15s;
        }
        .btn-share:hover {
            opacity: 0.9;
        }
        .btn-share-fb { background: #1877f2; }
        .btn-share-tw { background: #0f1419; }
        .btn-share-line { background: #06c755; }
        .btn-share-copy { background: #64748b; }

        /* Author Box */
        .author-card-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin: 2.5rem 0 2rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .author-card-box img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ede9fe;
        }

        /* Admission Call to Action Banner */
        .admission-cta-banner {
            background: linear-gradient(135deg, #4c1d95, #6d28d9 60%, #7c3aed);
            color: #ffffff;
            border-radius: 14px;
            padding: 32px 28px;
            margin: 3rem 0;
            box-shadow: 0 8px 24px rgba(109, 40, 217, 0.25);
            text-align: center;
        }
        .admission-cta-banner h3 {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.55rem;
            margin-bottom: 12px;
        }
        .admission-cta-banner p {
            color: #e9d5ff;
            font-size: 1.05rem;
            max-width: 720px;
            margin: 0 auto 20px;
        }
        .admission-cta-banner .btn-cta-white {
            background: #ffffff;
            color: #5b21b6;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 30px;
            margin: 4px 6px;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .admission-cta-banner .btn-cta-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .admission-cta-banner .btn-cta-outline {
            background: transparent;
            color: #ffffff;
            border: 2px solid #ffffff;
            font-weight: 600;
            padding: 8px 22px;
            border-radius: 30px;
            margin: 4px 6px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.15s;
        }
        .admission-cta-banner .btn-cta-outline:hover {
            background: rgba(255,255,255,0.15);
        }

        /* Related Articles Card */
        .related-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
            background: #fff;
        }
        .related-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        .related-card img {
            height: 160px;
            width: 100%;
            object-fit: cover;
        }
        .badge-cat {
            background: #f3e8ff;
            color: #7e22ce;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-block;
        }
        .badge-cat:hover {
            background: #7e22ce;
            color: #ffffff;
            text-decoration: none;
        }
    </style>
