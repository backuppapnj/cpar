import { InertiaLinkProps } from '@inertiajs/react';
import { LucideIcon } from 'lucide-react';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavGroup {
    title: string;
    items: NavItem[];
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon | null;
    isActive?: boolean;
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
    [key: string]: unknown;
}

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    role: 'admin' | 'staff' | 'coordinator' | 'verifier' | 'head';
    nip?: string;
    department_id?: number;
    department?: Department;
    created_at: string;
    updated_at: string;
    [key: string]: unknown; // This allows for additional properties...
}

export interface Department {
    id: number;
    name: string;
    description?: string;
    parent_id?: number;
    parent?: Department;
    created_at: string;
    updated_at: string;
}

export interface Category {
    id: number;
    name: string;
    description?: string;
    cpars_count?: number;
    created_at: string;
    updated_at: string;
}

export type CparStatus =
    | 'draft'
    | 'submitted'
    | 'reviewing'
    | 'investigating'
    | 'verifying'
    | 'approved'
    | 'closed'
    | 'rejected';

export type UrgencyLevel = 'low' | 'medium' | 'high' | 'critical';

export interface Cpar {
    id: number;
    ticket_number: string;
    title: string;
    description: string;
    root_cause?: string;
    corrective_action?: string;
    preventive_action?: string;
    status: CparStatus;
    urgency?: UrgencyLevel;
    target_date?: string;
    completed_at?: string;
    category_id: number;
    category?: Category;
    reporter_id: number;
    reporter?: User;
    department_id: number;
    department?: Department;
    assigned_to?: number;
    assignedUser?: User;
    created_at: string;
    updated_at: string;
}

export interface PaginationMeta {
    current_page: number;
    from: number | null;
    last_page: number;
    path: string;
    per_page: number;
    to: number | null;
    total: number;
}

export interface PaginationLinks {
    url: string | null;
    label: string;
    active: boolean;
}

export interface PaginatedData<T> {
    data: T[];
    links: PaginationLinks[];
    current_page: number;
    from: number | null;
    last_page: number;
    per_page: number;
    to: number | null;
    total: number;
    first_page_url: string;
    last_page_url: string;
    next_page_url: string | null;
    prev_page_url: string | null;
    path: string;
}
