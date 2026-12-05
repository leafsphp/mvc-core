// Turns a post date such as 2026-01-15 into "15 January 2026"
export function formatDate(value) {
    const date = new Date(value);

    if (isNaN(date)) {
        return value;
    }

    return date.toLocaleDateString("en-GB", {
        day: "numeric",
        month: "long",
        year: "numeric",
        timeZone: "UTC",
    });
}
