import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem, type SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import { BookOpen, Users, Library, CheckSquare, User, Settings, Shield, UserCheck } from 'lucide-react';


export function AppSidebar() {
    const { auth } = usePage<SharedData>().props;
    const user = auth.user;

    // Navigation items based on user role
    const getNavItems = (): NavItem[] => {
        const baseItems: NavItem[] = [
            {
                title: 'Dashboard',
                href: '/dashboard',
                icon: Settings,
            },
        ];

        if (user?.role === 'administrator') {
            return [
                ...baseItems,
                {
                    title: 'Manajemen User',
                    href: '/admin/users',
                    icon: Users,
                },
                {
                    title: 'Perpustakaan',
                    href: '/admin/library',
                    icon: Library,
                },
                {
                    title: 'Absensi',
                    href: '/admin/attendance',
                    icon: CheckSquare,
                },
                {
                    title: 'Laporan',
                    href: '/admin/reports',
                    icon: BookOpen,
                },
            ];
        }

        if (user?.role === 'pengurus') {
            return [
                ...baseItems,
                {
                    title: 'Verifikasi Kader',
                    href: '/pengurus/verification',
                    icon: UserCheck,
                },
                {
                    title: 'Perpustakaan',
                    href: '/pengurus/library',
                    icon: Library,
                },
                {
                    title: 'Absensi',
                    href: '/pengurus/attendance',
                    icon: CheckSquare,
                },
            ];
        }

        // Kader navigation
        return [
            ...baseItems,
            {
                title: 'Profil Saya',
                href: '/profile/edit',
                icon: User,
            },
            {
                title: 'Perpustakaan',
                href: '/library',
                icon: Library,
            },
            {
                title: 'Absensi',
                href: '/attendance',
                icon: CheckSquare,
            },
        ];
    };

    const mainNavItems = getNavItems();

    const footerNavItems: NavItem[] = [
        {
            title: 'HMI Hukum Brawijaya',
            href: 'https://hmihukumbrawijaya.org',
            icon: Shield,
        },
        {
            title: 'Dokumentasi',
            href: '/docs',
            icon: BookOpen,
        },
    ];

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href="/dashboard" prefetch>
                                <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-[#065B2C] text-white font-bold text-xs">
                                    SIK
                                </div>
                                <div className="grid flex-1 text-left text-sm leading-tight">
                                    <span className="truncate font-semibold">SIK HMI</span>
                                    <span className="truncate text-xs">Hukum Brawijaya</span>
                                </div>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}