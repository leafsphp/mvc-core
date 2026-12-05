import { LayoutDashboard, User } from "lucide-svelte";

// Add a page to the menu by adding it to this list.
// The sidebar, the top bar and the phone menu all read it.
export const links = [
    {
        href: "/dashboard",
        label: "Dashboard",
        icon: LayoutDashboard,
    },
    {
        href: "/settings/profile",
        label: "Profile",
        icon: User,
    },
];

// The path of the page being viewed, without the query string or hash
export function currentPath(url) {
    return (url || "/").split(/[?#]/)[0];
}
