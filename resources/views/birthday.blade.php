<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday, My Love 💖</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --pink-soft: #f9a8d4;
            --pink-light: #fce7f3;
            --pink-deep: #ec4899;
            --pink-blush: #fdf2f8;
            --cream: #fef9f0;
            --cream-warm: #fdf6ec;
            --gold: #f59e0b;
            --text-dark: #4a1942;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Lato', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ===== TYPOGRAPHY ===== */
        .font-script { font-family: 'Great Vibes', cursive; }
        .font-elegant { font-family: 'Cormorant Garamond', serif; }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes floatSparkle {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 1; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 0.6; }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(249, 168, 212, 0.5), 0 0 40px rgba(249, 168, 212, 0.3); }
            50% { box-shadow: 0 0 40px rgba(249, 168, 212, 0.9), 0 0 80px rgba(249, 168, 212, 0.5); }
        }
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            14% { transform: scale(1.1); }
            28% { transform: scale(1); }
            42% { transform: scale(1.08); }
            70% { transform: scale(1); }
        }
        @keyframes confettiFall {
            0% { transform: translateY(-100px) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        @keyframes flip {
            0% { transform: rotateY(0); }
            100% { transform: rotateY(180deg); }
        }
        @keyframes glow-border {
            0%, 100% { border-color: rgba(249, 168, 212, 0.6); }
            50% { border-color: rgba(236, 72, 153, 0.9); }
        }
        @keyframes musicPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        @keyframes sparkleFloat {
            0% { opacity: 0; transform: translateY(0) scale(0); }
            20% { opacity: 1; transform: translateY(-10px) scale(1); }
            80% { opacity: 1; transform: translateY(-40px) scale(1); }
            100% { opacity: 0; transform: translateY(-60px) scale(0); }
        }

        .fade-up { opacity: 0; animation: fadeUp 1s ease forwards; }
        .fade-in { opacity: 0; animation: fadeIn 1.5s ease forwards; }
        .delay-1 { animation-delay: 0.3s; }
        .delay-2 { animation-delay: 0.6s; }
        .delay-3 { animation-delay: 0.9s; }
        .delay-4 { animation-delay: 1.2s; }
        .delay-5 { animation-delay: 1.5s; }

        /* ===== HERO SECTION ===== */
        #hero {
            position: relative;
            width: 100%;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(135deg, #fce7f3 0%, #fdf2f8 30%, #fff0f5 60%, #fce7f3 100%);
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(249, 168, 212, 0.4) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(251, 207, 232, 0.5) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 0%, rgba(255, 182, 213, 0.3) 0%, transparent 60%),
                linear-gradient(180deg, #fce7f3 0%, #fdf6ec 50%, #fce7f3 100%);
            z-index: 1;
        }

        .hero-photo-frame {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .hero-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: blur(2px) brightness(0.85) saturate(1.2);
            transform: scale(1.05);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(252, 231, 243, 0.6) 0%,
                rgba(253, 242, 248, 0.5) 30%,
                rgba(255, 192, 203, 0.4) 60%,
                rgba(252, 231, 243, 0.7) 100%
            );
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 2rem;
        }

        .hero-title {
            font-family: 'Great Vibes', cursive;
            font-size: clamp(3rem, 8vw, 7rem);
            color: #be185d;
            text-shadow:
                0 0 30px rgba(236, 72, 153, 0.4),
                0 0 60px rgba(249, 168, 212, 0.3),
                2px 2px 8px rgba(0,0,0,0.1);
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero-subtitle {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.1rem, 2.5vw, 1.6rem);
            font-style: italic;
            color: #9d174d;
            font-weight: 300;
            letter-spacing: 0.05em;
            margin-bottom: 2.5rem;
            text-shadow: 0 1px 3px rgba(255,255,255,0.8);
        }

        .btn-celebrate {
            display: inline-block;
            padding: 1rem 3rem;
            background: linear-gradient(135deg, #f472b6, #ec4899, #db2777);
            color: white;
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            animation: pulse-glow 2s ease-in-out infinite;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-celebrate::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2.5s infinite;
        }

        .btn-celebrate:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 15px 40px rgba(236, 72, 153, 0.5);
        }

        /* Floating petals */
        .petal {
            position: absolute;
            font-size: 1.5rem;
            animation: floatSparkle 4s ease-in-out infinite;
            pointer-events: none;
            z-index: 5;
        }

        /* ===== SCROLL INDICATOR ===== */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            animation: fadeIn 2s ease 2s both;
        }

        .scroll-dot {
            width: 2px;
            height: 40px;
            background: linear-gradient(to bottom, transparent, #ec4899);
            margin: 0 auto;
            border-radius: 2px;
        }

        /* ===== SECTION STYLES ===== */
        .section-divider {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, #f472b6, transparent);
            margin: 1rem auto 2rem;
        }

        /* ===== ABOUT SECTION ===== */
        #about {
            background: linear-gradient(160deg, #fdf2f8 0%, var(--cream-warm) 50%, #fdf2f8 100%);
            padding: 8rem 2rem;
            position: relative;
            overflow: hidden;
        }

        #about::before {
            content: '';
            position: absolute;
            top: -100px; right: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(249, 168, 212, 0.2), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        #about::after {
            content: '';
            position: absolute;
            bottom: -100px; left: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(251, 207, 232, 0.2), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .photo-frame {
            border-radius: 30px;
            overflow: hidden;
            border: 4px solid rgba(249, 168, 212, 0.6);
            box-shadow:
                0 0 30px rgba(249, 168, 212, 0.4),
                0 0 60px rgba(249, 168, 212, 0.2),
                0 20px 60px rgba(0,0,0,0.1);
            animation: glow-border 3s ease-in-out infinite, pulse-glow 4s ease-in-out infinite;
            position: relative;
            max-width: 420px;
            margin: 0 auto;
        }

        .photo-frame img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .photo-frame:hover img {
            transform: scale(1.04);
        }

        .photo-frame-inner {
            position: absolute;
            inset: 8px;
            border: 1px solid rgba(249, 168, 212, 0.4);
            border-radius: 24px;
            pointer-events: none;
            z-index: 2;
        }

        .sparkle {
            position: absolute;
            font-size: 1.2rem;
            animation: sparkleFloat 3s ease-in-out infinite;
            pointer-events: none;
            z-index: 10;
        }

        /* ===== GALLERY SECTION ===== */
        #gallery {
            background: linear-gradient(160deg, var(--cream-warm) 0%, #fce7f3 50%, var(--cream-warm) 100%);
            padding: 8rem 2rem;
            position: relative;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .gallery-item {
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            position: relative;
            box-shadow: 0 8px 30px rgba(236, 72, 153, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid rgba(249, 168, 212, 0.3);
        }

        .gallery-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow:
                0 20px 60px rgba(236, 72, 153, 0.25),
                0 0 30px rgba(249, 168, 212, 0.3);
            border-color: rgba(249, 168, 212, 0.8);
        }

        .gallery-item img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease, filter 0.3s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
            filter: brightness(1.05) saturate(1.1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(236, 72, 153, 0.3), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 1.5rem;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-icon {
            color: white;
            font-size: 2rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            transform: translateY(10px);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover .gallery-icon {
            transform: translateY(0);
        }

        /* ===== LIGHTBOX ===== */
        .lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(74, 25, 66, 0.95);
            backdrop-filter: blur(10px);
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .lightbox.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .lightbox-content {
            max-width: 800px;
            width: 100%;
            position: relative;
        }

        .lightbox-img {
            width: 100%;
            max-height: 80vh;
            object-fit: contain;
            border-radius: 20px;
            border: 3px solid rgba(249, 168, 212, 0.5);
            box-shadow: 0 0 60px rgba(249, 168, 212, 0.3);
        }

        .lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: none;
            border: none;
            color: #f9a8d4;
            font-size: 2rem;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .lightbox-close:hover { transform: scale(1.2) rotate(90deg); }

        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(249, 168, 212, 0.2);
            border: 1px solid rgba(249, 168, 212, 0.4);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            backdrop-filter: blur(5px);
        }

        .lightbox-nav:hover {
            background: rgba(249, 168, 212, 0.4);
            transform: translateY(-50%) scale(1.1);
        }

        .lightbox-prev { left: -70px; }
        .lightbox-next { right: -70px; }

        @media (max-width: 768px) {
            .lightbox-prev { left: -15px; }
            .lightbox-next { right: -15px; }
        }

        /* ===== WHY AMAZING - FLIP CARDS ===== */
        #why-amazing {
            background: linear-gradient(160deg, #fce7f3 0%, var(--cream) 50%, #fce7f3 100%);
            padding: 8rem 2rem;
            position: relative;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 2rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .flip-card {
            height: 280px;
            perspective: 1000px;
            cursor: pointer;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        .flip-card:hover .flip-card-inner,
        .flip-card.flipped .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-front, .flip-back {
            position: absolute;
            inset: 0;
            border-radius: 24px;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            text-align: center;
        }

        .flip-front {
            background: linear-gradient(145deg, #fdf2f8, #fce7f3);
            border: 2px solid rgba(249, 168, 212, 0.4);
            box-shadow: 0 8px 30px rgba(236, 72, 153, 0.1);
        }

        .flip-back {
            background: linear-gradient(145deg, #be185d, #9d174d);
            border: 2px solid rgba(249, 168, 212, 0.3);
            transform: rotateY(180deg);
            box-shadow: 0 8px 30px rgba(157, 23, 77, 0.3);
        }

        .flip-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: heartbeat 2s ease-in-out infinite;
        }

        .flip-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: #be185d;
        }

        .flip-hint {
            font-size: 0.75rem;
            color: #f9a8d4;
            margin-top: 0.5rem;
            font-style: italic;
            letter-spacing: 0.1em;
        }

        .flip-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.05rem;
            font-style: italic;
            color: #fce7f3;
            line-height: 1.6;
            font-weight: 300;
        }

        /* ===== FINAL SECTION ===== */
        #final {
            background: linear-gradient(160deg, #be185d 0%, #9d174d 40%, #831843 70%, #6d1a36 100%);
            padding: 8rem 2rem;
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        #final::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 200px;
            background: linear-gradient(to bottom, rgba(252, 231, 243, 0.1), transparent);
            pointer-events: none;
        }

        .final-title {
            font-family: 'Great Vibes', cursive;
            font-size: clamp(2.5rem, 7vw, 5.5rem);
            color: #fce7f3;
            text-shadow:
                0 0 20px rgba(249, 168, 212, 0.6),
                0 0 40px rgba(249, 168, 212, 0.3);
            margin-bottom: 2rem;
        }

        .final-message {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1rem, 2vw, 1.3rem);
            color: #fce7f3;
            line-height: 1.9;
            max-width: 700px;
            margin: 0 auto 3rem;
            font-weight: 300;
            font-style: italic;
            opacity: 0.95;
        }

        .btn-wish {
            display: inline-block;
            padding: 1.2rem 3.5rem;
            background: linear-gradient(135deg, #fce7f3, #f9a8d4, #fce7f3);
            color: #9d174d;
            font-family: 'Lato', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow:
                0 0 30px rgba(252, 231, 243, 0.4),
                0 10px 30px rgba(0,0,0,0.2);
            animation: pulse-glow 2.5s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }

        .btn-wish::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shimmer 2.5s infinite;
        }

        .btn-wish:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow:
                0 0 50px rgba(252, 231, 243, 0.6),
                0 20px 50px rgba(0,0,0,0.3);
        }

        /* ===== WISH POPUP ===== */
        .wish-popup {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(74, 25, 66, 0.95);
            backdrop-filter: blur(15px);
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .wish-popup.active {
            display: flex;
            animation: fadeIn 0.5s ease;
        }

        .wish-card {
            background: linear-gradient(160deg, #fdf2f8, #fce7f3);
            border-radius: 30px;
            padding: 3rem 2.5rem;
            max-width: 550px;
            width: 100%;
            text-align: center;
            border: 3px solid rgba(249, 168, 212, 0.5);
            box-shadow:
                0 0 60px rgba(249, 168, 212, 0.4),
                0 30px 80px rgba(0,0,0,0.3);
            position: relative;
            animation: fadeUp 0.5s ease;
        }

        .wish-emoji {
            font-size: 4rem;
            margin-bottom: 1rem;
            animation: heartbeat 1.5s ease-in-out infinite;
            display: block;
        }

        .wish-title {
            font-family: 'Great Vibes', cursive;
            font-size: 3rem;
            color: #be185d;
            margin-bottom: 1rem;
            text-shadow: 0 0 20px rgba(236, 72, 153, 0.3);
        }

        .wish-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-style: italic;
            color: #6b21a8;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .wish-close {
            background: linear-gradient(135deg, #f472b6, #ec4899);
            color: white;
            border: none;
            padding: 0.8rem 2.5rem;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .wish-close:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(236, 72, 153, 0.4);
        }

        /* ===== CONFETTI ===== */
        .confetti-piece {
            position: fixed;
            width: 10px;
            height: 10px;
            border-radius: 2px;
            pointer-events: none;
            z-index: 1500;
            animation: confettiFall linear forwards;
        }

        /* ===== MUSIC BUTTON ===== */
        .music-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f472b6, #ec4899);
            border: none;
            color: white;
            font-size: 1.4rem;
            cursor: pointer;
            z-index: 999;
            box-shadow: 0 4px 20px rgba(236, 72, 153, 0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: musicPulse 2s ease-in-out infinite;
        }

        .music-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 30px rgba(236, 72, 153, 0.6);
        }

        .music-label {
            position: absolute;
            right: 65px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(74, 25, 66, 0.85);
            color: #fce7f3;
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .music-btn:hover .music-label {
            opacity: 1;
        }

        /* ===== SCROLL-REVEAL ===== */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }
        .reveal-delay-5 { transition-delay: 0.5s; }
        .reveal-delay-6 { transition-delay: 0.6s; }

        /* ===== FLOATING HEARTS ===== */
        .floating-heart {
            position: absolute;
            animation: floatSparkle ease-in-out infinite;
            pointer-events: none;
            opacity: 0.5;
            font-size: 1.4rem;
        }

        /* ===== SECTION HEADER ===== */
        .section-label {
            font-family: 'Lato', sans-serif;
            font-size: 0.8rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: #ec4899;
            margin-bottom: 0.75rem;
            display: block;
        }

        .section-title {
            font-family: 'Great Vibes', cursive;
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            color: #be185d;
            margin-bottom: 0;
            line-height: 1.1;
        }

        /* ===== ABOUT TEXT ===== */
        .about-text p {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            line-height: 1.9;
            color: #6b21a8;
            margin-bottom: 1.5rem;
            font-weight: 300;
        }

        .about-text p:first-child {
            font-size: 1.4rem;
            font-style: italic;
            color: #be185d;
        }

        .about-quote {
            background: linear-gradient(135deg, #fce7f3, #fdf2f8);
            border-left: 4px solid #f472b6;
            border-radius: 0 15px 15px 0;
            padding: 1.5rem 2rem;
            margin: 1.5rem 0;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-style: italic;
            color: #9d174d;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .cards-grid { grid-template-columns: repeat(2, 1fr); }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
            .gallery-item img { height: 180px; }
            #about, #gallery, #why-amazing, #final { padding: 5rem 1.5rem; }
        }

        @media (max-width: 480px) {
            .cards-grid { grid-template-columns: 1fr 1fr; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
        }

        /* ===== GALLERY PLACEHOLDER COLORS ===== */
        .gallery-placeholder {
            width: 100%;
            height: 260px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            position: relative;
            overflow: hidden;
        }

        .gallery-placeholder-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.8);
            margin-top: 0.5rem;
            font-style: italic;
        }
    </style>
</head>
<body>

<!-- ===== MUSIC BUTTON ===== -->
<button class="music-btn" id="musicBtn" onclick="toggleMusic()" title="Toggle Music">
    <span class="music-label">♫ Play music</span>
    🎵
</button>
<audio id="bgMusic" loop>
    <!-- Add your music source here: <source src="/path/to/romantic-music.mp3" type="audio/mpeg"> -->
</audio>

<!-- ===== HERO SECTION ===== -->
<section id="hero">
    <div class="hero-bg"></div>

    <!-- Hero background - replace src with your photo -->
    <div class="hero-photo-frame">
        <!-- Placeholder gradient background -->
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#fce7f3 0%,#fbcfe8 25%,#f9a8d4 50%,#fce7f3 75%,#fdf2f8 100%);"></div>
    </div>

    <div class="hero-overlay"></div>

    <!-- Floating petals -->
    <div class="petal" style="top:10%;left:5%;animation-delay:0s;animation-duration:5s;">🌸</div>
    <div class="petal" style="top:20%;right:8%;animation-delay:1s;animation-duration:4s;">✨</div>
    <div class="petal" style="top:70%;left:8%;animation-delay:2s;animation-duration:6s;">💕</div>
    <div class="petal" style="top:80%;right:5%;animation-delay:0.5s;animation-duration:4.5s;">🌷</div>
    <div class="petal" style="top:40%;left:3%;animation-delay:1.5s;animation-duration:5.5s;">⭐</div>
    <div class="petal" style="top:55%;right:4%;animation-delay:2.5s;animation-duration:4s;">💖</div>
    <div class="petal" style="top:15%;left:35%;animation-delay:3s;animation-duration:5s;">🌺</div>
    <div class="petal" style="top:85%;left:45%;animation-delay:1.2s;animation-duration:4.8s;">✨</div>

    <div class="hero-content">
        <div class="fade-up">
            <p style="font-family:'Lato',sans-serif;font-size:0.85rem;letter-spacing:0.4em;text-transform:uppercase;color:#db2777;margin-bottom:1rem;opacity:0.9;">✦ &nbsp; A Celebration of You &nbsp; ✦</p>
        </div>
        <h1 class="hero-title fade-up delay-1">Happy Birthday,<br>My Love 💖</h1>
        <p class="hero-subtitle fade-up delay-2">&ldquo;The world became more beautiful<br>the day you were born.&rdquo;</p>
        <a href="#about" class="btn-celebrate fade-up delay-3">✨ Celebrate Her ✨</a>
    </div>

    <div class="scroll-indicator">
        <div class="scroll-dot"></div>
    </div>
</section>

<!-- ===== ABOUT SECTION ===== -->
<section id="about">
    <!-- Floating sparkles -->
    <div class="sparkle" style="top:10%;left:2%;animation-delay:0s;">✨</div>
    <div class="sparkle" style="top:30%;right:3%;animation-delay:1s;">💫</div>
    <div class="sparkle" style="top:60%;left:5%;animation-delay:2s;">⭐</div>
    <div class="sparkle" style="top:80%;right:6%;animation-delay:0.5s;">✨</div>
    <div class="sparkle" style="top:45%;left:8%;animation-delay:1.5s;">🌸</div>
    <div class="sparkle" style="top:70%;right:2%;animation-delay:2.5s;">💕</div>

    <div style="max-width:1100px;margin:0 auto;">
        <div class="text-center mb-16 reveal">
            <span class="section-label">✦ About Her ✦</span>
            <h2 class="section-title">A Soul Like No Other</h2>
            <div class="section-divider"></div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;" class="about-grid">
            <!-- Photo -->
            <div class="reveal reveal-delay-1">
                <div class="photo-frame" style="position:relative;">
                    <div class="photo-frame-inner"></div>
                    <!-- Replace with real photo: <img src="/photos/her-photo.jpg" alt="Her beautiful smile"> -->
                    <div style="width:100%;height:500px;background:linear-gradient(160deg,#fce7f3,#f9a8d4,#fbcfe8,#fce7f3);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem;">
                        <div style="font-size:5rem;">💝</div>
                        <p style="font-family:'Cormorant Garamond',serif;font-style:italic;color:#be185d;font-size:1rem;text-align:center;padding:0 2rem;">Replace with her beautiful photo</p>
                    </div>
                    <!-- Corner sparkles -->
                    <div style="position:absolute;top:-10px;left:-10px;font-size:1.5rem;animation:sparkleFloat 3s ease-in-out infinite;">✨</div>
                    <div style="position:absolute;top:-10px;right:-10px;font-size:1.5rem;animation:sparkleFloat 3s ease-in-out 1s infinite;">💫</div>
                    <div style="position:absolute;bottom:-10px;left:-10px;font-size:1.5rem;animation:sparkleFloat 3s ease-in-out 0.5s infinite;">⭐</div>
                    <div style="position:absolute;bottom:-10px;right:-10px;font-size:1.5rem;animation:sparkleFloat 3s ease-in-out 1.5s infinite;">✨</div>
                </div>
            </div>

            <!-- Text -->
            <div class="about-text reveal reveal-delay-2">
                <p>There are people who walk into your life and quietly rearrange everything — the way you see mornings, the way you measure joy. You are that person for me.</p>

                <div class="about-quote">
                    &ldquo;She carries entire universes inside her — kindness that disarms, laughter that heals, and a love so pure it feels like coming home.&rdquo;
                </div>

                <p>Your intelligence lights up every room before you even speak. You see the world with such clarity and compassion — the kind that takes a lifetime to cultivate, yet you wear it so naturally.</p>

                <p>You are strength wrapped in softness. You are brilliance wrapped in warmth. Every dream you hold deserves to bloom, and I will be there, cheering loudest for every single one.</p>

                <div style="display:flex;gap:2rem;margin-top:2rem;flex-wrap:wrap;">
                    <div style="text-align:center;">
                        <div style="font-size:1.8rem;">💖</div>
                        <div style="font-family:'Cormorant Garamond',serif;font-size:0.9rem;color:#be185d;font-style:italic;">Kindness</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:1.8rem;">🌟</div>
                        <div style="font-family:'Cormorant Garamond',serif;font-size:0.9rem;color:#be185d;font-style:italic;">Brilliance</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:1.8rem;">🦋</div>
                        <div style="font-family:'Cormorant Garamond',serif;font-size:0.9rem;color:#be185d;font-style:italic;">Grace</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:1.8rem;">🌸</div>
                        <div style="font-family:'Cormorant Garamond',serif;font-size:0.9rem;color:#be185d;font-style:italic;">Beauty</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:1.8rem;">💪</div>
                        <div style="font-family:'Cormorant Garamond',serif;font-size:0.9rem;color:#be185d;font-style:italic;">Strength</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 900px) {
            .about-grid { grid-template-columns: 1fr !important; gap: 3rem !important; }
        }
    </style>
</section>

<!-- ===== GALLERY SECTION ===== -->
<section id="gallery">
    <div style="max-width:1100px;margin:0 auto;">
        <div class="text-center mb-16 reveal">
            <span class="section-label">✦ Memories ✦</span>
            <h2 class="section-title">Moments That Glow</h2>
            <div class="section-divider"></div>
            <p style="font-family:'Cormorant Garamond',serif;font-style:italic;color:#9d174d;font-size:1.15rem;margin-top:0.5rem;">Click to relive every beautiful moment together</p>
        </div>

        <div class="gallery-grid">
            <!-- Gallery Item 1 -->
            <div class="gallery-item reveal reveal-delay-1" onclick="openLightbox(0)">
                <div class="gallery-placeholder" style="background:linear-gradient(135deg,#fce7f3,#f9a8d4,#fbcfe8);">
                    <span>📸</span>
                    <span class="gallery-placeholder-text">Your First Photo</span>
                </div>
                <div class="gallery-overlay"><span class="gallery-icon">🔍</span></div>
            </div>
            <!-- Gallery Item 2 -->
            <div class="gallery-item reveal reveal-delay-2" onclick="openLightbox(1)">
                <div class="gallery-placeholder" style="background:linear-gradient(135deg,#fbcfe8,#fce7f3,#fdf2f8);">
                    <span>🌸</span>
                    <span class="gallery-placeholder-text">Spring Together</span>
                </div>
                <div class="gallery-overlay"><span class="gallery-icon">🔍</span></div>
            </div>
            <!-- Gallery Item 3 -->
            <div class="gallery-item reveal reveal-delay-3" onclick="openLightbox(2)">
                <div class="gallery-placeholder" style="background:linear-gradient(135deg,#fdf2f8,#fce7f3,#f9a8d4);">
                    <span>💑</span>
                    <span class="gallery-placeholder-text">Our Favorite Day</span>
                </div>
                <div class="gallery-overlay"><span class="gallery-icon">🔍</span></div>
            </div>
            <!-- Gallery Item 4 -->
            <div class="gallery-item reveal reveal-delay-4" onclick="openLightbox(3)">
                <div class="gallery-placeholder" style="background:linear-gradient(135deg,#f9a8d4,#fdf2f8,#fbcfe8);">
                    <span>🌙</span>
                    <span class="gallery-placeholder-text">Starlit Evenings</span>
                </div>
                <div class="gallery-overlay"><span class="gallery-icon">🔍</span></div>
            </div>
            <!-- Gallery Item 5 -->
            <div class="gallery-item reveal reveal-delay-5" onclick="openLightbox(4)">
                <div class="gallery-placeholder" style="background:linear-gradient(135deg,#fbcfe8,#f9a8d4,#fce7f3);">
                    <span>🌅</span>
                    <span class="gallery-placeholder-text">Golden Sunrise</span>
                </div>
                <div class="gallery-overlay"><span class="gallery-icon">🔍</span></div>
            </div>
            <!-- Gallery Item 6 -->
            <div class="gallery-item reveal reveal-delay-6" onclick="openLightbox(5)">
                <div class="gallery-placeholder" style="background:linear-gradient(135deg,#fce7f3,#fbcfe8,#fdf2f8);">
                    <span>💝</span>
                    <span class="gallery-placeholder-text">Always & Forever</span>
                </div>
                <div class="gallery-overlay"><span class="gallery-icon">🔍</span></div>
            </div>
        </div>

        <p class="text-center reveal" style="margin-top:2.5rem;font-family:'Cormorant Garamond',serif;font-style:italic;color:#9d174d;font-size:0.95rem;">
            💡 Replace gallery placeholders with <code style="background:#fce7f3;padding:0.2rem 0.5rem;border-radius:4px;font-style:normal;">img</code> tags pointing to your photos
        </p>
    </div>
</section>

<!-- ===== LIGHTBOX ===== -->
<div class="lightbox" id="lightbox">
    <div class="lightbox-content">
        <button class="lightbox-close" onclick="closeLightbox()">✕</button>
        <button class="lightbox-nav lightbox-prev" onclick="changeLightbox(-1)">❮</button>
        <div id="lightboxImgWrapper" style="text-align:center;">
            <!-- Image or placeholder loaded here -->
        </div>
        <button class="lightbox-nav lightbox-next" onclick="changeLightbox(1)">❯</button>
        <p id="lightboxCaption" style="text-align:center;font-family:'Cormorant Garamond',serif;font-style:italic;color:#f9a8d4;margin-top:1rem;font-size:1.1rem;"></p>
    </div>
</div>

<!-- ===== WHY AMAZING SECTION ===== -->
<section id="why-amazing">
    <div style="max-width:1100px;margin:0 auto;">
        <div class="text-center mb-16 reveal">
            <span class="section-label">✦ Why She's Amazing ✦</span>
            <h2 class="section-title">Every Reason to Love Her</h2>
            <div class="section-divider"></div>
            <p style="font-family:'Cormorant Garamond',serif;font-style:italic;color:#9d174d;font-size:1.1rem;margin-top:0.5rem;">Hover over each card to discover the magic ✨</p>
        </div>

        <div class="cards-grid">
            <!-- Card 1: Heart -->
            <div class="flip-card reveal reveal-delay-1">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">💖</span>
                        <h3 class="flip-title">Her Heart</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;Her heart holds more love than the universe has stars — and she gives it all, freely, beautifully.&rdquo;</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Smile -->
            <div class="flip-card reveal reveal-delay-2">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">😊</span>
                        <h3 class="flip-title">Her Smile</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;Her smile is the kind that makes strangers feel welcome and lovers feel home — impossible to forget.&rdquo;</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Strength -->
            <div class="flip-card reveal reveal-delay-3">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">💪</span>
                        <h3 class="flip-title">Her Strength</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;She faces storms with the elegance of someone who knows — deep down — she was made to shine through them.&rdquo;</p>
                    </div>
                </div>
            </div>

            <!-- Card 4: Dreams -->
            <div class="flip-card reveal reveal-delay-4">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">🌟</span>
                        <h3 class="flip-title">Her Dreams</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;Her dreams are not small. They are constellations — and she has the brilliance to turn every single one into light.&rdquo;</p>
                    </div>
                </div>
            </div>

            <!-- Card 5: Love -->
            <div class="flip-card reveal reveal-delay-5">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">💕</span>
                        <h3 class="flip-title">Her Love</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;To be loved by her is to feel truly seen — cherished in every small, ordinary, extraordinary moment.&rdquo;</p>
                    </div>
                </div>
            </div>

            <!-- Card 6: Kindness -->
            <div class="flip-card reveal reveal-delay-6">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">🌸</span>
                        <h3 class="flip-title">Her Kindness</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;She is the rare kind of gentle that makes the world pause and realize it has been looking for her all along.&rdquo;</p>
                    </div>
                </div>
            </div>

            <!-- Card 7: Intelligence -->
            <div class="flip-card reveal reveal-delay-1">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">🧠</span>
                        <h3 class="flip-title">Her Mind</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;Her mind is a labyrinth of wonder — full of ideas that sparkle, questions that challenge, and wisdom that inspires.&rdquo;</p>
                    </div>
                </div>
            </div>

            <!-- Card 8: Beauty -->
            <div class="flip-card reveal reveal-delay-2">
                <div class="flip-card-inner">
                    <div class="flip-front">
                        <span class="flip-icon">🌺</span>
                        <h3 class="flip-title">Her Beauty</h3>
                        <p class="flip-hint">hover to discover</p>
                    </div>
                    <div class="flip-back">
                        <p class="flip-text">&ldquo;She is beautiful the way sunsets are — the kind that makes you stop everything and simply breathe it in.&rdquo;</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FINAL SECTION ===== -->
<section id="final">
    <!-- Floating hearts background -->
    <div class="floating-heart" style="top:5%;left:5%;font-size:2rem;animation-duration:6s;animation-delay:0s;">💖</div>
    <div class="floating-heart" style="top:15%;right:8%;font-size:1.5rem;animation-duration:5s;animation-delay:1s;">💕</div>
    <div class="floating-heart" style="top:70%;left:3%;font-size:2.5rem;animation-duration:7s;animation-delay:2s;">💗</div>
    <div class="floating-heart" style="top:85%;right:5%;font-size:1.8rem;animation-duration:4.5s;animation-delay:0.5s;">💝</div>
    <div class="floating-heart" style="top:40%;right:2%;font-size:1.2rem;animation-duration:5.5s;animation-delay:3s;">✨</div>
    <div class="floating-heart" style="top:55%;left:2%;font-size:1.3rem;animation-duration:6.5s;animation-delay:1.5s;">🌸</div>

    <div style="max-width:800px;margin:0 auto;position:relative;z-index:10;">
        <div class="reveal">
            <span class="section-label" style="color:#f9a8d4;">✦ With All My Heart ✦</span>
            <h2 class="final-title">Close Your Eyes & Wish</h2>
            <div class="section-divider" style="background:linear-gradient(90deg,transparent,rgba(249,168,212,0.7),transparent);"></div>
        </div>

        <p class="final-message reveal reveal-delay-1">
            Today is not just a birthday — it is the anniversary of the universe making its greatest decision.<br><br>
            You have given me the gift of knowing what it feels like to be truly, deeply loved. You have shown me that kindness is not weakness, that softness is strength, that dreaming is the bravest thing a person can do.<br><br>
            I hope this year brings you everything your beautiful heart deserves — adventures that take your breath away, laughter that heals, and quiet moments of joy that settle into your soul like sunlight.<br><br>
            <em>You are my favorite story. You are my greatest adventure. You are the love I would choose, again and again, in every lifetime.</em>
        </p>

        <div class="text-center reveal reveal-delay-2">
            <button class="btn-wish" onclick="makeAWish()">
                🕯️ &nbsp; Make a Wish &nbsp; 🕯️
            </button>
        </div>

        <div class="text-center reveal reveal-delay-3" style="margin-top:4rem;">
            <p style="font-family:'Cormorant Garamond',serif;font-style:italic;color:rgba(252,231,243,0.7);font-size:1.1rem;">Made with endless love, just for you 💖</p>
        </div>
    </div>
</section>

<!-- ===== WISH POPUP ===== -->
<div class="wish-popup" id="wishPopup">
    <div class="wish-card">
        <span class="wish-emoji" id="wishEmoji">🎂</span>
        <h2 class="wish-title">Happy Birthday!</h2>
        <p class="wish-text">
            Close your eyes...<br>
            Take a deep breath...<br>
            Feel the love all around you...<br><br>
            <strong style="color:#be185d;">Now make your most beautiful wish.</strong><br><br>
            The universe is listening. And so am I, always. 💖
        </p>
        <div style="margin-bottom:1.5rem;font-size:2rem;animation:heartbeat 1.5s ease-in-out infinite;">🎉 🎂 🕯️ ✨ 💖</div>
        <button class="wish-close" onclick="closeWish()">Send My Love 💌</button>
    </div>
</div>

<!-- ===== JAVASCRIPT ===== -->
<script>
    // ===== SCROLL REVEAL =====
    const revealEls = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });
    revealEls.forEach(el => revealObserver.observe(el));

    // ===== LIGHTBOX =====
    const galleryData = [
        { emoji: '📸', caption: 'Our first beautiful memory together 💕' },
        { emoji: '🌸', caption: 'Spring days with you feel like forever 🌷' },
        { emoji: '💑', caption: 'Our favorite day, etched in my heart forever 💖' },
        { emoji: '🌙', caption: 'Starlit evenings and quiet conversations 🌟' },
        { emoji: '🌅', caption: 'Golden sunrises feel brighter with you 🌤️' },
        { emoji: '💝', caption: 'Always and forever — that is my promise to you 💍' }
    ];

    let currentIndex = 0;

    function openLightbox(index) {
        currentIndex = index;
        updateLightbox();
        document.getElementById('lightbox').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('active');
        document.body.style.overflow = '';
    }

    function changeLightbox(dir) {
        currentIndex = (currentIndex + dir + galleryData.length) % galleryData.length;
        updateLightbox();
    }

    function updateLightbox() {
        const data = galleryData[currentIndex];
        const wrapper = document.getElementById('lightboxImgWrapper');
        // If using real images, replace the div below with an img tag
        wrapper.innerHTML = `
            <div style="width:100%;max-height:60vh;min-height:300px;background:linear-gradient(135deg,#fce7f3,#f9a8d4,#fbcfe8);border-radius:20px;border:3px solid rgba(249,168,212,0.5);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem;">
                <div style="font-size:5rem;">${data.emoji}</div>
                <p style="font-family:'Cormorant Garamond',serif;font-style:italic;color:#be185d;font-size:0.95rem;">Replace with your photo</p>
            </div>`;
        document.getElementById('lightboxCaption').textContent = data.caption;
    }

    // Close lightbox on overlay click
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if (e.target === this) closeLightbox();
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (document.getElementById('lightbox').classList.contains('active')) {
            if (e.key === 'ArrowLeft') changeLightbox(-1);
            if (e.key === 'ArrowRight') changeLightbox(1);
            if (e.key === 'Escape') closeLightbox();
        }
        if (document.getElementById('wishPopup').classList.contains('active')) {
            if (e.key === 'Escape') closeWish();
        }
    });

    // ===== CONFETTI =====
    const confettiColors = [
        '#f9a8d4', '#fbcfe8', '#fce7f3', '#f472b6', '#ec4899',
        '#fde68a', '#fbbf24', '#d8b4fe', '#c4b5fd', '#ffffff'
    ];
    const confettiShapes = ['circle', 'rect', 'heart'];

    function launchConfetti(count = 120) {
        for (let i = 0; i < count; i++) {
            setTimeout(() => createConfettiPiece(), i * 25);
        }
    }

    function createConfettiPiece() {
        const piece = document.createElement('div');
        piece.classList.add('confetti-piece');
        const size = Math.random() * 12 + 6;
        const color = confettiColors[Math.floor(Math.random() * confettiColors.length)];
        const left = Math.random() * 100;
        const duration = Math.random() * 3 + 2.5;
        const isHeart = Math.random() > 0.7;

        if (isHeart) {
            piece.textContent = ['💖', '💕', '✨', '🌸', '⭐'][Math.floor(Math.random() * 5)];
            piece.style.background = 'none';
            piece.style.width = 'auto';
            piece.style.height = 'auto';
            piece.style.fontSize = size + 'px';
            piece.style.borderRadius = '0';
        } else {
            piece.style.width = size + 'px';
            piece.style.height = size + 'px';
            piece.style.background = color;
            piece.style.borderRadius = Math.random() > 0.5 ? '50%' : '2px';
        }

        piece.style.left = left + 'vw';
        piece.style.top = '-50px';
        piece.style.animationDuration = duration + 's';
        piece.style.animationDelay = '0s';

        document.body.appendChild(piece);
        setTimeout(() => piece.remove(), (duration + 0.5) * 1000);
    }

    // ===== WISH POPUP =====
    function makeAWish() {
        document.getElementById('wishPopup').classList.add('active');
        document.body.style.overflow = 'hidden';
        launchConfetti(150);

        // Animate emoji sequence
        const emojis = ['🎂', '🕯️', '✨', '💖', '🎉', '🌟', '💕', '🎂'];
        let ei = 0;
        const emojiEl = document.getElementById('wishEmoji');
        const emojiInterval = setInterval(() => {
            ei++;
            if (ei < emojis.length) {
                emojiEl.textContent = emojis[ei];
            } else {
                clearInterval(emojiInterval);
                emojiEl.textContent = '🎂';
            }
        }, 400);
    }

    function closeWish() {
        document.getElementById('wishPopup').classList.remove('active');
        document.body.style.overflow = '';
        // Launch a final burst of confetti
        launchConfetti(60);
    }

    // Close wish on overlay click
    document.getElementById('wishPopup').addEventListener('click', function(e) {
        if (e.target === this) closeWish();
    });

    // ===== MUSIC TOGGLE =====
    let musicPlaying = false;
    const audio = document.getElementById('bgMusic');

    function toggleMusic() {
        const btn = document.getElementById('musicBtn');
        if (musicPlaying) {
            audio.pause();
            btn.textContent = '🎵';
            btn.querySelector('.music-label') && (btn.querySelector('.music-label').textContent = '♫ Play music');
            musicPlaying = false;
        } else {
            // Only plays if a valid audio source is set
            const playPromise = audio.play();
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    musicPlaying = true;
                    btn.textContent = '🎶';
                }).catch(() => {
                    // No audio source set — show helpful message
                    showMusicHint();
                });
            }
        }
    }

    function showMusicHint() {
        const hint = document.createElement('div');
        hint.style.cssText = 'position:fixed;bottom:5rem;right:2rem;background:rgba(74,25,66,0.9);color:#fce7f3;padding:1rem 1.5rem;border-radius:15px;font-family:Cormorant Garamond,serif;font-size:0.95rem;font-style:italic;max-width:260px;z-index:999;border:1px solid rgba(249,168,212,0.3);backdrop-filter:blur(10px);line-height:1.5;animation:fadeIn 0.3s ease;';
        hint.innerHTML = '🎵 Add a romantic MP3 to the <code style="background:rgba(249,168,212,0.2);padding:0.1rem 0.3rem;border-radius:3px;">&lt;audio&gt;</code> element in the HTML to enable music.';
        document.body.appendChild(hint);
        setTimeout(() => hint.remove(), 5000);
    }

    // ===== PARALLAX HERO =====
    window.addEventListener('scroll', function() {
        const scrollY = window.scrollY;
        const heroBg = document.querySelector('.hero-photo-frame > div');
        if (heroBg && scrollY < window.innerHeight) {
            heroBg.style.transform = `translateY(${scrollY * 0.3}px)`;
        }
    });

    // ===== MOBILE FLIP CARDS (touch support) =====
    document.querySelectorAll('.flip-card').forEach(card => {
        card.addEventListener('touchstart', function(e) {
            e.preventDefault();
            this.classList.toggle('flipped');
        }, { passive: false });
    });

    // ===== SUBTLE SPARKLE CURSOR on final section =====
    document.getElementById('final').addEventListener('mousemove', function(e) {
        if (Math.random() > 0.92) {
            const sparkle = document.createElement('div');
            sparkle.textContent = ['✨', '💖', '🌸', '⭐', '💕'][Math.floor(Math.random() * 5)];
            sparkle.style.cssText = `position:fixed;left:${e.clientX - 10}px;top:${e.clientY - 10}px;font-size:1rem;pointer-events:none;z-index:100;animation:sparkleFloat 1.5s ease forwards;`;
            document.body.appendChild(sparkle);
            setTimeout(() => sparkle.remove(), 1500);
        }
    });
</script>

</body>
</html>
