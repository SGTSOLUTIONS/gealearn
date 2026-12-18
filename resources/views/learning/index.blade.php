<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Courses | GeoLearn</title>
    <!-- Bootstrap Icons & basic styling (simulated) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts for a modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        /* ---------- RESET & GLOBAL ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: #0b1e2e;
            line-height: 1.5;
        }

        .learning-page {
            max-width: 1440px;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }

        /* ---------- TOP BAR ---------- */
        .learning-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2.5rem;
            border-bottom: 1px solid #e9eef3;
            background: #ffffff;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .learning-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.35rem;
            color: #0b2b3c;
        }

        .brand-mark {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: #1a5f4b;
            color: white;
            border-radius: 10px;
            font-size: 1.25rem;
        }

        .learning-brand b {
            color: #1a5f4b;
        }

        .learning-nav {
            display: flex;
            gap: 1.8rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .learning-nav a {
            text-decoration: none;
            color: #2c4a5e;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
            padding: 0.3rem 0;
            border-bottom: 2px solid transparent;
        }

        .learning-nav a.active,
        .learning-nav a:hover {
            color: #1a5f4b;
            border-bottom-color: #1a5f4b;
        }

        .learning-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            background: #1a5f4b;
            color: white;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
        }

        .login-link {
            text-decoration: none;
            color: #1a5f4b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 30px;
            border: 1px solid #d0dfd9;
            transition: 0.2s;
        }

        .login-link:hover {
            background: #f0f7f4;
        }

        /* ---------- HERO ---------- */
        .learning-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2.5rem 2.5rem 3rem;
            gap: 2rem;
            background: #54cff3;
            border-bottom: 1px solid #e9eef3;
            flex-wrap: wrap;
        }

        .hero-copy {
            flex: 1 1 500px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #1a5f4b;
            background: #e2f0ea;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            margin-bottom: 1.5rem;
        }

        .hero-copy h1 {
            font-size: clamp(2.2rem, 4vw, 3.4rem);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: #0b1e2e;
            margin-bottom: 1rem;
        }

        .hero-copy h1 span {
            color: #1a5f4b;
            background: linear-gradient(145deg, #1a5f4b, #2b8f6e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-copy p {
            font-size: 1.1rem;
            color: #3e5a6b;
            max-width: 550px;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .primary-button {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: #1a5f4b;
            color: white;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            font-size: 1rem;
            transition: background 0.2s, transform 0.1s;
            border: none;
            cursor: pointer;
        }

        .primary-button:hover {
            background: #0e4a38;
            transform: translateY(-1px);
        }

        .primary-button i {
            font-size: 1rem;
        }

        .secondary-button {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: white;
            color: #1a5f4b;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            font-size: 1rem;
            border: 1px solid #cbdcd5;
            transition: 0.2s;
        }

        .secondary-button:hover {
            background: #f2f9f6;
            border-color: #1a5f4b;
        }

        .hero-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            font-size: 0.9rem;
            color: #2c4a5e;
        }

        .hero-trust span {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .hero-trust i {
            color: #1a5f4b;
            font-size: 1rem;
        }

        /* hero art - decorative */
        .hero-art {
            flex: 1 1 380px;
            position: relative;
            min-height: 360px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .orbit {
            position: absolute;
            width: 280px;
            height: 280px;
            border: 2px dashed rgb(0, 0, 0);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: spin 30s linear infinite;
        }

        .orbit-two {
            width: 360px;
            height: 360px;
            border-color: rgb(0, 0, 0);
            animation-duration: 45s;
        }

        @keyframes spin {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .earth {
            width: 190px;
            height: 190px;
            background: radial-gradient(circle at 30% 30%, #3a9e7a, #1a5f4b);
            border-radius: 50%;
            position: relative;
            box-shadow: 0 15px 35px -8px rgba(26, 95, 75, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .earth-grid {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background-image: 
                linear-gradient(to right, rgba(255,255,255,0.15) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,0.15) 1px, transparent 1px);
            background-size: 25px 25px;
            opacity: 0.4;
        }

        .map-pin {
            position: absolute;
            font-size: 1.3rem;
            color: #ffd966;
            text-shadow: 0 2px 6px rgba(0,0,0,0.2);
            animation: float 4s ease-in-out infinite;
        }

        .pin-one { top: 15%; left: 20%; animation-delay: 0s; }
        .pin-two { bottom: 20%; right: 15%; animation-delay: 0.8s; }
        .pin-three { top: 40%; right: 10%; animation-delay: 1.5s; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .floating-label {
            position: absolute;
            background: white;
            padding: 0.8rem 1.2rem;
            border-radius: 18px;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            border: 1px solid #edf2f0;
            white-space: nowrap;
        }

        .floating-label i {
            font-size: 1.3rem;
            color: #1a5f4b;
        }

        .floating-label b {
            display: block;
            font-size: 0.9rem;
            color: #0b1e2e;
        }

        .floating-label small {
            font-size: 0.75rem;
            color: #5d7a8c;
        }

        .label-top {
            top: 10px;
            right: 0;
        }

        .label-bottom {
            bottom: 10px;
            left: 0;
        }

        /* ---------- BENEFITS ---------- */
        .learning-benefits {
            display: flex;
            justify-content: space-around;
            padding: 2rem 2.5rem;
            gap: 1.5rem;
            background: #ffffff;
            border-bottom: 1px solid #e9eef3;
            flex-wrap: wrap;
        }

        .learning-benefits > div {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .benefit-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .benefit-icon.green {
            background: #e2f0ea;
            color: #1a5f4b;
        }

        .benefit-icon.blue {
            background: #e3eef9;
            color: #2a6f9c;
        }

        .benefit-icon.purple {
            background: #ede7f6;
            color: #5e4b8b;
        }

        .learning-benefits b {
            display: block;
            font-size: 1rem;
            color: #0b1e2e;
        }

        .learning-benefits small {
            font-size: 0.85rem;
            color: #5d7a8c;
        }

        /* ---------- CATALOG ---------- */
        .catalog-section {
            padding: 2.5rem 2.5rem 3rem;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .section-kicker {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #1a5f4b;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #0b1e2e;
            margin: 0.3rem 0;
            letter-spacing: -0.02em;
        }

        .section-heading p {
            color: #5d7a8c;
            font-size: 1rem;
            max-width: 480px;
        }

        .course-total {
            background: #f0f7f4;
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #1a5f4b;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        /* search */
        .catalog-toolbar {
            margin-bottom: 1.8rem;
        }

        .course-search {
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #dbe4e8;
            border-radius: 60px;
            padding: 0.2rem 0.2rem 0.2rem 1.2rem;
            max-width: 460px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: border 0.2s;
        }

        .course-search:focus-within {
            border-color: #1a5f4b;
            box-shadow: 0 0 0 3px rgba(26, 95, 75, 0.1);
        }

        .course-search i {
            color: #8ba3b2;
            font-size: 1.1rem;
        }

        .course-search input {
            border: none;
            padding: 0.7rem 0.8rem;
            font-size: 0.95rem;
            width: 100%;
            outline: none;
            background: transparent;
            font-family: inherit;
        }

        .course-search input::placeholder {
            color: #9bb1c0;
        }

        .course-search button {
            background: none;
            border: none;
            padding: 0.5rem 1rem;
            color: #8ba3b2;
            cursor: pointer;
            font-size: 1rem;
            border-radius: 30px;
            transition: background 0.2s;
        }

        .course-search button:hover {
            background: #f0f5f7;
        }

        /* filter chips */
        .course-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 0.7rem;
            margin-bottom: 2.5rem;
        }

        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #ffffff;
            border: 1px solid #dbe4e8;
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.9rem;
            color: #2c4a5e;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .filter-chip i {
            font-size: 1rem;
        }

        .filter-chip span {
            background: #ecf3f0;
            padding: 0.1rem 0.6rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #1a5f4b;
            margin-left: 0.2rem;
        }

        .filter-chip.active {
            background: #1a5f4b;
            border-color: #1a5f4b;
            color: white;
        }

        .filter-chip.active span {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .filter-chip:hover {
            border-color: #1a5f4b;
            background: #f6fcf9;
        }

        .filter-chip.active:hover {
            background: #0e4a38;
        }

        /* course grid */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .course-item {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .course-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #e9eef3;
            box-shadow: 0 8px 20px -8px rgba(0, 0, 0, 0.06);
            transition: box-shadow 0.25s, transform 0.2s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .course-card:hover {
            box-shadow: 0 20px 30px -12px rgba(26, 95, 75, 0.15);
            transform: translateY(-4px);
        }

        .course-image {
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: linear-gradient(135deg, #e2f0ea, #c8e0d6);
        }

        .course-image.image-python {
            background: linear-gradient(135deg, #2b5b8c, #1f4970);
        }
        .course-image.image-remote {
            background: linear-gradient(135deg, #1e5f6b, #0e4a55);
        }
        .course-image.image-lidar {
            background: linear-gradient(135deg, #4a5b8c, #2f3f6b);
        }
        .course-image.image-environment {
            background: linear-gradient(135deg, #2b6b4a, #1b4f38);
        }
        .course-image.image-analysis {
            background: linear-gradient(135deg, #6b4a8c, #4f2f6b);
        }
        .course-image.image-webgis {
            background: linear-gradient(135deg, #2b7a8c, #1b5a6b);
        }

        .image-tag {
            position: absolute;
            top: 12px;
            left: 16px;
            background: rgba(255, 255, 255, 0.9);
            padding: 0.2rem 0.8rem;
            border-radius: 40px;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            color: #0b1e2e;
            text-transform: uppercase;
            backdrop-filter: blur(4px);
        }

        .course-image-icon {
            font-size: 3.5rem;
            color: rgba(255, 255, 255, 0.8);
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));
        }

        .course-body {
            padding: 1.5rem 1.5rem 1.8rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .course-badges {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .course-badge {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0.2rem 0.8rem;
            border-radius: 40px;
            letter-spacing: 0.02em;
        }

        .badge-beginner { background: #e2f0ea; color: #1a5f4b; }
        .badge-intermediate { background: #fff1d6; color: #b26b00; }
        .badge-advanced { background: #f3e5f5; color: #6a1b9a; }
        .badge-free { background: #d4edda; color: #0e4a38; }
        .badge-premium { background: #fce8e6; color: #c0392b; }

        .course-body h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.6rem;
            line-height: 1.35;
            letter-spacing: -0.01em;
        }

        .course-body h3 a {
            color: #0b1e2e;
            text-decoration: none;
            transition: color 0.2s;
        }

        .course-body h3 a:hover {
            color: #1a5f4b;
        }

        .course-body p {
            font-size: 0.9rem;
            color: #5d7a8c;
            margin-bottom: 1.2rem;
            line-height: 1.5;
            flex: 1;
        }

        .course-stats {
            display: flex;
            gap: 1.2rem;
            font-size: 0.8rem;
            color: #5d7a8c;
            margin-bottom: 1.2rem;
        }

        .course-stats i {
            margin-right: 0.2rem;
            color: #1a5f4b;
        }

        .course-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #edf2f0;
            padding-top: 1rem;
            margin-top: auto;
        }

        .course-price {
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            color: #1a5f4b;
        }

        .course-price.premium {
            color: #b26b00;
        }

        .course-price i {
            font-size: 0.9rem;
        }

        .course-start {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1a5f4b;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            transition: gap 0.2s;
        }

        .course-start:hover {
            gap: 0.5rem;
            color: #0e4a38;
        }

        .course-start i {
            font-size: 0.9rem;
        }

        /* no courses / no results */
        .no-courses {
            text-align: center;
            padding: 4rem 2rem;
            background: #f9fdfb;
            border-radius: 30px;
            border: 1px dashed #c8ddd4;
        }

        .no-courses i {
            font-size: 3rem;
            color: #1a5f4b;
            opacity: 0.5;
            margin-bottom: 1rem;
        }

        .no-courses h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #0b1e2e;
        }

        .no-courses p {
            color: #5d7a8c;
            margin-bottom: 1.5rem;
        }

        .d-none {
            display: none !important;
        }

        /* ---------- LEARNING PATH SECTION ---------- */
        .learning-path-section {
            display: flex;
            gap: 3rem;
            padding: 3rem 2.5rem;
            background: linear-gradient(135deg, #f6fcf9, #ffffff);
            border-top: 1px solid #e9eef3;
            border-bottom: 1px solid #e9eef3;
            flex-wrap: wrap;
        }

        .path-copy {
            flex: 1 1 360px;
        }

        .path-copy h2 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0.4rem 0 1rem;
            letter-spacing: -0.02em;
            color: #0b1e2e;
        }

        .path-copy p {
            color: #3e5a6b;
            font-size: 1.05rem;
            margin-bottom: 2rem;
            max-width: 450px;
        }

        .path-steps {
            flex: 1 1 400px;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .path-step {
            display: flex;
            align-items: flex-start;
            gap: 1.2rem;
            background: white;
            padding: 1.2rem 1.5rem;
            border-radius: 20px;
            border: 1px solid #e9eef3;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            transition: 0.2s;
        }

        .path-step:hover {
            border-color: #c8ddd4;
            box-shadow: 0 8px 18px -8px rgba(26, 95, 75, 0.12);
        }

        .path-step span {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a5f4b;
            background: #e2f0ea;
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .path-step b {
            display: block;
            font-size: 1.05rem;
            color: #0b1e2e;
            margin-bottom: 0.2rem;
        }

        .path-step small {
            font-size: 0.85rem;
            color: #5d7a8c;
            line-height: 1.4;
        }

        /* ---------- FOOTER ---------- */
        .learning-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 2.5rem;
            background: #ffffff;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .learning-footer p {
            color: #5d7a8c;
            font-size: 0.9rem;
        }

        .learning-footer a:last-child {
            text-decoration: none;
            color: #1a5f4b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.9rem;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 1024px) {
            .learning-topbar {
                padding: 1rem 1.5rem;
            }
            .learning-hero, .catalog-section, .learning-path-section, .learning-footer {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
            .learning-benefits {
                padding: 1.5rem;
            }
            .floating-label {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .learning-hero {
                flex-direction: column-reverse;
                text-align: center;
            }
            .hero-copy p {
                margin-left: auto;
                margin-right: auto;
            }
            .hero-actions {
                justify-content: center;
            }
            .hero-trust {
                justify-content: center;
            }
            .section-heading {
                flex-direction: column;
                align-items: flex-start;
            }
            .course-grid {
                grid-template-columns: 1fr;
            }
            .learning-benefits > div {
                flex: 1 1 100%;
                justify-content: center;
            }
            .path-step {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .learning-topbar {
                flex-direction: column;
                align-items: flex-start;
            }
            .learning-nav {
                gap: 1rem;
                flex-wrap: wrap;
            }
            .hero-copy h1 {
                font-size: 2rem;
            }
            .course-filters {
                gap: 0.5rem;
            }
            .filter-chip {
                padding: 0.4rem 0.9rem;
                font-size: 0.8rem;
            }
            .course-search {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="learning-page">

    <!-- Navigation -->
    <header class="learning-topbar">
        <a href="#" class="learning-brand">
            <span class="brand-mark">
                <i class="bi bi-globe-asia-australia"></i>
            </span>
            <span>Geo<b>Learn</b></span>
        </a>

        <nav class="learning-nav" aria-label="Main navigation">
            <a href="#courses" class="active">Courses</a>
            <a href="#courses" data-nav-filter="gis">GIS</a>
            <a href="#courses" data-nav-filter="python">Python</a>
            <a href="#courses" data-nav-filter="remote-sensing">Remote Sensing</a>
            <a href="#learning-path">Learning Path</a>
        </nav>

        <div class="learning-user">
            <span class="user-avatar">U</span>
            <!-- login link removed for simplicity, but can be added -->
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="learning-hero">
            <div class="hero-copy">
                <span class="eyebrow">
                    <i class="bi bi-stars"></i> LEARN · PRACTICE · GROW
                </span>
                <h1>Explore the World Through <span>GIS.</span></h1>
                <p>Learn GIS, Python, Remote Sensing and Spatial Analysis through practical, step-by-step courses designed to build your geospatial skills.</p>
                <div class="hero-actions">
                    <a href="#courses" class="primary-button">
                        Explore Courses <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#learning-path" class="secondary-button">
                        <i class="bi bi-signpost-split"></i> Learning Path
                    </a>
                </div>
                <div class="hero-trust">
                    <span><i class="bi bi-check-circle-fill"></i> Learn at your own pace</span>
                    <span><i class="bi bi-check-circle-fill"></i> Practical lessons</span>
                    <span><i class="bi bi-check-circle-fill"></i> GIS-focused learning</span>
                </div>
            </div>

            <!-- Decorative GIS illustration -->
            <div class="hero-art" aria-hidden="true">
                <div class="orbit"></div>
                <div class="orbit orbit-two"></div>
                <div class="earth">
                    <div class="earth-grid"></div>
                    <span class="map-pin pin-one"><i class="bi bi-geo-alt-fill"></i></span>
                    <span class="map-pin pin-two"><i class="bi bi-geo-alt-fill"></i></span>
                    <span class="map-pin pin-three"><i class="bi bi-geo-alt-fill"></i></span>
                </div>
                <div class="floating-label label-top">
                    <i class="bi bi-map"></i>
                    <span><b>Geospatial Data</b><small>Explore spatial information</small></span>
                </div>
                <div class="floating-label label-bottom">
                    <i class="bi bi-layers"></i>
                    <span><b>GIS Skills</b><small>Learn step by step</small></span>
                </div>
            </div>
        </section>

        <!-- Benefits -->
        <section class="learning-benefits">
            <div>
                <span class="benefit-icon green"><i class="bi bi-map"></i></span>
                <span><b>GIS Fundamentals</b><small>Build your mapping foundation</small></span>
            </div>
            <div>
                <span class="benefit-icon blue"><i class="bi bi-code-slash"></i></span>
                <span><b>Practical Learning</b><small>Develop technical skills step by step</small></span>
            </div>
            <div>
                <span class="benefit-icon purple"><i class="bi bi-globe2"></i></span>
                <span><b>Spatial Intelligence</b><small>Understand data through geography</small></span>
            </div>
        </section>
        <!-- Course Catalog -->
        <section class="catalog-section" id="courses">
            <div class="section-heading">
                <div>
                    <span class="section-kicker">YOUR LEARNING STARTS HERE</span>
                    <h2>Explore Courses</h2>
                    <p>Find the right course and start building your geospatial skills.</p>
                </div>
                <span class="course-total">
                    <i class="bi bi-collection-play"></i> {{ $courses->count() }} Courses
                </span>
            </div>

            <!-- Search -->
            <div class="catalog-toolbar">
                <label class="course-search" for="courseSearch">
                    <i class="bi bi-search"></i>
                    <input type="search" id="courseSearch" placeholder="Search courses or topics..." autocomplete="off" aria-label="Search courses">
                    <button type="button" id="clearSearch" class="d-none" aria-label="Clear search" title="Clear search">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </label>
            </div>

            <!-- Category Filters -->
            @php
                $categoryCounts = [
                    'all' => $courses->count(),
                    'gis' => 0,
                    'python' => 0,
                    'remote-sensing' => 0,
                ];
                foreach ($courses as $item) {
                    $rawCategory = $item->category_slug ?? (is_string($item->category ?? null) ? $item->category : null);
                    $searchText = \Illuminate\Support\Str::lower(($item->title ?? '') . ' ' . ($item->description ?? ''));
                    if ($rawCategory) {
                        $itemCategory = \Illuminate\Support\Str::slug($rawCategory);
                    } elseif (str_contains($searchText, 'python')) {
                        $itemCategory = 'python';
                    } elseif (str_contains($searchText, 'remote sensing') || str_contains($searchText, 'remotely sensed')) {
                        $itemCategory = 'remote-sensing';
                    } else {
                        $itemCategory = 'gis';
                    }
                    if (array_key_exists($itemCategory, $categoryCounts) && $itemCategory !== 'all') {
                        $categoryCounts[$itemCategory]++;
                    }
                }
            @endphp

            <div class="course-filters" id="categoryFilters">
                <button type="button" class="filter-chip active" data-filter="all" aria-pressed="true">
                    All Courses <span>{{ $categoryCounts['all'] }}</span>
                </button>
                <button type="button" class="filter-chip" data-filter="gis" aria-pressed="false">
                    <i class="bi bi-globe2"></i> GIS <span>{{ $categoryCounts['gis'] }}</span>
                </button>
                <button type="button" class="filter-chip" data-filter="python" aria-pressed="false">
                    <i class="bi bi-code-slash"></i> Python <span>{{ $categoryCounts['python'] }}</span>
                </button>
                <button type="button" class="filter-chip" data-filter="remote-sensing" aria-pressed="false">
                    <i class="bi bi-satellite"></i> Remote Sensing <span>{{ $categoryCounts['remote-sensing'] }}</span>
                </button>
            </div>

            <!-- Courses Grid -->
<<<<<<< Updated upstream
            @if($courses->isEmpty())
                <div class="no-courses">
                    <i class="bi bi-journal-bookmark"></i>
                    <h3>No courses available yet</h3>
                    <p>Courses will appear here once they are added.</p>
                </div>
            @else
                <div class="course-grid" id="courseGrid">
                    @foreach($courses as $course)
                        @php
                            $rawCategory = $course->category_slug ?? (is_string($course->category ?? null) ? $course->category : null);
                            $searchText = \Illuminate\Support\Str::lower(($course->title ?? '') . ' ' . ($course->description ?? ''));
                            if ($rawCategory) {
                                $category = \Illuminate\Support\Str::slug($rawCategory);
                            } elseif (str_contains($searchText, 'python')) {
                                $category = 'python';
                            } elseif (str_contains($searchText, 'remote sensing') || str_contains($searchText, 'remotely sensed')) {
                                $category = 'remote-sensing';
                            } else {
                                $category = 'gis';
                            }
=======
            <div class="course-grid" id="courseGrid">
                <!-- Course 1 -->
                <article class="course-item" data-category="gis" data-title="introduction to gis" data-description="learn the basics of geographic information systems and mapping">
                    <div class="course-card">
                        <div class="course-image image-fundamentals">
                            <span class="image-tag">GIS LEARNING</span>
                            <i class="bi bi-map course-image-icon"></i>
                        </div>
                        <div class="course-body">
                            <div class="course-badges">
                                <span class="course-badge badge-beginner">Beginner</span>
                                <span class="course-badge badge-free">FREE</span>
                            </div>
                            <h3><a href="#">Introduction to GIS</a></h3>
                            <p>Learn the basics of geographic information systems and mapping. Perfect for beginners.</p>
                            <div class="course-stats">
                                <span><i class="bi bi-collection"></i> 5 modules</span>
                                <span><i class="bi bi-journal-text"></i> 25 lessons</span>
                            </div>
                            <div class="course-footer">
                                <span class="course-price"><i class="bi bi-unlock"></i> Free access</span>
<a href="{{ route('learning.course', $course->slug) }}"
   class="course-start"
   aria-label="Start learning {{ $course->title }}">
    Start Learning
    <i class="bi bi-arrow-up-right"></i>
</a>                            </div>
                        </div>
                    </div>
                </article>
>>>>>>> Stashed changes

                            $level = strtolower($course->level ?? 'beginner');
                            $levelClass = match ($level) {
                                'advanced' => 'badge-advanced',
                                'intermediate' => 'badge-intermediate',
                                default => 'badge-beginner',
                            };

                            if (str_contains($searchText, 'python')) {
                                $imageClass = 'image-python'; $imageIcon = 'bi-code-slash'; $imageLabel = 'PYTHON';
                            } elseif (str_contains($searchText, 'remote sensing') || str_contains($searchText, 'remotely sensed')) {
                                $imageClass = 'image-remote'; $imageIcon = 'bi-satellite'; $imageLabel = 'REMOTE SENSING';
                            } elseif (str_contains($searchText, 'lidar') || str_contains($searchText, '3d mapping')) {
                                $imageClass = 'image-lidar'; $imageIcon = 'bi-broadcast'; $imageLabel = '3D MAPPING';
                            } elseif (str_contains($searchText, 'environment') || str_contains($searchText, 'climate')) {
                                $imageClass = 'image-environment'; $imageIcon = 'bi-tree'; $imageLabel = 'ENVIRONMENT';
                            } elseif (str_contains($searchText, 'analysis') || str_contains($searchText, 'spatial')) {
                                $imageClass = 'image-analysis'; $imageIcon = 'bi-bar-chart-line'; $imageLabel = 'SPATIAL ANALYSIS';
                            } elseif (str_contains($searchText, 'web gis') || str_contains($searchText, 'webgis')) {
                                $imageClass = 'image-webgis'; $imageIcon = 'bi-globe'; $imageLabel = 'WEB GIS';
                            } else {
                                $imageClass = 'image-fundamentals'; $imageIcon = 'bi-map'; $imageLabel = 'GIS LEARNING';
                            }

                            $modulesCount = (int) ($course->modules_count ?? 0);
                            $isFree = (bool) $course->is_free;
                        @endphp

                        <article class="course-item"
                            data-category="{{ $category }}"
                            data-title="{{ \Illuminate\Support\Str::lower($course->title ?? '') }}"
                            data-description="{{ \Illuminate\Support\Str::lower($course->description ?? '') }}">

                            <div class="course-card">
                                <div class="course-image {{ $imageClass }}">
                                    <span class="image-tag">{{ $imageLabel }}</span>
                                    <i class="bi {{ $imageIcon }} course-image-icon"></i>
                                </div>

                                <div class="course-body">
                                    <div class="course-badges">
                                        <span class="course-badge {{ $levelClass }}">{{ ucfirst($level) }}</span>
                                        @if($isFree)
                                            <span class="course-badge badge-free">FREE</span>
                                        @else
                                            <span class="course-badge badge-premium">PREMIUM</span>
                                        @endif
                                    </div>

                                    <h3><a href="{{ route('learning.course', $course->slug) }}">{{ $course->title }}</a></h3>

                                    <p>{{ \Illuminate\Support\Str::limit($course->description ?? 'Explore this course and develop your skills.', 125) }}</p>

                                    <div class="course-stats">
                                        <span><i class="bi bi-collection"></i> {{ $modulesCount }} modules</span>
                                        <span><i class="bi bi-journal-text"></i> {{ $modulesCount * 5 }} lessons</span>
                                    </div>

                                    <div class="course-footer">
                                        <span class="course-price {{ $isFree ? '' : 'premium' }}">
                                            @if($isFree)
                                                <i class="bi bi-unlock"></i> Free access
                                            @else
                                                <i class="bi bi-gem"></i> Premium course
                                            @endif
                                        </span>

                                        <a href="{{ route('learning.course', $course->slug) }}"
                                           class="course-start"
                                           aria-label="Start learning {{ $course->title }}">
                                            Start Learning <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- No search results message -->
                <div id="noResults" class="no-courses d-none" aria-live="polite">
                    <i class="bi bi-search"></i>
                    <h3>No matching courses found</h3>
                    <p>Try another keyword or choose a different category.</p>
                    <button type="button" class="primary-button" id="resetFilters">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </button>
                </div>
            @endif
        </section>
        <!-- Learning Path -->
        <section class="learning-path-section" id="learning-path">
            <div class="path-copy">
                <span class="section-kicker">YOUR LEARNING JOURNEY</span>
                <h2>Build Your GIS Skills Step by Step</h2>
                <p>Start with the fundamentals, practise your skills and gradually explore advanced geospatial concepts.</p>
                <a href="#courses" class="primary-button">
                    Find Your Course <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="path-steps">
                <div class="path-step">
                    <span>01</span>
                    <div><b>Learn the Fundamentals</b><small>Understand maps, spatial data and GIS concepts.</small></div>
                </div>
                <div class="path-step">
                    <span>02</span>
                    <div><b>Practise with Tools</b><small>Explore GIS software and geospatial workflows.</small></div>
                </div>
                <div class="path-step">
                    <span>03</span>
                    <div><b>Explore Advanced Skills</b><small>Discover Python, remote sensing and spatial analysis.</small></div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="learning-footer">
        <a href="#" class="learning-brand">
            <span class="brand-mark"><i class="bi bi-globe-asia-australia"></i></span>
            <span>Geo<b>Learn</b></span>
        </a>
        <p>Learn GIS. Explore Data. Build Your Skills.</p>
        <a href="#courses">Explore Courses <i class="bi bi-arrow-up"></i></a>
    </footer>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('courseSearch');
        const clearSearch = document.getElementById('clearSearch');
        const filters = document.querySelectorAll('.filter-chip');
        const navFilters = document.querySelectorAll('[data-nav-filter]');
        const courseItems = document.querySelectorAll('.course-item');
        const noResults = document.getElementById('noResults');
        const resetButton = document.getElementById('resetFilters');

        let activeFilter = 'all';

        function filterCourses() {
            const query = (searchInput?.value || '').trim().toLocaleLowerCase();
            let visibleCount = 0;

            courseItems.forEach(function (item) {
                const title = item.dataset.title || '';
                const description = item.dataset.description || '';
                const category = item.dataset.category || 'gis';

                const matchesSearch = title.includes(query) || description.includes(query);
                const matchesCategory = activeFilter === 'all' || category === activeFilter;
                const visible = matchesSearch && matchesCategory;

                item.hidden = !visible;
                if (visible) visibleCount++;
            });

            if (noResults) {
                noResults.classList.toggle('d-none', visibleCount !== 0);
            }

            if (clearSearch && searchInput) {
                clearSearch.classList.toggle('d-none', searchInput.value.length === 0);
            }
        }

        function setActiveFilter(filter) {
            activeFilter = filter;
            filters.forEach(function (button) {
                const active = button.dataset.filter === filter;
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            filterCourses();
        }

        filters.forEach(function (button) {
            button.addEventListener('click', function () {
                setActiveFilter(button.dataset.filter || 'all');
            });
        });

        navFilters.forEach(function (link) {
            link.addEventListener('click', function (event) {
                const filter = link.dataset.navFilter;
                if (!filter) return;
                event.preventDefault();
                setActiveFilter(filter);
                document.getElementById('courses')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', filterCourses);
        }

        if (clearSearch && searchInput) {
            clearSearch.addEventListener('click', function () {
                searchInput.value = '';
                filterCourses();
                searchInput.focus();
            });
        }

        if (resetButton) {
            resetButton.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                setActiveFilter('all');
                document.getElementById('courses')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        filterCourses();
    });
</script>
</body>
</html>