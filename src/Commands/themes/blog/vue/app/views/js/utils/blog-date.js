// Turns the date from a post's frontmatter (2026-01-02) into "2 January 2026"
export function formatPostDate(value) {
    const parts = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(value));
    const date = parts ? new Date(parts[1], parts[2] - 1, parts[3]) : new Date(value);

    if (isNaN(date)) {
        return value;
    }

    return new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'long', year: 'numeric' }).format(date);
}
