import { LayoutDashboard, User } from 'lucide-vue-next';

// Add a page to the menu by adding it to this list.
// The sidebar, the top bar and the phone menu all read it.
export const links = [
    {
        href: '/dashboard',
        label: 'Dashboard',
        icon: LayoutDashboard,
    },
    {
        href: '/settings/profile',
        label: 'Profile',
        icon: User,
    },
];

export const appName = import.meta.env.VITE_APP_NAME || 'Leaf MVC';

// The path of the page being shown, without the query string
export function currentPath(url) {
    return url.split('?')[0].split('#')[0];
}
