<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F6F7F4">
    <title>Inventory System - {{ $title ?? 'Dashboard' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['"Fraunces"', 'ui-serif', 'Georgia', 'serif'],
                        mono: ['"IBM Plex Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    colors: {
                        gray: {
                            50: '#F6F7F4', 100: '#EDEFEA', 200: '#E1E5DE', 300: '#C8CFC6',
                            400: '#A3ADA3', 500: '#7C8880', 600: '#5F6B65', 700: '#4B5751',
                            800: '#36423C', 900: '#24312C', 950: '#18231F',
                        },
                        blue: {
                            50: '#EEF4F0', 100: '#DCE9E1', 200: '#BBD3C5', 300: '#93B7A4',
                            400: '#6B9782', 500: '#4F7C67', 600: '#3F6B5A', 700: '#355A4C',
                            800: '#2C4A3F', 900: '#253D34',
                        },
                        green: {
                            50: '#EDF5EF', 100: '#DBEBDD', 200: '#B9D7BF', 300: '#90BC9A',
                            400: '#6AA077', 500: '#4E8560', 600: '#3E6E4F', 700: '#345A41',
                            800: '#2C4A37', 900: '#263D2F',
                        },
                        emerald: {
                            50: '#EDF5EF', 100: '#DBEBDD', 200: '#B9D7BF', 300: '#90BC9A',
                            400: '#6AA077', 500: '#4E8560', 600: '#3E6E4F', 700: '#345A41',
                            800: '#2C4A37', 900: '#263D2F',
                        },
                        red: {
                            50: '#F8EEE9', 100: '#F0DCD2', 200: '#E2BCAB', 300: '#D0987F',
                            400: '#BF775C', 500: '#AE6048', 600: '#98503C', 700: '#7E4333',
                            800: '#683A2D', 900: '#573228',
                        },
                        rose: {
                            50: '#F8EEE9', 100: '#F0DCD2', 200: '#E2BCAB', 300: '#D0987F',
                            400: '#BF775C', 500: '#AE6048', 600: '#98503C', 700: '#7E4333',
                            800: '#683A2D', 900: '#573228',
                        },
                        yellow: {
                            50: '#F9F3E3', 100: '#F2E5C2', 200: '#E7CE8E', 300: '#D9B158',
                            400: '#CC9A3C', 500: '#BC8730', 600: '#A06E27', 700: '#815820',
                            800: '#6B4A1E', 900: '#5A3E1C',
                        },
                        amber: {
                            50: '#F9F3E3', 100: '#F2E5C2', 200: '#E7CE8E', 300: '#D9B158',
                            400: '#CC9A3C', 500: '#BC8730', 600: '#A06E27', 700: '#815820',
                            800: '#6B4A1E', 900: '#5A3E1C',
                        },
                        indigo: {
                            50: '#EEF3F3', 100: '#D9E4E3', 200: '#B4C9C8', 300: '#8BA8A7',
                            400: '#648784', 500: '#4B6E6B', 600: '#3E5B58', 700: '#354C49',
                            800: '#2E403E', 900: '#283735',
                        },
                    },
                    borderRadius: {
                        DEFAULT: '4px',
                        md: '6px',
                        lg: '8px',
                        xl: '10px',
                        '2xl': '14px',
                        '3xl': '18px',
                    },
                    boxShadow: {
                        sm: '0 1px 2px rgba(36, 49, 44, 0.04)',
                        DEFAULT: '0 2px 6px rgba(36, 49, 44, 0.05)',
                        md: '0 6px 16px rgba(36, 49, 44, 0.06)',
                        lg: '0 12px 32px rgba(36, 49, 44, 0.08)',
                        xl: '0 20px 48px rgba(36, 49, 44, 0.10)',
                    },
                },
            },
        };
    </script>

    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />

    <style>
        :root {
            color-scheme: light;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            background: #F6F7F4;
            color: #24312C;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        ::selection {
            background: #3F6B5A;
            color: #F6F7F4;
        }

        :focus-visible {
            outline: 2px solid #3F6B5A;
            outline-offset: 2px;
            border-radius: 4px;
        }

        .font-display {
            font-family: "Fraunces", ui-serif, Georgia, serif;
            font-optical-sizing: auto;
        }

        .num {
            font-variant-numeric: tabular-nums;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.001ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen">
        @if(session('success'))
            <div id="alert-success" role="status" aria-live="polite"
                 class="fixed top-5 right-5 z-50 max-w-sm bg-white text-gray-800 px-5 py-3 rounded-lg shadow-md border border-gray-200 border-l-4 border-l-green-500">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('alert-success')?.remove();
                }, 3000);
            </script>
        @endif

        @if(session('error'))
            <div id="alert-error" role="alert" aria-live="assertive"
                 class="fixed top-5 right-5 z-50 max-w-sm bg-white text-gray-800 px-5 py-3 rounded-lg shadow-md border border-gray-200 border-l-4 border-l-red-500">
                {{ session('error') }}
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('alert-error')?.remove();
                }, 3000);
            </script>
        @endif

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>
