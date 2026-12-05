import { LayoutDashboard, UserRound } from "lucide-react";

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
        icon: UserRound,
    },
];

// True when the link points at the page the visitor is on
export function isCurrent(url, href) {
    const path = url.split(/[?#]/)[0];

    return path === href;
}
