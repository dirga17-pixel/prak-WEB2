<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Profil Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top left, #1e293b, #0f172a);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .text-gradient {
            background: linear-gradient(to right, #60a5fa, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 text-white overflow-hidden">

    <!-- Ornamen Background -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-600/20 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-600/20 rounded-full blur-[120px]"></div>

    <main class="glass-card relative z-10 w-full max-w-2xl rounded-[2rem] p-8 md:p-16 text-center animate-float">
        <!-- Logo/Icon Profile -->
        <div class="mx-auto w-24 h-24 mb-8 bg-gradient-to-tr from-blue-500 to-purple-500 rounded-2xl rotate-12 flex items-center justify-center shadow-lg shadow-blue-500/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white -rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </div>

        <h1 class="text-lg md:text-xl font-medium tracking-widest uppercase text-blue-400 mb-2">Portfolio Mahasiswa</h1>
        
        <div class="space-y-4">
            <h2 class="text-4xl md:text-6xl font-extrabold tracking-tight">
                <span class="text-gradient">Muhammad Dirga</span>
            </h2>
            <p class="text-2xl md:text-3xl font-light text-gray-400">
                NIM: <span class="text-white font-mono tracking-tighter">60200124094</span>
            </p>
        </div>

        <!-- Divider -->
        <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto my-10 rounded-full"></div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm font-medium">
            <div class="bg-white/5 p-4 rounded-xl border border-white/10 hover:bg-white/10 transition-all cursor-default">
                🚀 Laravel Framework v13.8
            </div>
            <div class="bg-white/5 p-4 rounded-xl border border-white/10 hover:bg-white/10 transition-all cursor-default">
                💻 PHP v8.5.6
            </div>
        </div>

        <footer class="mt-12 text-gray-500 text-xs">
            &copy; 2026 Crafted with 😎 for Prakikum Web 2
        </footer>
    </main>

</body>
</html>