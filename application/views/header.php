<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sistem Multimedia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        ocean: {
                            50: '#e8f4fb',
                            100: '#b8ddf5',
                            200: '#88c5ee',
                            300: '#4fa5e3',
                            400: '#1e88d4',
                            500: '#0d6eaa',
                            600: '#075584',
                            700: '#043d62',
                            800: '#022740',
                            900: '#011523',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease forwards',
                        'slide-up': 'slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            from: {
                                opacity: '0'
                            },
                            to: {
                                opacity: '1'
                            },
                        },
                        slideUp: {
                            from: {
                                opacity: '0',
                                transform: 'translateY(32px)'
                            },
                            to: {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-12px)'
                            },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .font-display {
            font-family: 'Syne', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .mesh-bg {
            background-color: #011523;
            background-image:
                radial-gradient(ellipse 70% 60% at 20% 10%, rgba(13, 110, 170, 0.5) 0%, transparent 60%),
                radial-gradient(ellipse 50% 50% at 80% 80%, rgba(4, 61, 98, 0.6) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 60% 30%, rgba(30, 136, 212, 0.2) 0%, transparent 50%);
        }

        .nav-glass {
            background: rgba(1, 21, 35, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .card-hover {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(13, 110, 170, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e88d4 0%, #0d6eaa 100%);
            transition: all 0.25s ease;
            box-shadow: 0 4px 20px rgba(30, 136, 212, 0.35);
        }

        .btn-primary:hover {
            box-shadow: 0 6px 28px rgba(30, 136, 212, 0.55);
            transform: translateY(-1px);
        }

        .orbit {
            animation: orbit 18s linear infinite;
        }

        @keyframes orbit {
            from {
                transform: rotate(0deg) translateX(90px) rotate(0deg);
            }

            to {
                transform: rotate(360deg) translateX(90px) rotate(-360deg);
            }
        }

        .orbit2 {
            animation: orbit2 28s linear infinite reverse;
        }

        @keyframes orbit2 {
            from {
                transform: rotate(0deg) translateX(140px) rotate(0deg);
            }

            to {
                transform: rotate(360deg) translateX(140px) rotate(-360deg);
            }
        }

        [data-delay="1"] {
            animation-delay: 0.1s;
            opacity: 0;
        }

        [data-delay="2"] {
            animation-delay: 0.25s;
            opacity: 0;
        }

        [data-delay="3"] {
            animation-delay: 0.4s;
            opacity: 0;
        }

        [data-delay="4"] {
            animation-delay: 0.55s;
            opacity: 0;
        }

        [data-delay="5"] {
            animation-delay: 0.7s;
            opacity: 0;
        }

        #mobile-menu {
            display: none;
        }

        #mobile-menu.open {
            display: flex;
        }
    </style>
</head>

<body class="mesh-bg min-h-screen flex flex-col text-white">

    <header class="nav-glass sticky top-0 z-50 w-full">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">

            <a href="/sismulujian/" class="flex items-center gap-3 group">
                <span class="font-display font-700 text-lg tracking-tight text-white">
                    Sistem<span class="text-ocean-300">Multimedia</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-2">
                <a href="<?= site_url('welcome/create'); ?>"
                    class="btn-primary px-6 py-3 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2S2 6.477 2 12s4.477 10 10 10m.75-13a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Buat Baru</span>
                </a>
            </nav>

            <button id="menu-toggle" class="md:hidden p-2 rounded-lg hover:bg-white/10 transition-colors" aria-label="Toggle menu">
                <svg id="menu-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="md:hidden flex-col px-6 pb-4 gap-1 border-t border-white/10">
            <div class="flex gap-3 pt-3">
                <a href="#create" class="flex-1 text-center px-4 py-2 text-sm font-medium rounded-lg text-white btn-primary">+ Buat Baru</a>
            </div>
    </header>

    <main class="flex-1">