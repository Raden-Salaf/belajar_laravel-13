{{-- Ultra Premium Login Blade (excerpt template starter) --}}
<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --bg1: #09090f;
            --bg2: #160b2e;
            --bg3: #2a1458;
            --accent: #8b5cf6;
            --accent2: #c084fc;
        }

        body {
            margin: 0;
            min-height: 100vh;
            overflow: hidden;
            font-family: ui-sans-serif, system-ui;
            background:
                radial-gradient(circle at top left, #2a1458 0%, transparent 35%),
                radial-gradient(circle at bottom right, #4c1d95 0%, transparent 35%),
                linear-gradient(135deg, #09090f, #140a28, #1b1038);
        }

        .aurora {
            position: absolute;
            border-radius: 999px;
            filter: blur(120px);
            opacity: .25;
            animation: float 12s ease-in-out infinite;
        }

        .a1 {
            width: 600px;
            height: 600px;
            background: #7c3aed;
            top: -200px;
            left: -150px
        }

        .a2 {
            width: 500px;
            height: 500px;
            background: #4c1d95;
            right: -100px;
            bottom: -100px
        }

        .a3 {
            width: 350px;
            height: 350px;
            background: #c084fc;
            top: 35%;
            left: 45%;
            opacity: .15
        }

        @keyframes float {
            50% {
                transform: translateY(-40px)
            }
        }

        .glass {
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 25px 80px rgba(0, 0, 0, .5);
        }

        .login-card {
            position: relative;
            animation: cardIn .9s cubic-bezier(.2, .8, .2, 1);
        }

        .login-card:before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: 24px;
            padding: 1px;
            background: linear-gradient(135deg, rgba(192, 132, 252, .5), rgba(139, 92, 246, .1));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            pointer-events: none;
        }

        @keyframes cardIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(.95)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .input {
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08);
            color: white;
        }

        .input:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, .2);
        }

        .btn {
            background: linear-gradient(135deg, #6d28d9, #8b5cf6, #c084fc);
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(139, 92, 246, .35);
        }

        .spotlight {
            position: fixed;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(700px circle at var(--x) var(--y), rgba(139, 92, 246, .12), transparent 40%);
        }

        .theme-btn {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .light body {
            background: #f5f3ff;
        }
    </style>
</head>

<body>

    <div class="aurora a1"></div>
    <div class="aurora a2"></div>
    <div class="aurora a3"></div>
    <div class="spotlight"></div>

    <button id="themeToggle" class="theme-btn fixed top-5 right-5 z-50 text-white px-4 py-2 rounded-xl">
        🌓 Theme
    </button>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-6">
        <div class="grid lg:grid-cols-2 gap-10 max-w-6xl w-full items-center">

            <div class="hidden lg:block text-white">
                <img src="{{ asset('template/dist/assets/images/logo/logo.png') }}" class="h-12 mb-8">

                <h1 class="text-6xl font-bold leading-tight">
                    Build & Manage<br>
                    Your System <span class="text-violet-400">Effortlessly.</span>
                </h1>

                <p class="text-slate-400 mt-5 max-w-md">
                    A modern dashboard experience with real-time analytics, clean UI and powerful control panel.
                </p>

                <div class="mt-10 glass rounded-3xl p-6">
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-black/20 p-4 rounded-2xl">
                            <div class="text-xs text-slate-400">Users</div>
                            <div class="font-bold">2.4k</div>
                        </div>
                        <div class="bg-black/20 p-4 rounded-2xl">
                            <div class="text-xs text-slate-400">Sales</div>
                            <div class="font-bold">$12k</div>
                        </div>
                        <div class="bg-black/20 p-4 rounded-2xl">
                            <div class="text-xs text-slate-400">Growth</div>
                            <div class="font-bold text-violet-400">+18%</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass login-card rounded-3xl p-10 w-full max-w-md mx-auto">
                <h2 class="text-3xl font-bold text-white mb-2">Welcome Back</h2>
                <p class="text-slate-400 mb-8">Sign in to continue</p>

                <form action="{{ route('action-login') }}" method="POST">
                    @csrf

                    <input type="email" name="email" placeholder="Email" class="input w-full p-4 rounded-xl mb-4">
                    <input type="password" name="password" placeholder="Password"
                        class="input w-full p-4 rounded-xl mb-4">

                    <div class="flex items-center justify-between mb-6 text-sm text-slate-400">
                        <label><input type="checkbox" class="mr-2">Remember me</label>
                        <a href="#" class="text-violet-400">Forgot?</a>
                    </div>

                    <button type="submit" class="btn w-full py-4 rounded-xl text-white font-semibold">
                        Login
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('mousemove', e => {
            document.documentElement.style.setProperty('--x', e.clientX + 'px');
            document.documentElement.style.setProperty('--y', e.clientY + 'px');
        });

        document.getElementById('themeToggle').addEventListener('click', () => {
            document.documentElement.classList.toggle('light');
        });

        function createStar() {
            const star = document.createElement('div');
            star.style.position = 'absolute';
            star.style.width = '180px';
            star.style.height = '2px';
            star.style.background = 'linear-gradient(90deg,white,transparent)';
            star.style.transform = 'rotate(25deg)';
            star.style.top = (Math.random() * 40) + '%';
            star.style.left = '-10%';
            star.style.animation = 'shoot 2s linear forwards';
            document.body.appendChild(star);
            setTimeout(() => star.remove(), 2000);
        }
        const style = document.createElement('style');
        style.innerHTML =
            '@keyframes shoot{0%{transform:translate(0,0) rotate(25deg);opacity:0}10%{opacity:1}100%{transform:translate(1600px,700px) rotate(25deg);opacity:0}}';
        document.head.appendChild(style);

        setInterval(() => {
            if (Math.random() < 0.3) createStar();
        }, 4000);
    </script>

</body>

</html>