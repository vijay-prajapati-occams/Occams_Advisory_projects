import {
    ChartNoAxesCombined, FileStack, FileText, Globe, Images, Inbox, LayoutDashboard, LayoutTemplate,
    Link2, MapPinned, Package, Palette, Search, Settings, ShieldCheck, Sparkles, SwatchBook, Tags, UserCog, Users,
} from '@lucide/vue';
import type { Component } from 'vue';

export interface NavItem {
    label: string;
    route: string;
    params?: Record<string, string>;
    /** Route-name pattern(s) that mark the item active. */
    match: string[];
    icon: Component;
    permission?: string;
    badge?: 'unread_inquiries';
}

export interface NavGroup {
    label: string;
    items: NavItem[];
}

/** The 20 dashboard modules. Items the user lacks permission for are hidden (and blocked server-side). */
export const navigation: NavGroup[] = [
    {
        label: 'Websites',
        items: [
            { label: 'Overview', route: 'admin.dashboard', match: ['admin.dashboard'], icon: LayoutDashboard },
            { label: 'All Agency Websites', route: 'admin.agencies.index', match: ['admin.agencies.index', 'admin.agencies.show', 'admin.agencies.edit', 'admin.agencies.import*', 'admin.agencies.clone*'], icon: Globe, permission: 'agencies.view' },
            { label: 'Create Website', route: 'admin.wizard.create', match: ['admin.wizard.*'], icon: Sparkles, permission: 'agencies.create' },
        ],
    },
    {
        label: 'Master catalogue',
        items: [
            { label: 'Destination Manager', route: 'admin.destinations.index', match: ['admin.destinations.*', 'admin.countries.*'], icon: MapPinned, permission: 'catalog.view' },
            { label: 'Master Travel Packages', route: 'admin.packages.index', match: ['admin.packages.*'], icon: Package, permission: 'catalog.view' },
            { label: 'Package Categories', route: 'admin.categories.index', match: ['admin.categories.*'], icon: Tags, permission: 'catalog.view' },
        ],
    },
    {
        label: 'Design & content',
        items: [
            { label: 'Website Theme Library', route: 'admin.themes.index', match: ['admin.themes.*'], icon: SwatchBook, permission: 'agencies.view' },
            { label: 'Branding Manager', route: 'admin.go', params: { tool: 'branding' }, match: ['admin.agencies.branding.*'], icon: Palette, permission: 'content.manage' },
            { label: 'Homepage Builder', route: 'admin.go', params: { tool: 'builder' }, match: ['admin.agencies.builder.*'], icon: LayoutTemplate, permission: 'content.manage' },
            { label: 'Website Page Manager', route: 'admin.go', params: { tool: 'pages' }, match: ['admin.agencies.pages.*', 'admin.agencies.menus.*'], icon: FileStack, permission: 'content.manage' },
            { label: 'Media Library', route: 'admin.media.index', match: ['admin.media.*'], icon: Images, permission: 'media.manage' },
        ],
    },
    {
        label: 'Sales',
        items: [
            { label: 'Inquiries', route: 'admin.inquiries.index', match: ['admin.inquiries.*'], icon: Inbox, permission: 'leads.view', badge: 'unread_inquiries' },
            { label: 'Quotations', route: 'admin.quotations.index', match: ['admin.quotations.*'], icon: FileText, permission: 'quotations.manage' },
            { label: 'Lead Management', route: 'admin.leads.index', match: ['admin.leads.*'], icon: Users, permission: 'leads.view' },
        ],
    },
    {
        label: 'Growth',
        items: [
            { label: 'SEO Manager', route: 'admin.go', params: { tool: 'seo' }, match: ['admin.agencies.seo.*'], icon: Search, permission: 'seo.manage' },
            { label: 'Domain Manager', route: 'admin.domains.index', match: ['admin.domains.*'], icon: Link2, permission: 'domains.manage' },
            { label: 'Website Analytics', route: 'admin.analytics.index', match: ['admin.analytics.*'], icon: ChartNoAxesCombined, permission: 'analytics.view' },
        ],
    },
    {
        label: 'Platform',
        items: [
            { label: 'Admin Users', route: 'admin.users.index', match: ['admin.users.*'], icon: UserCog, permission: 'users.manage' },
            { label: 'Platform Settings', route: 'admin.settings.edit', match: ['admin.settings.*'], icon: Settings, permission: 'settings.manage' },
            { label: 'Audit Logs', route: 'admin.audit.index', match: ['admin.audit.*'], icon: ShieldCheck, permission: 'audit.view' },
        ],
    },
];
