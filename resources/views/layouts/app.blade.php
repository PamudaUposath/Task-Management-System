<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@auth{{ auth()->user()->isAdmin() ? 'Task Management System Admin Dashboard' : 'Task Management System' }}@else Task Management System @endauth - @yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ url('/') }}" class="text-xl font-bold text-gray-800">Task Management System</a>
                    </div>
                </div>
                <div class="flex items-center">
                    @auth
                        <span class="text-gray-700 mr-4">Welcome, {{ auth()->user()->name }}</span>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-gray-900 mr-4">Home</a>
                        @else
                            <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-gray-900 mr-4">Tasks</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 mr-4">Login</a>
                        <a href="{{ route('register') }}" class="text-gray-700 hover:text-gray-900">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <!-- Toast container -->
    <div id="toast-container" class="fixed top-6 right-6 z-50" style="display: flex; flex-direction: column; gap: 12px; max-width: 400px; align-items: flex-end;"></div>

    <style>
        .toast {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15), 0 4px 10px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(10px);
            font-size: 14px;
            line-height: 1.5;
            position: relative;
            overflow: hidden;
            min-width: 320px;
        }

        .toast::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
        }

        .toast-success {
            background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%);
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .toast-success::before { background: linear-gradient(180deg, #10b981, #059669); }
        .toast-success .toast-icon { color: #10b981; }

        .toast-error {
            background: linear-gradient(135deg, #ffe4e6 0%, #fff1f2 100%);
            color: #881337;
            border: 1px solid #fecdd3;
        }
        .toast-error::before { background: linear-gradient(180deg, #ef4444, #dc2626); }
        .toast-error .toast-icon { color: #ef4444; }

        .toast-info {
            background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
            color: #1e3a8a;
            border: 1px solid #bfdbfe;
        }
        .toast-info::before { background: linear-gradient(180deg, #3b82f6, #2563eb); }
        .toast-info .toast-icon { color: #3b82f6; }

        .toast-icon {
            font-size: 20px;
            font-weight: bold;
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toast-close {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            font-weight: bold;
            opacity: 0.6;
            transition: all 0.2s ease;
            background: transparent;
        }

        .toast-close:hover {
            opacity: 1;
            background: rgba(0, 0, 0, 0.08);
            transform: scale(1.1);
        }

        .toast-hide {
            animation: slideOut 0.3s ease forwards;
        }

        .toast-show {
            animation: slideIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%) scale(0.8);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateX(120%) scale(0.9);
            }
        }

        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: currentColor;
            opacity: 0.3;
            transform-origin: left;
        }

        /* Highlight invalid/empty fields */
        .field-error {
            border-color: #ef4444 !important;
            background-color: #fef2f2 !important;
            animation: shake 0.3s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }
    </style>

    <script>
        function showToast(message, type = 'info', timeout = 5000) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const icons = {
                success: '✓',
                error: '✕',
                info: 'ℹ'
            };

            const toast = document.createElement('div');
            toast.className = `toast toast-${type} toast-show`;
            toast.innerHTML = `
                <div class="toast-icon">${icons[type] || icons.info}</div>
                <div class="flex-1" style="font-weight: 500;">${String(message).replace(/\n/g, '<br>')}</div>
                <button class="toast-close" aria-label="close">&times;</button>
                <div class="toast-progress" style="animation: shrink ${timeout}ms linear;"></div>
            `;

            // Add shrink animation
            const style = document.createElement('style');
            style.textContent = `@keyframes shrink { from { width: 100%; } to { width: 0%; } }`;
            document.head.appendChild(style);

            // click to close
            toast.querySelector('.toast-close').addEventListener('click', () => {
                toast.classList.remove('toast-show');
                toast.classList.add('toast-hide');
                setTimeout(() => toast.remove(), 300);
            });

            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('toast-show');
                toast.classList.add('toast-hide');
                setTimeout(() => toast.remove(), 300);
            }, timeout);
        }

        // Show server-side flash messages automatically
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                showToast(@json(session('success')), 'success');
            @endif

            @if(session('error'))
                showToast(@json(session('error')), 'error');
            @endif

            @if($errors->any())
                // show first validation error as toast
                showToast(@json($errors->first()), 'error');
            @endif
        });
    </script>
</body>
</html>