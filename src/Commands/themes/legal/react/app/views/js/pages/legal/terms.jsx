import LegalLayout from "@/layouts/legal-layout";

export default function Terms({
    appName = "Leaf MVC",
    contactEmail = "support@example.com",
}) {
    // A section marked todo shows as a box asking you to write it.
    // Replace its text with your own and remove the todo line.
    const sections = [
        {
            id: "account",
            title: "Your account",
            todo: true,
            text: "Set out what an account holder is responsible for: giving accurate information, keeping their password safe, and meeting a minimum age if you have one.",
        },
        {
            id: "use",
            title: "Acceptable use",
            todo: true,
            text: "Say what people may not do, such as abusing other users, posting illegal content, trying to break the service or reselling it without permission.",
        },
        {
            id: "payments",
            title: "Payments and refunds",
            todo: true,
            text: "Describe the billing cycle, how to cancel and your refund policy. Delete this section if the service is free.",
        },
        {
            id: "termination",
            title: "Ending an account",
            todo: true,
            text: "Say when you may suspend or close an account, and what happens to the account holder's data afterwards.",
        },
        {
            id: "liability",
            title: "Disclaimers and liability",
            todo: true,
            text: 'State that the service is provided "as is", and limit your liability as far as your jurisdiction allows. Have a lawyer review this section in particular.',
        },
        {
            id: "contact",
            title: "Contact",
            text: (
                <>
                    Questions about these terms? Write to us at{" "}
                    <a href={`mailto:${contactEmail}`}>{contactEmail}</a>.
                </>
            ),
        },
    ];

    return (
        <LegalLayout
            appName={appName}
            title="Terms of Service"
            lead={`These terms cover your use of ${appName}. By using the service, you agree to them.`}
            // Change this date whenever you change the terms
            updated="1 January 2026"
            sections={sections}
        />
    );
}
