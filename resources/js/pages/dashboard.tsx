import { AppShell } from '@/components/app-shell';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { Head, usePage } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

interface Stats {
    [key: string]: number;
}

interface Quote {
    text: string;
    source: string;
}

interface Props {
    stats: Stats;
    profileComplete: boolean;
    quote: Quote;
    [key: string]: unknown;
}

export default function Dashboard() {
    const { auth, stats, profileComplete, quote } = usePage<SharedData & Props>().props;
    const user = auth.user;

    const getStatsConfig = () => {
        if (user?.role === 'administrator') {
            return [
                { label: 'Total Users', value: stats.total_users, icon: '👥', color: 'blue' },
                { label: 'Total Kader', value: stats.total_kaders, icon: '🎓', color: 'green' },
                { label: 'Kader Belum Verifikasi', value: stats.unverified_kaders, icon: '⏳', color: 'yellow' },
                { label: 'Total Buku', value: stats.total_books, icon: '📚', color: 'purple' },
                { label: 'Peminjaman Aktif', value: stats.active_loans, icon: '📖', color: 'orange' },
                { label: 'Total Absensi', value: stats.total_absensis, icon: '✅', color: 'teal' },
            ];
        }

        if (user?.role === 'pengurus') {
            return [
                { label: 'Total Kader', value: stats.total_kaders, icon: '👥', color: 'blue' },
                { label: 'Kader Belum Verifikasi', value: stats.unverified_kaders, icon: '⏳', color: 'yellow' },
                { label: 'Total Buku', value: stats.total_books, icon: '📚', color: 'purple' },
                { label: 'Peminjaman Pending', value: stats.pending_loans, icon: '📋', color: 'orange' },
                { label: 'Absensi Saya', value: stats.my_absensis, icon: '✅', color: 'green' },
            ];
        }

        // Kader stats
        return [
            { label: 'Peminjaman Saya', value: stats.my_loans, icon: '📖', color: 'blue' },
            { label: 'Dipinjam Sekarang', value: stats.active_loans, icon: '📚', color: 'orange' },
            { label: 'Total Buku Tersedia', value: stats.total_books, icon: '📑', color: 'purple' },
            { label: 'Buku Digital', value: stats.digital_books, icon: '💻', color: 'green' },
            { label: 'Kehadiran Saya', value: stats.my_attendances, icon: '✅', color: 'teal' },
        ];
    };

    const statsConfig = getStatsConfig();

    const getColorClasses = (color: string) => {
        const colors = {
            blue: 'bg-blue-50 border-blue-200 text-blue-800 dark:bg-blue-900/20 dark:border-blue-800 dark:text-blue-200',
            green: 'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/20 dark:border-green-800 dark:text-green-200',
            yellow: 'bg-yellow-50 border-yellow-200 text-yellow-800 dark:bg-yellow-900/20 dark:border-yellow-800 dark:text-yellow-200',
            purple: 'bg-purple-50 border-purple-200 text-purple-800 dark:bg-purple-900/20 dark:border-purple-800 dark:text-purple-200',
            orange: 'bg-orange-50 border-orange-200 text-orange-800 dark:bg-orange-900/20 dark:border-orange-800 dark:text-orange-200',
            teal: 'bg-teal-50 border-teal-200 text-teal-800 dark:bg-teal-900/20 dark:border-teal-800 dark:text-teal-200',
        };
        return colors[color as keyof typeof colors] || colors.blue;
    };

    return (
        <AppShell breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            
            <div className="space-y-6">
                {/* Welcome Section */}
                <div className="bg-gradient-to-r from-[#065B2C] to-[#087f39] rounded-lg p-6 text-white">
                    <div className="flex items-center justify-between">
                        <div>
                            <h1 className="text-2xl font-bold mb-2">
                                Selamat datang, {user?.name}! 👋
                            </h1>
                            <p className="text-green-100">
                                {user?.role === 'administrator' && 'Kelola sistem SIK dengan akses penuh'}
                                {user?.role === 'pengurus' && 'Kelola kader dan perpustakaan komisariat'}
                                {user?.role === 'kader' && 'Akses fitur perpustakaan dan absensi digital'}
                            </p>
                        </div>
                        <div className="text-4xl opacity-80">
                            {user?.role === 'administrator' && '⚙️'}
                            {user?.role === 'pengurus' && '👨‍💼'}
                            {user?.role === 'kader' && '🎓'}
                        </div>
                    </div>
                </div>

                {/* Profile Completion Alert for Kader */}
                {user?.role === 'kader' && !profileComplete && (
                    <div className="bg-yellow-50 border border-yellow-200 rounded-lg p-4 dark:bg-yellow-900/20 dark:border-yellow-800">
                        <div className="flex items-center">
                            <div className="flex-shrink-0">
                                <svg className="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fillRule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clipRule="evenodd" />
                                </svg>
                            </div>
                            <div className="ml-3">
                                <h3 className="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                                    Profil Belum Lengkap
                                </h3>
                                <p className="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                                    Lengkapi profil Anda untuk mengakses semua fitur sistem.
                                </p>
                            </div>
                        </div>
                    </div>
                )}

                {/* Statistics Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    {statsConfig.map((stat, index) => (
                        <div
                            key={index}
                            className={`rounded-lg border p-6 ${getColorClasses(stat.color)}`}
                        >
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium opacity-80">{stat.label}</p>
                                    <p className="text-3xl font-bold">{stat.value}</p>
                                </div>
                                <div className="text-3xl opacity-60">
                                    {stat.icon}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Quote Section */}
                <div className="bg-white dark:bg-gray-800 rounded-lg border p-6">
                    <div className="text-center">
                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                            🌟 Inspirasi Hari Ini
                        </h3>
                        <blockquote className="text-lg italic text-gray-700 dark:text-gray-300 mb-3">
                            "{quote.text}"
                        </blockquote>
                        <cite className="text-sm font-medium text-[#065B2C] dark:text-green-400">
                            — {quote.source}
                        </cite>
                    </div>
                </div>

                {/* Quick Actions */}
                <div className="bg-white dark:bg-gray-800 rounded-lg border p-6">
                    <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        🚀 Aksi Cepat
                    </h3>
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {user?.role === 'administrator' && (
                            <>
                                <button className="flex items-center p-3 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 transition-colors dark:bg-blue-900/20 dark:hover:bg-blue-900/30 dark:text-blue-300">
                                    <span className="mr-3">👥</span>
                                    <span className="text-sm font-medium">Kelola Users</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 transition-colors dark:bg-green-900/20 dark:hover:bg-green-900/30 dark:text-green-300">
                                    <span className="mr-3">📚</span>
                                    <span className="text-sm font-medium">Kelola Buku</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-700 transition-colors dark:bg-purple-900/20 dark:hover:bg-purple-900/30 dark:text-purple-300">
                                    <span className="mr-3">✅</span>
                                    <span className="text-sm font-medium">Kelola Absensi</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-700 transition-colors dark:bg-orange-900/20 dark:hover:bg-orange-900/30 dark:text-orange-300">
                                    <span className="mr-3">📊</span>
                                    <span className="text-sm font-medium">Lihat Laporan</span>
                                </button>
                            </>
                        )}
                        
                        {user?.role === 'pengurus' && (
                            <>
                                <button className="flex items-center p-3 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 transition-colors dark:bg-blue-900/20 dark:hover:bg-blue-900/30 dark:text-blue-300">
                                    <span className="mr-3">👥</span>
                                    <span className="text-sm font-medium">Verifikasi Kader</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 transition-colors dark:bg-green-900/20 dark:hover:bg-green-900/30 dark:text-green-300">
                                    <span className="mr-3">📚</span>
                                    <span className="text-sm font-medium">Kelola Perpustakaan</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-700 transition-colors dark:bg-purple-900/20 dark:hover:bg-purple-900/30 dark:text-purple-300">
                                    <span className="mr-3">✅</span>
                                    <span className="text-sm font-medium">Buat Absensi</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-700 transition-colors dark:bg-orange-900/20 dark:hover:bg-orange-900/30 dark:text-orange-300">
                                    <span className="mr-3">📋</span>
                                    <span className="text-sm font-medium">Approve Peminjaman</span>
                                </button>
                            </>
                        )}

                        {user?.role === 'kader' && (
                            <>
                                <button className="flex items-center p-3 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 transition-colors dark:bg-blue-900/20 dark:hover:bg-blue-900/30 dark:text-blue-300">
                                    <span className="mr-3">👤</span>
                                    <span className="text-sm font-medium">Update Profil</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 transition-colors dark:bg-green-900/20 dark:hover:bg-green-900/30 dark:text-green-300">
                                    <span className="mr-3">📚</span>
                                    <span className="text-sm font-medium">Jelajahi Buku</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-700 transition-colors dark:bg-purple-900/20 dark:hover:bg-purple-900/30 dark:text-purple-300">
                                    <span className="mr-3">✅</span>
                                    <span className="text-sm font-medium">Absensi Kegiatan</span>
                                </button>
                                <button className="flex items-center p-3 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-700 transition-colors dark:bg-orange-900/20 dark:hover:bg-orange-900/30 dark:text-orange-300">
                                    <span className="mr-3">📖</span>
                                    <span className="text-sm font-medium">Peminjaman Saya</span>
                                </button>
                            </>
                        )}
                    </div>
                </div>
            </div>
        </AppShell>
    );
}