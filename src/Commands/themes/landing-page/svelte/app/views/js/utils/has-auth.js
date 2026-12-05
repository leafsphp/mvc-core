// Tells whether sign-in is available, from the `auth` prop Leaf shares with every page.
// That prop is always there, but it only carries `permissions` when Leaf Auth is installed.
export function hasAuth(auth) {
    return !!auth && "permissions" in auth;
}
