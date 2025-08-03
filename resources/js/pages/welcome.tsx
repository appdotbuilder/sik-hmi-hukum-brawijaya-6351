import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;
    const currentYear = new Date().getFullYear();

    return (
        <>
            <Head title="SIK HMI Hukum Brawijaya">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
                <meta name="description" content="Sistem Informasi Kader HMI Hukum Brawijaya - Platform digital untuk manajemen kader, perpustakaan, dan absensi" />
            </Head>
            <div className="flex min-h-screen flex-col bg-gradient-to-br from-green-50 to-emerald-100 dark:from-gray-900 dark:to-gray-800">
                {/* Header */}
                <header className="w-full bg-white/80 backdrop-blur-sm shadow-sm dark:bg-gray-900/80">
                    <div className="container mx-auto flex items-center justify-between px-6 py-4">
                        <div className="flex items-center space-x-3">
                            <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-[#065B2C] text-white font-bold">
                                SIK
                            </div>
                            <div>
                                <h1 className="text-lg font-semibold text-gray-900 dark:text-white">SIK HMI</h1>
                                <p className="text-xs text-gray-600 dark:text-gray-400">Hukum Brawijaya</p>
                            </div>
                        </div>
                        <nav className="flex items-center space-x-4">
                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="rounded-lg bg-[#065B2C] px-6 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#054a24]"
                                >
                                    Dashboard
                                </Link>
                            ) : (
                                <div className="flex items-center space-x-3">
                                    <Link
                                        href={route('login')}
                                        className="rounded-lg border border-[#065B2C] px-6 py-2.5 text-sm font-medium text-[#065B2C] transition-colors hover:bg-[#065B2C] hover:text-white"
                                    >
                                        Masuk
                                    </Link>
                                    <Link
                                        href={route('register')}
                                        className="rounded-lg bg-[#065B2C] px-6 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#054a24]"
                                    >
                                        Daftar
                                    </Link>
                                </div>
                            )}
                        </nav>
                    </div>
                </header>

                {/* Hero Section */}
                <main className="flex-1 flex items-center justify-center px-6 py-12">
                    <div className="container mx-auto max-w-6xl">
                        <div className="grid lg:grid-cols-2 gap-12 items-center">
                            {/* Content */}
                            <div className="text-center lg:text-left">
                                <div className="mb-6">
                                    <span className="inline-block rounded-full bg-[#065B2C]/10 px-4 py-2 text-sm font-medium text-[#065B2C] mb-4">
                                        🏛️ Sistem Informasi Digital
                                    </span>
                                    <h1 className="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                                        Sistem Informasi Kader
                                        <span className="block text-[#065B2C]">HMI Hukum Brawijaya</span>
                                    </h1>
                                    <p className="text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                                        Platform terintegrasi untuk manajemen profil kader, perpustakaan digital, 
                                        dan sistem absensi digital HMI Hukum Universitas Brawijaya.
                                    </p>
                                </div>

                                {/* Features */}
                                <div className="grid sm:grid-cols-2 gap-4 mb-8">
                                    <div className="flex items-center space-x-3 p-4 rounded-lg bg-white/60 dark:bg-gray-800/60">
                                        <div className="flex h-10 w-10 items-center justify-center rounded bg-blue-100 text-blue-600">
                                            👥
                                        </div>
                                        <div>
                                            <h3 className="font-semibold text-gray-900 dark:text-white">Manajemen Kader</h3>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">Profil lengkap dan verifikasi</p>
                                        </div>
                                    </div>
                                    <div className="flex items-center space-x-3 p-4 rounded-lg bg-white/60 dark:bg-gray-800/60">
                                        <div className="flex h-10 w-10 items-center justify-center rounded bg-green-100 text-green-600">
                                            📚
                                        </div>
                                        <div>
                                            <h3 className="font-semibold text-gray-900 dark:text-white">Perpustakaan Digital</h3>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">Koleksi buku dan karya kader</p>
                                        </div>
                                    </div>
                                    <div className="flex items-center space-x-3 p-4 rounded-lg bg-white/60 dark:bg-gray-800/60">
                                        <div className="flex h-10 w-10 items-center justify-center rounded bg-purple-100 text-purple-600">
                                            ✅
                                        </div>
                                        <div>
                                            <h3 className="font-semibold text-gray-900 dark:text-white">Absensi Digital</h3>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">Pencatatan kehadiran otomatis</p>
                                        </div>
                                    </div>
                                    <div className="flex items-center space-x-3 p-4 rounded-lg bg-white/60 dark:bg-gray-800/60">
                                        <div className="flex h-10 w-10 items-center justify-center rounded bg-orange-100 text-orange-600">
                                            📊
                                        </div>
                                        <div>
                                            <h3 className="font-semibold text-gray-900 dark:text-white">Dashboard Statistik</h3>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">Laporan dan analisis data</p>
                                        </div>
                                    </div>
                                </div>

                                {/* CTA */}
                                {!auth.user && (
                                    <div className="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                                        <Link
                                            href={route('register')}
                                            className="inline-flex items-center justify-center rounded-lg bg-[#065B2C] px-8 py-3 text-base font-medium text-white transition-colors hover:bg-[#054a24]"
                                        >
                                            Daftar Sebagai Kader
                                            <svg className="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                            </svg>
                                        </Link>
                                        <Link
                                            href={route('login')}
                                            className="inline-flex items-center justify-center rounded-lg border border-[#065B2C] px-8 py-3 text-base font-medium text-[#065B2C] transition-colors hover:bg-[#065B2C] hover:text-white"
                                        >
                                            Masuk ke Akun
                                        </Link>
                                    </div>
                                )}
                            </div>

                            {/* Visual */}
                            <div className="hidden lg:block">
                                <div className="relative">
                                    <div className="absolute inset-0 bg-gradient-to-tr from-[#065B2C]/20 to-transparent rounded-3xl transform rotate-6"></div>
                                    <div className="relative bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-2xl">
                                        <div className="text-center">
                                            <div className="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-[#065B2C] text-2xl font-bold text-white">
                                                HMI
                                            </div>
                                            <h3 className="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                                Himpunan Mahasiswa Islam
                                            </h3>
                                            <p className="text-[#065B2C] font-semibold mb-4">Komisariat Hukum Brawijaya</p>
                                            <div className="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                                <p>📍 Fakultas Hukum</p>
                                                <p>🏛️ Universitas Brawijaya</p>
                                                <p>🌟 Sejak 1947</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Quote Section */}
                        <div className="mt-16 text-center">
                            <div className="mx-auto max-w-3xl rounded-2xl bg-white/80 p-8 backdrop-blur-sm dark:bg-gray-800/80">
                                <blockquote className="text-lg italic text-gray-700 dark:text-gray-300 mb-4">
                                    "Dan barangsiapa yang bertakwa kepada Allah niscaya Dia akan mengadakan baginya jalan keluar."
                                </blockquote>
                                <cite className="text-sm font-medium text-[#065B2C]">QS. At-Talaq: 2</cite>
                            </div>
                        </div>
                    </div>
                </main>

                {/* Footer */}
                <footer className="bg-[#065B2C] text-white py-6">
                    <div className="container mx-auto px-6">
                        <div className="text-center">
                            <p className="text-sm">
                                Copyright HMI Hukum Brawijaya {currentYear} - Pengembangan Web didukung oleh Bidang Penelitian dan Pengembangan
                            </p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}