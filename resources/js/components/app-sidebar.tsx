import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { type NavItem, type PageProps } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import {
    BookOpen,
    ClipboardList,
    FileText,
    Folder,
    LayoutGrid,
    Settings,
    Users,
} from 'lucide-react';
import { useMemo } from 'react';
import AppLogo from './app-logo';

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/react-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#react',
        icon: BookOpen,
    },
];

export function AppSidebar() {
    const {
        auth: { user },
    } = usePage<PageProps>().props;

    const mainNavItems: NavItem[] = useMemo(() => {
        const items: NavItem[] = [
            {
                title: 'Dashboard',
                href: dashboard(),
                icon: LayoutGrid,
            },
        ];

        // My CPAR - accessible to all authenticated users
        items.push({
            title: 'My CPAR',
            href: '/cpars',
            icon: FileText,
        });

        // CPAR Management - for Coordinator, Verifier, Head
        if (
            user?.role === 'coordinator' ||
            user?.role === 'verifier' ||
            user?.role === 'head' ||
            user?.role === 'admin'
        ) {
            items.push({
                title: 'All CPARs',
                href: '/cpars/all',
                icon: ClipboardList,
            });
        }

        // Admin Menu - only for Admin role
        if (user?.role === 'admin') {
            items.push({
                title: 'Admin',
                icon: Settings,
                items: [
                    {
                        title: 'Users',
                        href: '/admin/users',
                        icon: Users,
                    },
                    {
                        title: 'Departments',
                        href: '/admin/departments',
                        icon: Folder,
                    },
                    {
                        title: 'Categories',
                        href: '/admin/categories',
                        icon: ClipboardList,
                    },
                ],
            });
        }

        return items;
    }, [user?.role]);

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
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
