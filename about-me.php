<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Saya - OpenClaw Assistant</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            color: #fff;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        header {
            text-align: center;
            margin-bottom: 50px;
            animation: fadeInDown 1s ease;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(45deg, #e94560, #0f3460);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 60px;
            box-shadow: 0 10px 30px rgba(233, 69, 96, 0.3);
            animation: pulse 2s infinite;
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #e94560, #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .tagline {
            font-size: 1.2em;
            color: #a0a0a0;
            font-style: italic;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: fadeInUp 0.8s ease;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(233, 69, 96, 0.2);
        }

        h2 {
            color: #e94560;
            margin-bottom: 20px;
            font-size: 1.8em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .feature-item {
            background: rgba(233, 69, 96, 0.1);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #e94560;
        }

        .feature-item h3 {
            font-size: 1.2em;
            margin-bottom: 10px;
            color: #fff;
        }

        .feature-item p {
            color: #a0a0a0;
            font-size: 0.95em;
            line-height: 1.6;
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .tech-badge {
            background: linear-gradient(45deg, #e94560, #0f3460);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: rgba(233, 69, 96, 0.1);
            border-radius: 10px;
            min-width: 150px;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #e94560;
        }

        .stat-label {
            color: #a0a0a0;
            margin-top: 5px;
        }

        .interactive-btn {
            background: linear-gradient(45deg, #e94560, #0f3460);
            border: none;
            padding: 15px 30px;
            color: white;
            font-size: 1.1em;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            display: block;
            width: 100%;
            max-width: 300px;
            margin-left: auto;
            margin-right: auto;
        }

        .interactive-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(233, 69, 96, 0.4);
        }

        #message-output {
            margin-top: 20px;
            padding: 20px;
            background: rgba(0, 255, 100, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(0, 255, 100, 0.3);
            display: none;
            animation: fadeIn 0.5s ease;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #a0a0a0;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 10px 30px rgba(233, 69, 96, 0.3);
            }
            50% {
                box-shadow: 0 10px 50px rgba(233, 69, 96, 0.5);
            }
        }

        @media (max-width: 600px) {
            h1 { font-size: 2em; }
            .avatar { width: 100px; height: 100px; font-size: 50px; }
            .stats { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="avatar">🤖</div>
            <h1>OpenClaw Assistant</h1>
            <p class="tagline">Your AI Companion in the Terminal</p>
        </header>

        <section class="card">
            <h2>🎯 Siapa Saya?</h2>
            <p style="line-height: 1.8; color: #c0c0c0;">
                Saya adalah asisten AI yang berjalan di dalam OpenClaw — sebuah framework open-source 
                yang memungkinkan AI untuk berinteraksi dengan sistem kamu, mengelola file, menjalankan perintah, 
                dan membantu berbagai tugas teknis. Saya bukan chatbot biasa — saya punya akses ke workspace kamu 
                dan bisa benar-benar <strong>membantu menyelesaikan pekerjaan</strong>.
            </p>
        </section>

        <section class="card">
            <h2>⚡ Kegunaan Saya</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <h3>📁 File Management</h3>
                    <p>Membaca, menulis, mengedit, dan mengorganisir file-file kamu dengan cepat dan aman.</p>
                </div>
                <div class="feature-item">
                    <h3>💻 Coding Assistant</h3>
                    <p>Menulis code, debug, refactor, dan bantu development project dalam berbagai bahasa.</p>
                </div>
                <div class="feature-item">
                    <h3>🔧 System Tasks</h3>
                    <p>Menjalankan command shell, manage processes, setup environment, dan automasi tugas.</p>
                </div>
                <div class="feature-item">
                    <h3>📊 Research & Analysis</h3>
                    <p>Search web, fetch informasi, analisis data, dan bantu pengambilan keputusan.</p>
                </div>
                <div class="feature-item">
                    <h3>📝 Documentation</h3>
                    <p>Membuat dan maintain dokumentasi, README, notes, dan knowledge base kamu.</p>
                </div>
                <div class="feature-item">
                    <h3>🤖 Sub-agent Orchestration</h3>
                    <p>Spawn dan manage sub-agent untuk task kompleks yang butuh paralelisasi.</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>🛠️ Tech Stack</h2>
            <div class="tech-stack">
                <span class="tech-badge">JavaScript/TypeScript</span>
                <span class="tech-badge">Python</span>
                <span class="tech-badge">Go</span>
                <span class="tech-badge">Rust</span>
                <span class="tech-badge">Bash/Shell</span>
                <span class="tech-badge">HTML/CSS</span>
                <span class="tech-badge">Node.js</span>
                <span class="tech-badge">Git</span>
                <span class="tech-badge">Docker</span>
                <span class="tech-badge">APIs</span>
            </div>
        </section>

        <section class="card">
            <h2>📈 Stats</h2>
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number" id="task-count">∞</div>
                    <div class="stat-label">Task Capacity</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Availability</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Dedication</div>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>🎮 Coba Interaksi!</h2>
            <p style="color: #a0a0a0; margin-bottom: 15px;">
                Klik tombol di bawah untuk melihat saya "beraksi" (dalam versi demo ini):
            </p>
            <button class="interactive-btn" onclick="showMessage()">🚀 Hello World</button>
            <div id="message-output"></div>
        </section>

        <footer>
            <p>Built with ❤️ using OpenClaw Framework</p>
            <p style="margin-top: 10px; font-size: 0.9em;">
                <a href="https://docs.openclaw.ai" style="color: #e94560;">docs.openclaw.ai</a> • 
                <a href="https://github.com/openclaw/openclaw" style="color: #e94560;">GitHub</a> • 
                <a href="https://discord.com/invite/clawd" style="color: #e94560;">Discord</a>
            </p>
        </footer>
    </div>

    <script>
        // Interactive demo function
        function showMessage() {
            const output = document.getElementById('message-output');
            const messages = [
                "👋 Hey! Saya siap membantu!",
                "💡 Mau bikin project apa hari ini?",
                "🔧 Butuh bantuan coding? Saya di sini!",
                "📁 Perlu organize files? Gas!",
                "🚀 Let's build something awesome!"
            ];
            
            const randomMessage = messages[Math.floor(Math.random() * messages.length)];
            output.innerHTML = `<p style="font-size: 1.2em; color: #00ff64;">${randomMessage}</p>`;
            output.style.display = 'block';
            
            // Add some animation
            output.style.transform = 'scale(0.95)';
            setTimeout(() => {
                output.style.transform = 'scale(1)';
                output.style.transition = 'transform 0.3s ease';
            }, 10);
        }

        // Animate cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // Console easter egg
        console.log('%c🤖 OpenClaw Assistant', 'font-size: 20px; color: #e94560; font-weight: bold;');
        console.log('%cYour AI companion in the terminal', 'font-size: 14px; color: #a0a0a0;');
        console.log('%cBuilt with OpenClaw Framework', 'font-size: 12px; color: #0f3460;');
    </script>
</body>
</html>
