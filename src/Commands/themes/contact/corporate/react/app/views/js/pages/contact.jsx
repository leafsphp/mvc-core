import { Head, Link, useForm } from "@inertiajs/react";

const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

// The colours come from the app theme in app/views/css/app.css.
// Change them there to restyle this page along with the rest of the app.
const control =
    "w-full rounded-[10px] border border-input bg-white px-3 text-[15px] text-foreground transition-colors placeholder:text-muted-foreground/70 hover:border-muted-foreground focus-visible:border-primary focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-primary/10 aria-invalid:border-destructive dark:border-white/[0.12] dark:bg-white/[0.04] dark:hover:border-muted-foreground dark:focus-visible:border-primary dark:focus-visible:outline-primary/[0.14] dark:aria-invalid:border-destructive";

const button =
    "inline-flex h-[46px] items-center justify-center rounded-[10px] px-[22px] text-[15px] font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-link";

const label = "flex items-baseline justify-between gap-2 text-sm font-medium";
const field = "grid content-start gap-2";
const row = "grid gap-5 sm:grid-cols-2";
const error = "text-[13px] text-destructive";
const hint = "text-[13px] text-muted-foreground";

export default function Contact({ sent = false, contactEmail = null }) {
    const { data, setData, post, errors, processing, reset } = useForm({
        first_name: "",
        last_name: "",
        email: "",
        job_title: "",
        company: "",
        message: "",
    });

    // messages name the field as it is written in the form: "First_name" reads better as "First name"
    const fieldErrors = {};

    for (const [name, message] of Object.entries(errors)) {
        fieldErrors[name] = String(message).replaceAll("_", " ");
    }

    const submit = (e) => {
        e.preventDefault();

        post("/contact", {
            onSuccess: () => reset(),
        });
    };

    return (
        <div className="min-h-svh bg-sidebar leading-[1.6] text-foreground">
            <Head title="Contact" />

            <div className="mx-auto flex min-h-svh max-w-[1040px] flex-col px-6">
                <header className="flex items-center justify-between gap-4 py-6">
                    <Link
                        href="/"
                        className="flex items-center gap-2.5 font-display text-xl font-semibold tracking-[-0.02em]"
                    >
                        <img
                            src="https://leafphp.dev/logo-circle.png"
                            alt=""
                            className="size-8"
                        />
                        <span>{appName}</span>
                    </Link>
                </header>

                <main className="grid flex-1 content-center gap-4 pb-16 pt-6 min-[900px]:grid-cols-[5fr_6fr]">
                    <section className="flex flex-col justify-between gap-12 rounded-[18px] bg-primary/10 p-7 dark:bg-primary/[0.14] sm:p-10">
                        <div>
                            <h1 className="text-5xl font-semibold leading-[1.1] tracking-[-0.02em] sm:text-[64px] sm:leading-[1.1]">
                                Talk to our team
                            </h1>
                            <p className="mt-4 max-w-sm text-lg text-muted-foreground">
                                Tell us about your company and what you need,
                                and the right person will write back.
                            </p>
                        </div>

                        {contactEmail && (
                            <p>
                                <span className="block text-sm font-medium text-link">
                                    Or write to us directly
                                </span>
                                <a
                                    href={`mailto:${contactEmail}`}
                                    className="group mt-1.5 inline-flex items-center gap-2 font-display text-[22px] font-semibold tracking-[-0.01em] [overflow-wrap:anywhere]"
                                >
                                    {contactEmail}
                                    <svg
                                        className="shrink-0 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="2"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M7 17 17 7"></path>
                                        <path d="M8 7h9v9"></path>
                                    </svg>
                                </a>
                            </p>
                        )}
                    </section>

                    <section
                        className={`rounded-[18px] border border-input bg-card p-7 dark:border-white/[0.12] dark:bg-white/[0.04] sm:p-9 ${sent ? "grid content-center" : ""}`}
                    >
                        {sent ? (
                            <div className="py-5 text-center" role="status">
                                <span className="inline-flex size-14 items-center justify-center rounded-full bg-success/10 text-success dark:bg-success/[0.12]">
                                    <svg
                                        width="26"
                                        height="26"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="2.5"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M20 6 9 17l-5-5"></path>
                                    </svg>
                                </span>
                                <h2 className="mt-5 text-[28px] font-semibold leading-[1.1] tracking-[-0.02em]">
                                    Message sent
                                </h2>
                                <p className="mx-auto mb-6 mt-2 max-w-[22rem] text-muted-foreground">
                                    Thanks for writing. We will reply to the
                                    email address you gave us.
                                </p>
                                <Link
                                    href="/contact"
                                    className={`${button} border border-input text-foreground hover:bg-primary/10 dark:border-white/[0.12] dark:hover:bg-primary/[0.14]`}
                                >
                                    Send another message
                                </Link>
                            </div>
                        ) : (
                            <form onSubmit={submit} className="grid gap-5">
                                <div className={row}>
                                    <div className={field}>
                                        <label
                                            htmlFor="first_name"
                                            className={label}
                                        >
                                            First name
                                        </label>
                                        <input
                                            id="first_name"
                                            name="first_name"
                                            value={data.first_name}
                                            onChange={(e) =>
                                                setData(
                                                    "first_name",
                                                    e.target.value,
                                                )
                                            }
                                            autoComplete="given-name"
                                            placeholder="Ada"
                                            required
                                            aria-invalid={
                                                fieldErrors.first_name
                                                    ? "true"
                                                    : undefined
                                            }
                                            aria-describedby={
                                                fieldErrors.first_name
                                                    ? "first_name-error"
                                                    : undefined
                                            }
                                            className={`${control} h-[46px]`}
                                        />
                                        {fieldErrors.first_name && (
                                            <p
                                                className={error}
                                                id="first_name-error"
                                            >
                                                {fieldErrors.first_name}
                                            </p>
                                        )}
                                    </div>

                                    <div className={field}>
                                        <label
                                            htmlFor="last_name"
                                            className={label}
                                        >
                                            Last name
                                        </label>
                                        <input
                                            id="last_name"
                                            name="last_name"
                                            value={data.last_name}
                                            onChange={(e) =>
                                                setData(
                                                    "last_name",
                                                    e.target.value,
                                                )
                                            }
                                            autoComplete="family-name"
                                            placeholder="Mensah"
                                            required
                                            aria-invalid={
                                                fieldErrors.last_name
                                                    ? "true"
                                                    : undefined
                                            }
                                            aria-describedby={
                                                fieldErrors.last_name
                                                    ? "last_name-error"
                                                    : undefined
                                            }
                                            className={`${control} h-[46px]`}
                                        />
                                        {fieldErrors.last_name && (
                                            <p
                                                className={error}
                                                id="last_name-error"
                                            >
                                                {fieldErrors.last_name}
                                            </p>
                                        )}
                                    </div>
                                </div>

                                <div className={field}>
                                    <label htmlFor="email" className={label}>
                                        Work email
                                    </label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value={data.email}
                                        onChange={(e) =>
                                            setData("email", e.target.value)
                                        }
                                        autoComplete="email"
                                        placeholder="ada@example.com"
                                        required
                                        aria-invalid={
                                            fieldErrors.email
                                                ? "true"
                                                : undefined
                                        }
                                        aria-describedby={
                                            fieldErrors.email
                                                ? "email-error"
                                                : undefined
                                        }
                                        className={`${control} h-[46px]`}
                                    />
                                    {fieldErrors.email && (
                                        <p className={error} id="email-error">
                                            {fieldErrors.email}
                                        </p>
                                    )}
                                </div>

                                <div className={row}>
                                    <div className={field}>
                                        <label
                                            htmlFor="job_title"
                                            className={label}
                                        >
                                            Job title{" "}
                                            <span className="text-[13px] font-normal text-muted-foreground">
                                                Optional
                                            </span>
                                        </label>
                                        <input
                                            id="job_title"
                                            name="job_title"
                                            value={data.job_title}
                                            onChange={(e) =>
                                                setData(
                                                    "job_title",
                                                    e.target.value,
                                                )
                                            }
                                            autoComplete="organization-title"
                                            placeholder="Head of Engineering"
                                            aria-invalid={
                                                fieldErrors.job_title
                                                    ? "true"
                                                    : undefined
                                            }
                                            aria-describedby={
                                                fieldErrors.job_title
                                                    ? "job_title-error"
                                                    : undefined
                                            }
                                            className={`${control} h-[46px]`}
                                        />
                                        {fieldErrors.job_title && (
                                            <p
                                                className={error}
                                                id="job_title-error"
                                            >
                                                {fieldErrors.job_title}
                                            </p>
                                        )}
                                    </div>

                                    <div className={field}>
                                        <label
                                            htmlFor="company"
                                            className={label}
                                        >
                                            Company
                                        </label>
                                        <input
                                            id="company"
                                            name="company"
                                            value={data.company}
                                            onChange={(e) =>
                                                setData(
                                                    "company",
                                                    e.target.value,
                                                )
                                            }
                                            autoComplete="organization"
                                            placeholder="Example Ltd"
                                            required
                                            aria-invalid={
                                                fieldErrors.company
                                                    ? "true"
                                                    : undefined
                                            }
                                            aria-describedby={
                                                fieldErrors.company
                                                    ? "company-error"
                                                    : undefined
                                            }
                                            className={`${control} h-[46px]`}
                                        />
                                        {fieldErrors.company && (
                                            <p
                                                className={error}
                                                id="company-error"
                                            >
                                                {fieldErrors.company}
                                            </p>
                                        )}
                                    </div>
                                </div>

                                <div className={field}>
                                    <label htmlFor="message" className={label}>
                                        How can we help?
                                    </label>
                                    <textarea
                                        id="message"
                                        name="message"
                                        value={data.message}
                                        onChange={(e) =>
                                            setData("message", e.target.value)
                                        }
                                        placeholder="Tell us what you are working on and what you need."
                                        required
                                        aria-invalid={
                                            fieldErrors.message
                                                ? "true"
                                                : undefined
                                        }
                                        aria-describedby={
                                            fieldErrors.message
                                                ? "message-error"
                                                : undefined
                                        }
                                        className={`${control} min-h-[140px] resize-y py-3`}
                                    ></textarea>
                                    {fieldErrors.message ? (
                                        <p className={error} id="message-error">
                                            {fieldErrors.message}
                                        </p>
                                    ) : (
                                        <p className={hint}>
                                            At least 10 characters.
                                        </p>
                                    )}
                                </div>

                                <div className="flex flex-wrap items-center justify-between gap-4 pt-1">
                                    <p className={hint}>
                                        We reply to the email you give us.
                                    </p>
                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className={`${button} cursor-pointer bg-primary text-primary-foreground hover:bg-ring disabled:pointer-events-none disabled:opacity-50`}
                                    >
                                        Send message
                                    </button>
                                </div>
                            </form>
                        )}
                    </section>
                </main>

                <footer className="border-t border-input py-6 text-sm text-muted-foreground dark:border-white/[0.12]">
                    &copy; {new Date().getFullYear()} {appName}
                </footer>
            </div>
        </div>
    );
}
